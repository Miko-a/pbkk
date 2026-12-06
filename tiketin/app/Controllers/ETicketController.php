<?php

namespace App\Controllers;

use App\Services\PdfService;
use App\Services\QRCodeService;
use App\Services\TicketService;
use App\Exceptions\ForbiddenException;
use CodeIgniter\Exceptions\PageNotFoundException;

/** E-ticket (FR-045 s/d FR-051): daftar tiket, QR Code, unduh PDF, kirim email. */
class ETicketController extends BaseController
{
    public function index(): string
    {
        $qr      = new QRCodeService();
        $tickets = (new TicketService())->ticketsForUser($this->userId());
        foreach ($tickets as &$t) {
            $t['qr'] = $qr->dataUri($t['qr_token']);
        }

        return view('customer/tickets', ['title' => 'Tiket Saya', 'tickets' => $tickets]);
    }

    public function pdf(string $code)
    {
        $t = $this->accessibleTicket($code);

        $html = view('pdf/ticket', ['t' => $t, 'qr' => (new QRCodeService())->dataUri($t['qr_token'])]);
        $pdf  = (new PdfService())->render($html, 'A4', 'portrait');

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="E-Ticket-' . $t['ticket_code'] . '.pdf"')
            ->setBody($pdf);
    }

    public function email(string $code)
    {
        $t = $this->accessibleTicket($code);

        if (! $this->cfg->emailEnabled) {
            return $this->backWithErrors('Pengiriman email belum dikonfigurasi di server. Silakan unduh PDF.');
        }

        $to = $t['attendee_email'] ?: $t['buyer_email'];
        $pdf = (new PdfService())->render(view('pdf/ticket', ['t' => $t, 'qr' => (new QRCodeService())->dataUri($t['qr_token'])]));

        $mail = service('email');
        $mail->setTo($to)->setSubject('E-Ticket ' . $t['event_name'] . ' (' . $t['ticket_code'] . ')')
            ->setMessage("Halo {$t['attendee_name']},\n\nTerlampir e-ticket Anda untuk acara \"{$t['event_name']}\". Tunjukkan QR Code pada petugas saat masuk.\n\nSalam,\nTIKETIN")
            ->attach($pdf, 'attachment', 'E-Ticket-' . $t['ticket_code'] . '.pdf', 'application/pdf');

        if (! $mail->send(false)) {
            log_message('error', 'Gagal mengirim e-ticket: ' . $mail->printDebugger(['headers']));

            return $this->backWithErrors('Email gagal dikirim. Coba lagi nanti.');
        }
        log_activity('ticket_email', 'Mengirim e-ticket ' . $t['ticket_code'] . ' ke ' . $to);

        return redirect()->back()->with('success', 'E-ticket dikirim ke ' . esc($to) . '.');
    }

    // ============================================================ ADMIN / ORGANIZER

    public function adminIndex(): string
    {
        $db = db_connect();
        $b  = $db->table('e_tickets et')
            ->select('et.*, tc.ticket_name, b.booking_code, e.id AS event_id, e.event_name, u.name AS buyer_name')
            ->join('booking_items bi', 'bi.id = et.booking_item_id')->join('bookings b', 'b.id = bi.booking_id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')->join('events e', 'e.id = b.event_id')->join('users u', 'u.id = b.user_id');

        $ids = $this->manageableEventIds();
        if ($ids !== null) {
            $ids ? $b->whereIn('e.id', $ids) : $b->where('1 = 0', null, false);
        }
        if (in_array($this->request->getGet('status'), ['valid', 'used', 'cancelled'], true)) {
            $b->where('et.status', $this->request->getGet('status'));
        }
        if ($eid = (int) $this->request->getGet('event_id')) {
            $b->where('e.id', $eid);
        }
        if ($q = trim((string) $this->request->getGet('q'))) {
            $b->groupStart()->like('et.ticket_code', $q)->orLike('et.attendee_name', $q)->orLike('b.booking_code', $q)->groupEnd();
        }

        $page  = max(1, (int) $this->request->getGet('page_etickets'));
        $per   = $this->perPage();
        $total = (clone $b)->countAllResults(false);
        $rows  = $b->orderBy('et.id', 'DESC')->limit($per, ($page - 1) * $per)->get()->getResultArray();

        $pager = service('pager');
        $pager->setPath('admin/etickets', 'etickets');
        $pager->makeLinks($page, $per, $total, 'bootstrap', 0, 'etickets');

        $evq = $db->table('events')->select('id, event_name')->where('deleted_at', null)->orderBy('event_date', 'DESC');
        $ids !== null ? ($ids ? $evq->whereIn('id', $ids) : $evq->where('1 = 0', null, false)) : null;

        return view('admin/etickets/index', ['title' => 'E-Ticket', 'tickets' => $rows, 'pager' => $pager, 'pagerGroup' => 'etickets', 'events' => $evq->get()->getResultArray()]);
    }

    // ============================================================ privat

    /** Tiket yang boleh diakses: milik pembeli, atau admin/organizer pengelola acara. */
    private function accessibleTicket(string $code): array
    {
        $t = (new TicketService())->findByCode($code);
        if (! $t || $t['booking_status'] !== 'paid') {
            throw PageNotFoundException::forPageNotFound('Tiket tidak ditemukan.');
        }

        $own = (int) $t['user_id'] === $this->userId();
        $ids = $this->manageableEventIds();
        $mgr = in_array($this->role(), ['admin', 'organizer'], true) && ($ids === null || in_array((int) $t['event_id'], $ids, true));
        if (! $own && ! $mgr) {
            throw ForbiddenException::forPageForbidden('Anda tidak berhak mengakses tiket ini.');
        }

        return $t;
    }
}
