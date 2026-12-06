<?php

namespace App\Services;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;

/**
 * Data laporan (PRD 4.8) dan statistik dashboard.
 *
 * $eventIds: null = semua acara (admin); array = dibatasi ke acara tersebut
 * (organizer/officer). Array kosong berarti tidak ada data yang boleh dilihat.
 */
class ReportService
{
    public const TYPES = [
        'events'       => 'Daftar Acara',
        'sales'        => 'Penjualan Tiket',
        'payments'     => 'Transaksi Pembayaran',
        'revenue'      => 'Pendapatan per Acara',
        'categories'   => 'Penjualan per Kategori Tiket',
        'participants' => 'Daftar Peserta',
        'attendance'   => 'Rekap Kehadiran Peserta',
    ];

    /**
     * @param array{event_id?:int|null, from?:string|null, to?:string|null} $filters
     * @param list<int>|null $eventIds
     */
    public function build(string $type, array $filters, ?array $eventIds): array
    {
        if (! isset(self::TYPES[$type])) {
            throw new \InvalidArgumentException('Jenis laporan tidak dikenal.');
        }

        $report = $this->{'report' . ucfirst($type)}($filters, $eventIds);

        return [
            'type'    => $type,
            'title'   => self::TYPES[$type],
            'filters' => $filters,
        ] + $report;
    }

    // ----------------------------------------------------------------- laporan

    private function reportEvents(array $f, ?array $ids): array
    {
        [$w, $b] = $this->where('e.id', 'e.event_date', $f, $ids);
        $rows    = $this->q(
            "SELECT e.event_name, c.category_name, u.name AS organizer, e.event_date, e.venue, e.status,
                    COALESCE(t.quota, 0) AS quota, COALESCE(t.sold, 0) AS sold
               FROM events e
               JOIN event_categories c ON c.id = e.category_id
               JOIN users u ON u.id = e.organizer_id
               LEFT JOIN (SELECT event_id, SUM(quota) quota, SUM(sold_qty) sold FROM ticket_categories WHERE deleted_at IS NULL GROUP BY event_id) t ON t.event_id = e.id
              WHERE e.deleted_at IS NULL $w ORDER BY e.event_date DESC, e.id DESC",
            $b
        );

        return [
            'columns' => [
                ['event_name', 'Acara', 'text'], ['category_name', 'Kategori', 'text'], ['organizer', 'Organizer', 'text'],
                ['event_date', 'Tanggal', 'date'], ['venue', 'Lokasi', 'text'], ['status', 'Status', 'text'],
                ['quota', 'Kuota', 'int'], ['sold', 'Terjual', 'int'],
            ],
            'rows'    => $rows,
            'summary' => [['Jumlah acara', count($rows), 'int']],
        ];
    }

    private function reportSales(array $f, ?array $ids): array
    {
        [$w, $b] = $this->where('b.event_id', 'b.booking_date', $f, $ids);
        $rows    = $this->q(
            "SELECT b.booking_code, b.booking_date, e.event_name, tc.ticket_name, u.name AS buyer, bi.quantity, bi.unit_price, bi.subtotal
               FROM booking_items bi
               JOIN bookings b ON b.id = bi.booking_id AND b.status = 'paid'
               JOIN events e ON e.id = b.event_id
               JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
               JOIN users u ON u.id = b.user_id
              WHERE 1 = 1 $w ORDER BY b.booking_date DESC, bi.id DESC",
            $b
        );

        return [
            'columns' => [
                ['booking_code', 'Kode Booking', 'text'], ['booking_date', 'Tanggal', 'datetime'], ['event_name', 'Acara', 'text'],
                ['ticket_name', 'Kategori', 'text'], ['buyer', 'Pembeli', 'text'], ['quantity', 'Qty', 'int'],
                ['unit_price', 'Harga', 'money'], ['subtotal', 'Subtotal', 'money'],
            ],
            'rows'    => $rows,
            'summary' => [
                ['Total tiket terjual', array_sum(array_column($rows, 'quantity')), 'int'],
                ['Total penjualan (belum termasuk biaya admin)', array_sum(array_column($rows, 'subtotal')), 'money'],
            ],
        ];
    }

