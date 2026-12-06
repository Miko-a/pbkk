<?php

namespace App\Services;

/**
 * Logika kategori tiket (kuota/stok) dan penerbitan e-ticket.
 * Rumus stok (PRD 8.4): Available = Quota - Reserved - Sold.
 */
class TicketService
{
    public static function available(array $tc): int
    {
        return max(0, (int) $tc['quota'] - (int) $tc['reserved_qty'] - (int) $tc['sold_qty']);
    }

    /**
     * Status penjualan sebuah kategori tiket:
     * open | upcoming (belum mulai) | closed (periode lewat) | soldout | inactive
     */
    public static function saleState(array $tc, ?string $now = null): string
    {
        $now ??= date('Y-m-d H:i:s');

        if ($tc['status'] !== 'active') {
            return 'inactive';
        }
        if (self::available($tc) <= 0) {
            return 'soldout';
        }
        if (! empty($tc['sale_start']) && $now < $tc['sale_start']) {
            return 'upcoming';
        }
        if (! empty($tc['sale_end']) && $now > $tc['sale_end']) {
            return 'closed';
        }

        return 'open';
    }

    public static function saleStateLabel(string $state): string
    {
        return [
            'open' => 'Tersedia', 'upcoming' => 'Belum dibuka', 'closed' => 'Penjualan ditutup',
            'soldout' => 'Habis', 'inactive' => 'Nonaktif',
        ][$state] ?? $state;
    }

    /** Kategori tiket suatu acara beserta sisa stok dan status penjualan. */
    public function categoriesForEvent(int $eventId, bool $onlyActive = false): array
    {
        $b = db_connect()->table('ticket_categories')->where('event_id', $eventId)->where('deleted_at', null)->orderBy('price');
        if ($onlyActive) {
            $b->where('status', 'active');
        }
        $rows = $b->get()->getResultArray();
        foreach ($rows as &$r) {
            $r['available']  = self::available($r);
            $r['sale_state'] = self::saleState($r);
        }

        return $rows;
    }

    public function codeExists(string $code): bool
    {
        return db_connect()->table('e_tickets')->where('ticket_code', $code)->countAllResults() > 0;
    }

    private function newTicketCode(): string
    {
        do {
            $code = 'TKT-' . strtoupper(substr(bin2hex(random_bytes(6)), 0, 10));
        } while ($this->codeExists($code));

        return $code;
    }

    /**
     * Menerbitkan e-ticket untuk booking yang sudah dibayar. Idempotent: item yang
     * sudah punya tiket tidak diterbitkan lagi. Panggil di dalam transaksi pembayaran.
     */
    public function issueTickets(int $bookingId): int
    {
        $db       = db_connect();
        $now      = date('Y-m-d H:i:s');
        $issued   = 0;
        $buyer    = $db->query('SELECT u.name, u.email FROM bookings b JOIN users u ON u.id = b.user_id WHERE b.id = ?', [$bookingId])->getRowArray();
        $items    = $db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray();

        foreach ($items as $item) {
            $existing  = $db->table('e_tickets')->where('booking_item_id', $item['id'])->countAllResults();
            $attendees = json_decode((string) $item['attendees'], true) ?: [];

            for ($i = $existing; $i < (int) $item['quantity']; $i++) {
                $a = $attendees[$i] ?? [];
                $db->table('e_tickets')->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => $this->newTicketCode(),
                    'attendee_name'   => trim((string) ($a['name'] ?? '')) ?: ($buyer['name'] ?? 'Peserta'),
                    'attendee_email'  => trim((string) ($a['email'] ?? '')) ?: ($buyer['email'] ?? null),
                    'qr_token'        => QRCodeService::newToken(),
                    'status'          => 'valid',
                    'issued_at'       => $now,
                ]);
                $issued++;
            }
        }

        return $issued;
    }

    /** Tiket milik seorang customer (booking berstatus paid), terbaru dulu. */
    public function ticketsForUser(int $userId): array
    {
        return db_connect()->query(
            "SELECT et.*, tc.ticket_name, b.booking_code, e.id AS event_id, e.event_name, e.slug, e.event_date, e.start_time, e.end_time, e.venue, e.address, e.poster
               FROM e_tickets et
               JOIN booking_items bi ON bi.id = et.booking_item_id
               JOIN bookings b ON b.id = bi.booking_id
               JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
               JOIN events e ON e.id = b.event_id
              WHERE b.user_id = ? AND b.status = 'paid'
              ORDER BY e.event_date DESC, et.id DESC",
            [$userId]
        )->getResultArray();
    }

    /** Satu tiket lengkap dengan data acara, atau null. */
    public function findByCode(string $code): ?array
    {
        return db_connect()->query(
            'SELECT et.*, tc.ticket_name, tc.price, b.booking_code, b.user_id, b.status AS booking_status, b.total_amount,
                    e.id AS event_id, e.organizer_id, e.event_name, e.event_date, e.start_time, e.end_time, e.venue, e.address, u.name AS buyer_name, u.email AS buyer_email
               FROM e_tickets et
               JOIN booking_items bi ON bi.id = et.booking_item_id
               JOIN bookings b ON b.id = bi.booking_id
               JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
               JOIN events e ON e.id = b.event_id
               JOIN users u ON u.id = b.user_id
              WHERE et.ticket_code = ? LIMIT 1',
            [strtoupper($code)]
        )->getRowArray();
    }
}
