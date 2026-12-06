<?php

namespace App\Controllers;

use App\Services\QRCodeService;

/**
 * Validasi QR Code & check-in (FR-052 s/d FR-060, PRD 11.4).
 * Officer hanya untuk acara yang ditugaskan; organizer untuk acaranya; admin untuk semua.
 */
class ValidationController extends BaseController
{
    public function index(): string
    {
        $events = $this->scannableEvents();
        $selected = (int) $this->request->getGet('event_id');
        if (! in_array($selected, $this->scannableIds($events), true)) {
            // Default: acara hari ini, jika tidak ada ambil yang terdekat
            $today    = array_values(array_filter($events, static fn ($e) => $e['event_date'] === date('Y-m-d')));
            $selected = (int) (($today[0] ?? $events[0] ?? ['id' => 0])['id']);
        }

        $db     = db_connect();
        $recent = [];
        $stats  = ['issued' => 0, 'attended' => 0];
        if ($selected) {
            $stats = $db->query(
                "SELECT COUNT(et.id) AS issued, COALESCE(SUM(et.status = 'used'),0) AS attended
                   FROM e_tickets et JOIN booking_items bi ON bi.id = et.booking_item_id JOIN bookings b ON b.id = bi.booking_id
                  WHERE b.event_id = ? AND b.status = 'paid'",
                [$selected]
            )->getRowArray();
            $recent = $this->recent($selected, 8);
        }

        return view('officer/scan', [
            'title'    => 'Scan Tiket',
            'events'   => $events,
            'selected' => $selected,
            'stats'    => $stats,
            'recent'   => $recent,
        ]);
    }

    /** AJAX: validasi hasil scan / kode manual dan catat check-in. */
    public function validateTicket()
    {
        $eventId = (int) $this->request->getPost('event_id');
        $code    = (string) $this->request->getPost('code');

        if (! in_array($eventId, $this->scannableIds(), true)) {
            return $this->json(['ok' => false, 'code' => 'forbidden', 'message' => 'Anda tidak bertugas pada acara ini.'], 403);
        }

        $result = (new QRCodeService())->checkIn($code, $eventId, $this->userId());
        if ($result['ok']) {
            log_activity('checkin', 'Check-in tiket ' . ($result['ticket']['ticket_code'] ?? ''));
        }

        $db   = db_connect();
        $stat = $db->query(
            "SELECT COUNT(et.id) AS issued, COALESCE(SUM(et.status = 'used'),0) AS attended
               FROM e_tickets et JOIN booking_items bi ON bi.id = et.booking_item_id JOIN bookings b ON b.id = bi.booking_id
              WHERE b.event_id = ? AND b.status = 'paid'",
            [$eventId]
        )->getRowArray();

        return $this->json($result + ['stats' => ['issued' => (int) $stat['issued'], 'attended' => (int) $stat['attended']], 'recent' => $this->recent($eventId, 8)]);
    }

    /** Riwayat check-in + rekap kehadiran per acara. */
    public function history(): string
    {
        $ids = $this->manageableEventIds();

        $b = db_connect()->table('check_ins ci')
            ->select('ci.*, et.ticket_code, et.attendee_name, tc.ticket_name, e.id AS event_id, e.event_name, u.name AS officer_name')
            ->join('e_tickets et', 'et.id = ci.e_ticket_id')->join('booking_items bi', 'bi.id = et.booking_item_id')
            ->join('bookings b', 'b.id = bi.booking_id')->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->join('events e', 'e.id = b.event_id')->join('users u', 'u.id = ci.officer_id');
        if ($ids !== null) {
            $ids ? $b->whereIn('e.id', $ids) : $b->where('1 = 0', null, false);
        }
        if ($eid = (int) $this->request->getGet('event_id')) {
            $b->where('e.id', $eid);
        }
        if (in_array($this->request->getGet('status'), ['success', 'rejected'], true)) {
            $b->where('ci.status', $this->request->getGet('status'));
        }
        if ($q = trim((string) $this->request->getGet('q'))) {
            $b->groupStart()->like('et.ticket_code', $q)->orLike('et.attendee_name', $q)->groupEnd();
        }

        $page  = max(1, (int) $this->request->getGet('page_checkins'));
        $per   = 15;
        $total = (clone $b)->countAllResults(false);
        $rows  = $b->orderBy('ci.id', 'DESC')->limit($per, ($page - 1) * $per)->get()->getResultArray();

        $pager = service('pager');
        $pager->setPath('officer/checkins', 'checkins');
        $pager->makeLinks($page, $per, $total, 'bootstrap', 0, 'checkins');

        $recap = (new \App\Services\ReportService())->build('attendance', ['event_id' => $eid ?: null], $ids);

        return view('officer/history', [
            'title'      => 'Riwayat Check-in',
            'checkins'   => $rows,
            'pager'      => $pager,
            'pagerGroup' => 'checkins',
            'events'     => $this->scannableEvents(),
            'recap'      => $recap['rows'],
        ]);
    }

    // ---------------------------------------------------------------- privat

    /** Acara yang boleh dijaga pengguna ini (belum diarsipkan), urut tanggal terdekat. */
    private function scannableEvents(): array
    {
        $ids = $this->manageableEventIds();
        $b   = db_connect()->table('events')->select('id, event_name, event_date, start_time, venue, status')
            ->where('deleted_at', null)->whereIn('status', ['published', 'draft'])
            // Acara yang paling dekat dengan hari ini (hari ini / mendatang) tampil lebih dulu.
            ->orderBy('ABS(DATEDIFF(event_date, ' . db_connect()->escape(date('Y-m-d')) . '))', 'ASC', false)->orderBy('id');
        if ($ids !== null) {
            $ids ? $b->whereIn('id', $ids) : $b->where('1 = 0', null, false);
        }

        return $b->get()->getResultArray();
    }

    /** @return list<int> */
    private function scannableIds(?array $events = null): array
    {
        return array_map('intval', array_column($events ?? $this->scannableEvents(), 'id'));
    }

    private function recent(int $eventId, int $limit): array
    {
        return db_connect()->query(
            'SELECT ci.checkin_time, ci.status, et.ticket_code, et.attendee_name, tc.ticket_name
               FROM check_ins ci JOIN e_tickets et ON et.id = ci.e_ticket_id JOIN booking_items bi ON bi.id = et.booking_item_id
               JOIN bookings b ON b.id = bi.booking_id JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
              WHERE b.event_id = ? ORDER BY ci.id DESC LIMIT ' . (int) $limit,
            [$eventId]
        )->getResultArray();
    }
}