    private function reportPayments(array $f, ?array $ids): array
    {
        [$w, $b] = $this->where('b.event_id', 'p.created_at', $f, $ids);
        $rows    = $this->q(
            "SELECT p.payment_reference, b.booking_code, e.event_name, u.name AS buyer, p.payment_method, p.amount, p.payment_status, p.paid_at
               FROM payments p
               JOIN bookings b ON b.id = p.booking_id
               JOIN events e ON e.id = b.event_id
               JOIN users u ON u.id = b.user_id
              WHERE 1 = 1 $w ORDER BY p.id DESC",
            $b
        );
        $paid = array_filter($rows, static fn ($r) => $r['payment_status'] === 'paid');

        return [
            'columns' => [
                ['payment_reference', 'Referensi', 'text'], ['booking_code', 'Booking', 'text'], ['event_name', 'Acara', 'text'],
                ['buyer', 'Pembeli', 'text'], ['payment_method', 'Metode', 'method'], ['amount', 'Jumlah', 'money'],
                ['payment_status', 'Status', 'text'], ['paid_at', 'Dibayar', 'datetime'],
            ],
            'rows'    => $rows,
            'summary' => [
                ['Jumlah transaksi', count($rows), 'int'],
                ['Total pembayaran berhasil', array_sum(array_column($paid, 'amount')), 'money'],
            ],
        ];
    }

    private function reportRevenue(array $f, ?array $ids): array
    {
        [$w, $b]  = $this->where('e.id', null, $f, $ids);
        $joinDate = '';
        $jb       = [];
        if (! empty($f['from'])) {
            $joinDate .= ' AND DATE(b.booking_date) >= ?';
            $jb[]      = $f['from'];
        }
        if (! empty($f['to'])) {
            $joinDate .= ' AND DATE(b.booking_date) <= ?';
            $jb[]      = $f['to'];
        }
        $rows = $this->q(
            "SELECT e.event_name, e.event_date, COUNT(b.id) AS trx,
                    COALESCE(SUM((SELECT SUM(quantity) FROM booking_items WHERE booking_id = b.id)), 0) AS tickets,
                    COALESCE(SUM(b.subtotal), 0) AS subtotal, COALESCE(SUM(b.admin_fee), 0) AS admin_fee, COALESCE(SUM(b.total_amount), 0) AS total
               FROM events e
               LEFT JOIN bookings b ON b.event_id = e.id AND b.status = 'paid' $joinDate
              WHERE e.deleted_at IS NULL $w GROUP BY e.id, e.event_name, e.event_date ORDER BY total DESC, e.event_date DESC",
            array_merge($jb, $b)
        );

        return [
            'columns' => [
                ['event_name', 'Acara', 'text'], ['event_date', 'Tanggal', 'date'], ['trx', 'Transaksi', 'int'], ['tickets', 'Tiket', 'int'],
                ['subtotal', 'Penjualan Tiket', 'money'], ['admin_fee', 'Biaya Admin', 'money'], ['total', 'Total Pendapatan', 'money'],
            ],
            'rows'    => $rows,
            'summary' => [
                ['Total transaksi lunas', array_sum(array_column($rows, 'trx')), 'int'],
                ['Total pendapatan', array_sum(array_column($rows, 'total')), 'money'],
            ],
        ];
    }

