<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;

/**
 * Logika pemesanan: validasi stok, reservasi atomik, pembatalan, dan kedaluwarsa.
 *
 * Stok dijaga dengan transaksi + SELECT ... FOR UPDATE pada baris ticket_categories
 * (diurutkan menurut id agar tidak deadlock), sehingga tidak terjadi overselling.
 */
class BookingService
{
    /**
     * Hitung harga & validasi pilihan tiket tanpa mereservasi stok (untuk halaman checkout).
     *
     * @param array<int,int> $qty [ticket_category_id => jumlah]
     */
    public function quote(int $eventId, array $qty): array
    {
        $qty   = $this->cleanQty($qty);
        $event = $this->publishedEvent($eventId);
        $rows  = [];
        if ($qty) {
            foreach (db_connect()->table('ticket_categories')->whereIn('id', array_keys($qty))->where('event_id', $eventId)->where('deleted_at', null)->get()->getResultArray() as $r) {
                $rows[(int) $r['id']] = $r;
            }
        }

        return $this->buildQuote($event, $rows, $qty);
    }

    /**
     * Membuat booking + reservasi stok secara atomik.
     *
     * @param array<int,int>   $qty       [ticket_category_id => jumlah]
     * @param array<int,array> $attendees [ticket_category_id => [ ['name'=>..,'email'=>..], ... ]]
     *
     * @throws BookingException
     */
    public function create(int $userId, int $eventId, array $qty, array $attendees): array
    {
        $qty = $this->cleanQty($qty);
        $db  = db_connect();

        $db->transBegin();

        try {
            $event = $this->publishedEvent($eventId);

            // Kunci semua kategori yang dipesan (urut id) -> serialisasi pemesan bersamaan.
            $rows = [];
            if ($qty) {
                $res = $db->query(
                    'SELECT * FROM ticket_categories WHERE id IN ? AND event_id = ? AND deleted_at IS NULL ORDER BY id FOR UPDATE',
                    [array_keys($qty), $eventId]
                )->getResultArray();
                foreach ($res as $r) {
                    $rows[(int) $r['id']] = $r;
                }
            }

            $quote = $this->buildQuote($event, $rows, $qty);

            $now      = date('Y-m-d H:i:s');
            $bookings = new BookingModel();
            $bookings->insert([
                'booking_code' => $this->newBookingCode(),
                'user_id'      => $userId,
                'event_id'     => $eventId,
                'booking_date' => $now,
                'subtotal'     => $quote['subtotal'],
                'admin_fee'    => $quote['admin_fee'],
                'discount'     => $quote['discount'],
                'total_amount' => $quote['total'],
                'status'       => 'pending',
                'expired_at'   => date('Y-m-d H:i:s', time() + config('Tiketin')->bookingExpiryMinutes * 60),
            ]);
            $bookingId = (int) $bookings->getInsertID();

            $items = new BookingItemModel();
            foreach ($quote['lines'] as $line) {
                $tcId = (int) $line['tc']['id'];
                $list = [];
                foreach (array_slice(array_values($attendees[$tcId] ?? []), 0, $line['qty']) as $a) {
                    $list[] = ['name' => trim((string) ($a['name'] ?? '')), 'email' => trim((string) ($a['email'] ?? ''))];
                }
                $items->insert([
                    'booking_id'         => $bookingId,
                    'ticket_category_id' => $tcId,
                    'quantity'           => $line['qty'],
                    'unit_price'         => $line['tc']['price'], // snapshot harga (PRD 8.3)
                    'subtotal'           => $line['subtotal'],
                    'attendees'          => json_encode($list, JSON_UNESCAPED_UNICODE),
                ]);
                $db->query('UPDATE ticket_categories SET reserved_qty = reserved_qty + ? WHERE id = ?', [$line['qty'], $tcId]);
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            throw $e;
        }

        return $bookings->find($bookingId);
    }

    /**
     * Melepas reservasi stok dan mengubah status booking pending -> expired/cancelled.
     * Aman dipanggil berulang (no-op jika booking sudah tidak pending).
     */
    public function release(int $bookingId, string $newStatus): bool
    {
        $db = db_connect();
        $db->transBegin();

        try {
            $b = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$bookingId])->getRowArray();
            if (! $b || $b['status'] !== 'pending') {
                $db->transRollback();

                return false;
            }

            foreach ($db->table('booking_items')->where('booking_id', $bookingId)->orderBy('ticket_category_id')->get()->getResultArray() as $it) {
                $db->query('UPDATE ticket_categories SET reserved_qty = GREATEST(reserved_qty - ?, 0) WHERE id = ?', [$it['quantity'], $it['ticket_category_id']]);
            }

            $db->query('UPDATE bookings SET status = ?, updated_at = ? WHERE id = ?', [$newStatus, date('Y-m-d H:i:s'), $bookingId]);
            $db->query(
                "UPDATE payments SET payment_status = ? WHERE booking_id = ? AND payment_status = 'pending'",
                [$newStatus === 'expired' ? 'expired' : 'failed', $bookingId]
            );

            $db->transCommit();

            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal melepas booking #' . $bookingId . ': ' . $e->getMessage());

            return false;
        }
    }

    /** Membatalkan booking pending milik pengguna. */
    public function cancel(string $bookingCode, int $userId, bool $asAdmin = false): bool
    {
        $b = (new BookingModel())->where('booking_code', $bookingCode)->first();
        if (! $b || (! $asAdmin && (int) $b['user_id'] !== $userId)) {
            throw new BookingException('Booking tidak ditemukan.');
        }

        return $this->release((int) $b['id'], 'cancelled');
    }

    /** Menandai booking pending yang lewat batas waktu sebagai expired dan mengembalikan stok. */
    public function expireOverdue(int $limit = 200): int
    {
        $ids = db_connect()->table('bookings')->select('id')
            ->where('status', 'pending')->where('expired_at <', date('Y-m-d H:i:s'))
            ->orderBy('id')->limit($limit)->get()->getResultArray();

        $n = 0;
        foreach ($ids as $row) {
            if ($this->release((int) $row['id'], 'expired')) {
                $n++;
            }
        }

        return $n;
    }

    /** Booking lengkap: acara, item, pembayaran, tiket. null jika tidak ada. */
    public function detail(string $bookingCode): ?array
    {
        $db = db_connect();
        $b  = $db->query(
            'SELECT b.*, e.event_name, e.slug, e.organizer_id, e.event_date, e.start_time, e.end_time, e.venue, e.address, e.poster, u.name AS buyer_name, u.email AS buyer_email, u.phone AS buyer_phone
               FROM bookings b JOIN events e ON e.id = b.event_id JOIN users u ON u.id = b.user_id
              WHERE b.booking_code = ? LIMIT 1',
            [$bookingCode]
        )->getRowArray();
        if (! $b) {
            return null;
        }

        $b['items'] = $db->query(
            'SELECT bi.*, tc.ticket_name FROM booking_items bi JOIN ticket_categories tc ON tc.id = bi.ticket_category_id WHERE bi.booking_id = ? ORDER BY bi.id',
            [$b['id']]
        )->getResultArray();
        $b['payments'] = $db->table('payments')->where('booking_id', $b['id'])->orderBy('id', 'DESC')->get()->getResultArray();
        $b['tickets']  = $db->query(
            'SELECT et.*, tc.ticket_name FROM e_tickets et JOIN booking_items bi ON bi.id = et.booking_item_id JOIN ticket_categories tc ON tc.id = bi.ticket_category_id WHERE bi.booking_id = ? ORDER BY et.id',
            [$b['id']]
        )->getResultArray();

        return $b;
    }

    // ------------------------------------------------------------------ privat

    /** Bersihkan input jumlah: hanya id valid & jumlah > 0. */
    private function cleanQty(array $qty): array
    {
        $out = [];
        foreach ($qty as $id => $n) {
            $id = (int) $id;
            $n  = (int) $n;
            if ($id > 0 && $n > 0) {
                $out[$id] = $n;
            }
        }
        ksort($out);

        return $out;
    }

    private function publishedEvent(int $eventId): array
    {
        $event = db_connect()->table('events')->where('id', $eventId)->where('deleted_at', null)->get()->getRowArray();
        if (! $event || $event['status'] !== 'published') {
            throw new BookingException('Acara tidak tersedia untuk pemesanan.');
        }
        if ($event['event_date'] < date('Y-m-d')) {
            throw new BookingException('Acara ini sudah berlalu.');
        }

        return $event;
    }

    /**
     * @param array<int,array> $rows kategori tiket (id => baris) dari database
     * @param array<int,int>   $qty
     */
    private function buildQuote(array $event, array $rows, array $qty): array
    {
        if (! $qty) {
            throw new BookingException('Pilih minimal satu tiket.');
        }

        $lines    = [];
        $subtotal = 0.0;

        foreach ($qty as $id => $n) {
            $tc = $rows[$id] ?? null;
            if (! $tc) {
                throw new BookingException('Kategori tiket tidak valid.');
            }

            $state = TicketService::saleState($tc);
            if ($state !== 'open') {
                throw new BookingException('Tiket "' . $tc['ticket_name'] . '": ' . strtolower(TicketService::saleStateLabel($state)) . '.');
            }
            if ($n > (int) $tc['max_per_order']) {
                throw new BookingException('Tiket "' . $tc['ticket_name'] . '" maksimal ' . $tc['max_per_order'] . ' per pemesanan.');
            }
            $avail = TicketService::available($tc);
            if ($n > $avail) {
                throw new BookingException('Stok tiket "' . $tc['ticket_name'] . '" tidak mencukupi (sisa ' . $avail . ').');
            }

            $line       = round((float) $tc['price'] * $n, 2);
            $subtotal  += $line;
            $lines[]    = ['tc' => $tc, 'qty' => $n, 'subtotal' => $line];
        }

        $adminFee = (float) config('Tiketin')->adminFee;
        $discount = 0.0;

        return [
            'event'     => $event,
            'lines'     => $lines,
            'subtotal'  => $subtotal,
            'admin_fee' => $adminFee,
            'discount'  => $discount,
            // PRD 11.1: Total = (Harga x Qty) + Admin Fee - Discount
            'total'     => max(0, $subtotal + $adminFee - $discount),
            'count'     => array_sum($qty),
        ];
    }

    private function newBookingCode(): string
    {
        $db = db_connect();
        do {
            $code = 'BK' . date('ymd') . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        } while ($db->table('bookings')->where('booking_code', $code)->countAllResults() > 0);

        return $code;
    }
}