    private function reportCategories(array $f, ?array $ids): array
    {
        [$w, $b]  = $this->where('tc.event_id', null, $f, $ids);
        $joinDate = '';
        $jb       = [];
        if (! empty($f['from'])) {
            $joinDate .= ' AND DATE(b.booking_date) >= ?';
            $jb[]      = $f['from'];
        }
        if (! empty($f['to'])) {
            $joinDate .= ' AND DATE(b.booking_date) <= ?';
            $jb[]      = $f['to'];
        }
        $rows = $this->q(
            "SELECT e.event_name, tc.ticket_name, tc.price, tc.quota, tc.reserved_qty, tc.sold_qty,
                    GREATEST(tc.quota - tc.reserved_qty - tc.sold_qty, 0) AS available,
                    COALESCE(s.qty, 0) AS qty_period, COALESCE(s.revenue, 0) AS revenue
               FROM ticket_categories tc
               JOIN events e ON e.id = tc.event_id
               LEFT JOIN (SELECT bi.ticket_category_id, SUM(bi.quantity) qty, SUM(bi.subtotal) revenue
                            FROM booking_items bi JOIN bookings b ON b.id = bi.booking_id AND b.status = 'paid' $joinDate
                           GROUP BY bi.ticket_category_id) s ON s.ticket_category_id = tc.id
              WHERE tc.deleted_at IS NULL AND e.deleted_at IS NULL $w ORDER BY e.event_date DESC, tc.price",
            array_merge($jb, $b)
        );

        return [
            'columns' => [
                ['event_name', 'Acara', 'text'], ['ticket_name', 'Kategori', 'text'], ['price', 'Harga', 'money'], ['quota', 'Kuota', 'int'],
                ['sold_qty', 'Terjual (total)', 'int'], ['available', 'Sisa', 'int'], ['qty_period', 'Terjual (periode)', 'int'], ['revenue', 'Pendapatan', 'money'],
            ],
            'rows'    => $rows,
            'summary' => [['Total pendapatan kategori', array_sum(array_column($rows, 'revenue')), 'money']],
        ];
    }

    private function reportParticipants(array $f, ?array $ids): array
    {
        [$w, $b] = $this->where('b.event_id', 'et.issued_at', $f, $ids);
        $rows    = $this->q(
            "SELECT et.ticket_code, et.attendee_name, et.attendee_email, e.event_name, tc.ticket_name, b.booking_code, et.status, ci.checkin_time
               FROM e_tickets et
               JOIN booking_items bi ON bi.id = et.booking_item_id
               JOIN bookings b ON b.id = bi.booking_id
               JOIN events e ON e.id = b.event_id
               JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
               LEFT JOIN check_ins ci ON ci.e_ticket_id = et.id AND ci.status = 'success'
              WHERE b.status = 'paid' $w ORDER BY e.event_name, et.id",
            $b
        );

        return [
            'columns' => [
                ['ticket_code', 'Kode Tiket', 'text'], ['attendee_name', 'Peserta', 'text'], ['attendee_email', 'Email', 'text'],
                ['event_name', 'Acara', 'text'], ['ticket_name', 'Kategori', 'text'], ['booking_code', 'Booking', 'text'],
                ['status', 'Status', 'text'], ['checkin_time', 'Check-in', 'datetime'],
            ],
            'rows'    => $rows,
            'summary' => [['Jumlah peserta', count($rows), 'int']],
        ];
    }

    private function reportAttendance(array $f, ?array $ids): array
    {
        [$w, $b] = $this->where('e.id', 'e.event_date', $f, $ids);
        $rows    = $this->q(
            "SELECT e.event_name, e.event_date, COUNT(et.id) AS issued,
                    COALESCE(SUM(et.status = 'used'), 0) AS attended
               FROM events e
               LEFT JOIN bookings b ON b.event_id = e.id AND b.status = 'paid'
               LEFT JOIN booking_items bi ON bi.booking_id = b.id
               LEFT JOIN e_tickets et ON et.booking_item_id = bi.id
              WHERE e.deleted_at IS NULL $w GROUP BY e.id, e.event_name, e.event_date ORDER BY e.event_date DESC",
            $b
        );
        foreach ($rows as &$r) {
            $r['absent'] = (int) $r['issued'] - (int) $r['attended'];
            $r['rate']   = (int) $r['issued'] > 0 ? round($r['attended'] / $r['issued'] * 100, 1) : 0;
        }
        unset($r);
        $issued   = array_sum(array_column($rows, 'issued'));
        $attended = array_sum(array_column($rows, 'attended'));

        return [
            'columns' => [
                ['event_name', 'Acara', 'text'], ['event_date', 'Tanggal', 'date'], ['issued', 'Tiket Terbit', 'int'],
                ['attended', 'Hadir', 'int'], ['absent', 'Belum/Tidak Hadir', 'int'], ['rate', 'Kehadiran', 'percent'],
            ],
            'rows'    => $rows,
            'summary' => [
                ['Total tiket terbit', $issued, 'int'], ['Total hadir', $attended, 'int'],
                ['Tingkat kehadiran', $issued > 0 ? round($attended / $issued * 100, 1) : 0, 'percent'],
            ],
        ];
    }

    // ----------------------------------------------------------------- dashboard

    /** @param list<int>|null $ids */
    public function dashboard(?array $ids): array
    {
        $db = db_connect();
        // Filter ID acara aman (hanya integer) untuk disisipkan ke SQL.
        $in = $ids === null ? '' : ($ids ? ' IN (' . implode(',', array_map('intval', $ids)) . ')' : ' IN (0)');
        $ev = $in === '' ? '' : ' AND e.id' . $in;
        $bk = $in === '' ? '' : ' AND b.event_id' . $in;

        $one = static fn (string $sql, array $b = []) => $db->query($sql, $b)->getRowArray();

        $events  = $one("SELECT COUNT(*) AS n FROM events e WHERE e.deleted_at IS NULL $ev")['n'];
        $sold    = $one("SELECT COALESCE(SUM(tc.sold_qty),0) AS n, COALESCE(SUM(tc.quota),0) AS quota, COALESCE(SUM(GREATEST(tc.quota - tc.reserved_qty - tc.sold_qty,0)),0) AS avail
                           FROM ticket_categories tc JOIN events e ON e.id = tc.event_id WHERE tc.deleted_at IS NULL AND e.deleted_at IS NULL $ev");
        $paid    = $one("SELECT COUNT(*) AS n, COALESCE(SUM(b.total_amount),0) AS revenue FROM bookings b WHERE b.status = 'paid' $bk");
        $pending = $one("SELECT COUNT(*) AS n FROM bookings b WHERE b.status = 'pending' $bk")['n'];
        $checkin = $one("SELECT COUNT(*) AS issued, COALESCE(SUM(et.status = 'used'),0) AS attended
                           FROM e_tickets et JOIN booking_items bi ON bi.id = et.booking_item_id JOIN bookings b ON b.id = bi.booking_id WHERE b.status = 'paid' $bk");

        // Grafik 14 hari terakhir
        $chart = [];
        for ($i = 13; $i >= 0; $i--) {
            $chart[date('Y-m-d', strtotime("-$i day"))] = ['tickets' => 0, 'revenue' => 0];
        }
        $series = $db->query(
            "SELECT DATE(b.booking_date) AS d, COALESCE(SUM(b.total_amount),0) AS revenue,
                    COALESCE(SUM((SELECT SUM(quantity) FROM booking_items WHERE booking_id = b.id)),0) AS tickets
               FROM bookings b WHERE b.status = 'paid' AND b.booking_date >= ? $bk GROUP BY DATE(b.booking_date)",
            [date('Y-m-d', strtotime('-13 day'))]
        )->getResultArray();
        foreach ($series as $s) {
            if (isset($chart[$s['d']])) {
                $chart[$s['d']] = ['tickets' => (int) $s['tickets'], 'revenue' => (float) $s['revenue']];
            }
        }

        return [
            'events'    => (int) $events,
            'sold'      => (int) $sold['n'],
            'quota'     => (int) $sold['quota'],
            'available' => (int) $sold['avail'],
            'paid'      => (int) $paid['n'],
            'revenue'   => (float) $paid['revenue'],
            'pending'   => (int) $pending,
            'issued'    => (int) $checkin['issued'],
            'attended'  => (int) $checkin['attended'],
            'chart'     => $chart,
            'recent'    => $db->query(
                "SELECT b.booking_code, b.total_amount, b.status, b.booking_date, e.event_name, u.name AS buyer
                   FROM bookings b JOIN events e ON e.id = b.event_id JOIN users u ON u.id = b.user_id
                  WHERE 1 = 1 $bk ORDER BY b.id DESC LIMIT 6"
            )->getResultArray(),
            'popular'   => $db->query(
                "SELECT e.event_name, e.slug, e.event_date, COALESCE(SUM(tc.sold_qty),0) AS sold, COALESCE(SUM(tc.quota),0) AS quota
                   FROM events e LEFT JOIN ticket_categories tc ON tc.event_id = e.id AND tc.deleted_at IS NULL
                  WHERE e.deleted_at IS NULL $ev GROUP BY e.id, e.event_name, e.slug, e.event_date ORDER BY sold DESC, e.id DESC LIMIT 5"
            )->getResultArray(),
        ];
    }

    // ----------------------------------------------------------------- format & ekspor

    public static function format(mixed $value, string $type): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return match ($type) {
            'int'      => number_format((float) $value, 0, ',', '.'),
            'money'    => rupiah($value),
            'date'     => tgl((string) $value),
            'datetime' => waktu((string) $value),
            'percent'  => rtrim(rtrim(number_format((float) $value, 1, ',', '.'), '0'), ',') . '%',
            'method'   => PaymentService::methodLabel((string) $value),
            default    => (string) $value,
        };
    }

    /** Konten file XLSX (biner). Angka disimpan sebagai angka agar bisa dihitung di Excel. */
    public function toXlsx(array $report): string
    {
        $path = tempnam(sys_get_temp_dir(), 'tkt');
        $w    = new Writer();
        $w->openToFile($path);

        $bold = (new Style())->withFontBold(true);
        $w->addRow(Row::fromValuesWithStyle([$report['title']], $bold));
        $periode = trim(($report['filters']['from'] ?? '') . ' s/d ' . ($report['filters']['to'] ?? ''), ' s/d');
        if ($periode !== '') {
            $w->addRow(Row::fromValues(['Periode: ' . $periode]));
        }
        $w->addRow(Row::fromValues(['Dibuat: ' . date('d/m/Y H:i')]));
        $w->addRow(Row::fromValues([]));
        $w->addRow(Row::fromValuesWithStyle(array_column($report['columns'], 1), $bold));

        foreach ($report['rows'] as $r) {
            $vals = [];
            foreach ($report['columns'] as [$key, , $type]) {
                $v = $r[$key] ?? null;
                if (in_array($type, ['int', 'money', 'percent'], true) && is_numeric($v)) {
                    $vals[] = $v + 0;
                } elseif (in_array($type, ['date', 'datetime', 'method'], true)) {
                    $vals[] = $v === null || $v === '' ? '' : strip_tags(self::format($v, $type));
                } else {
                    $vals[] = $v === null ? '' : (string) $v;
                }
            }
            $w->addRow(Row::fromValues($vals));
        }

        if (! empty($report['summary'])) {
            $w->addRow(Row::fromValues([]));
            foreach ($report['summary'] as [$label, $value, $type]) {
                $w->addRow(Row::fromValuesWithStyle([$label, in_array($type, ['int', 'money', 'percent'], true) ? $value + 0 : self::format($value, $type)], $bold));
            }
        }

        $w->close();
        $content = (string) file_get_contents($path);
        @unlink($path);

        return $content;
    }

    // ----------------------------------------------------------------- util

    /** @return list<array<string,mixed>> */
    private function q(string $sql, array $binds = []): array
    {
        return db_connect()->query($sql, $binds)->getResultArray();
    }

    /**
     * Membangun klausa WHERE tambahan (diawali AND) untuk filter acara & periode.
     *
     * @param list<int>|null $ids
     *
     * @return array{0:string, 1:list<mixed>}
     */
    private function where(string $eventCol, ?string $dateCol, array $f, ?array $ids): array
    {
        $sql = '';
        $b   = [];

        if ($ids !== null) {
            $sql .= " AND $eventCol IN (" . ($ids ? implode(',', array_map('intval', $ids)) : '0') . ')';
        }
        if (! empty($f['event_id'])) {
            $sql .= " AND $eventCol = ?";
            $b[]  = (int) $f['event_id'];
        }
        if ($dateCol !== null) {
            if (! empty($f['from'])) {
                $sql .= " AND DATE($dateCol) >= ?";
                $b[]  = $f['from'];
            }
            if (! empty($f['to'])) {
                $sql .= " AND DATE($dateCol) <= ?";
                $b[]  = $f['to'];
            }
        }

        return [$sql, $b];
    }
}
