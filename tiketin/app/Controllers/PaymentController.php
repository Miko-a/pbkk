<?php

namespace App\Controllers;

use App\Services\BookingException;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\PdfService;
use App\Exceptions\ForbiddenException;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Pembayaran (FR-036 s/d FR-044): tagihan, transaksi, callback gateway, verifikasi manual, bukti transaksi. */
class PaymentController extends BaseController
{
    private PaymentService $payments;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->payments = new PaymentService();
    }

    // ============================================================ CUSTOMER

    /** Membuat transaksi pembayaran untuk sebuah booking. */
    public function store()
    {
        $code   = (string) $this->request->getPost('booking_code');
        $method = (string) $this->request->getPost('payment_method');

        try {
            $payment = $this->payments->create($code, $this->userId(), $method);
        } catch (BookingException $e) {
            return $this->backWithErrors($e->getMessage());
        }
        log_activity('payment_create', 'Membuat pembayaran ' . $payment['payment_reference']);

        return redirect()->to('/customer/payments/' . $payment['payment_reference']);
    }

    /** Halaman instruksi pembayaran. */
    public function pay(string $reference): string|\CodeIgniter\HTTP\RedirectResponse
    {
        (new BookingService())->expireOverdue(50);
        $p = $this->ownedPayment($reference);

        if ($p['booking_status'] === 'paid') {
            return redirect()->to('/customer/bookings/' . $p['booking_code'])->with('success', 'Pembayaran sudah diterima.');
        }

        $info = $this->payments->displayInfo($p);
        if ($info['type'] === 'qr') {
            $info['qr_img'] = (new \App\Services\QRCodeService())->dataUri($info['qr']);
        }

        return view('customer/payment', [
            'title'   => 'Pembayaran',
            'payment' => $p,
            'info'    => $info,
            'sandbox' => $this->cfg->sandbox,
        ]);
    }

    /** Polling status (dipakai halaman pembayaran untuk redirect otomatis saat lunas). */
    public function status(string $reference)
    {
        (new BookingService())->expireOverdue(20);
        $p = $this->ownedPayment($reference);

        return $this->json([
            'payment_status' => $p['payment_status'],
            'booking_status' => $p['booking_status'],
            'paid'           => $p['booking_status'] === 'paid',
            'redirect'       => site_url('customer/bookings/' . $p['booking_code']),
        ]);
    }

    /** SANDBOX: meniru gateway mengirim callback bertanda tangan ke endpoint webhook. */
    public function simulate(string $reference)
    {
        if (! $this->cfg->sandbox) {
            throw PageNotFoundException::forPageNotFound();
        }
        $p      = $this->ownedPayment($reference);
        $result = $this->request->getPost('result') === 'failed' ? 'failed' : 'paid';

        [$raw, $sig] = $this->payments->buildCallback($p, $result);
        $res         = $this->payments->handleCallback($raw, $sig);

        $ok = $res['http'] === 200 && in_array($res['status'], ['paid', 'failed'], true);
        if ($result === 'failed' && $ok) {
            return redirect()->to('/customer/bookings/' . $p['booking_code'])->with('errors', ['Pembayaran gagal (simulasi). Silakan coba metode lain selama booking belum kedaluwarsa.']);
        }

        return redirect()->to('/customer/bookings/' . $p['booking_code'])->with($ok ? 'success' : 'errors', $ok ? $res['message'] : [$res['message']]);
    }

    /** Bukti transaksi (FR-044). ?format=pdf untuk unduh PDF. */
    public function receipt(string $reference)
    {
        $p = $this->findPayment($reference);
        if (! $this->canView($p)) {
            throw ForbiddenException::forPageForbidden('Anda tidak berhak melihat bukti ini.');
        }
        if ($p['payment_status'] !== 'paid') {
            throw PageNotFoundException::forPageNotFound('Bukti transaksi hanya tersedia untuk pembayaran yang berhasil.');
        }

        $booking = (new BookingService())->detail($p['booking_code']);
        $data    = ['title' => 'Bukti Transaksi', 'payment' => $p, 'booking' => $booking];

        if ($this->request->getGet('format') === 'pdf') {
            $pdf = (new PdfService())->render(view('pdf/receipt', $data));

            return $this->response->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="Bukti-' . $p['payment_reference'] . '.pdf"')->setBody($pdf);
        }

        return view('customer/receipt', $data);
    }

    // ============================================================ WEBHOOK

    /** Callback payment gateway. Tanpa sesi/CSRF; autentikasi lewat signature HMAC (header X-Signature). */
    public function webhook()
    {
        $raw = (string) $this->request->getBody();
        $res = $this->payments->handleCallback($raw, $this->request->getHeaderLine('X-Signature') ?: null);

        return $this->response->setStatusCode($res['http'])->setJSON(['status' => $res['status'], 'message' => $res['message']]);
    }

    // ============================================================ ADMIN / ORGANIZER

    public function index(): string
    {
        $db = db_connect();
        $b  = $db->table('payments p')
            ->select('p.*, b.booking_code, b.event_id, e.event_name, u.name AS buyer_name')
            ->join('bookings b', 'b.id = p.booking_id')->join('events e', 'e.id = b.event_id')->join('users u', 'u.id = b.user_id');

        $ids = $this->manageableEventIds();
        if ($ids !== null) {
            $ids ? $b->whereIn('b.event_id', $ids) : $b->where('1 = 0', null, false);
        }
        if (in_array($this->request->getGet('status'), ['pending', 'paid', 'failed', 'expired', 'refunded'], true)) {
            $b->where('p.payment_status', $this->request->getGet('status'));
        }
        if ($q = trim((string) $this->request->getGet('q'))) {
            $b->groupStart()->like('p.payment_reference', $q)->orLike('b.booking_code', $q)->orLike('u.name', $q)->groupEnd();
        }

        $page  = max(1, (int) $this->request->getGet('page_payments'));
        $per   = $this->perPage();
        $total = (clone $b)->countAllResults(false);
        $rows  = $b->orderBy('p.id', 'DESC')->limit($per, ($page - 1) * $per)->get()->getResultArray();

        $pager = service('pager');
        $pager->setPath('admin/payments', 'payments');
        $pager->makeLinks($page, $per, $total, 'bootstrap', 0, 'payments');

        return view('admin/payments/index', ['title' => 'Data Pembayaran', 'payments' => $rows, 'pager' => $pager, 'pagerGroup' => 'payments']);
    }

    /** Verifikasi manual (mis. transfer bank). */
    public function verify($id = null)
    {
        $this->assertStaffScope((int) $id);
        $res = $this->payments->markPaidManually((int) $id);
        log_activity('payment_verify', 'Verifikasi manual pembayaran #' . (int) $id . ': ' . $res['result']);

        return redirect()->back()->with($res['result'] === 'paid' ? 'success' : 'errors', $res['result'] === 'paid' ? $res['message'] : [$res['message']]);
    }

    public function reject($id = null)
    {
        $this->assertStaffScope((int) $id);
        $res = $this->payments->settle((int) $id, 'failed');
        log_activity('payment_reject', 'Menolak pembayaran #' . (int) $id);

        return redirect()->back()->with('success', $res['message']);
    }

    // ============================================================ privat

    private function findPayment(string $reference): array
    {
        $p = db_connect()->query(
            'SELECT p.*, b.booking_code, b.user_id, b.event_id, b.status AS booking_status, b.expired_at, b.total_amount, e.event_name
               FROM payments p JOIN bookings b ON b.id = p.booking_id JOIN events e ON e.id = b.event_id
              WHERE p.payment_reference = ? LIMIT 1',
            [$reference]
        )->getRowArray();
        if (! $p) {
            throw PageNotFoundException::forPageNotFound('Pembayaran tidak ditemukan.');
        }

        return $p;
    }

    /** Pembayaran milik pengguna yang sedang login. */
    private function ownedPayment(string $reference): array
    {
        $p = $this->findPayment($reference);
        if ((int) $p['user_id'] !== $this->userId()) {
            throw PageNotFoundException::forPageNotFound('Pembayaran tidak ditemukan.');
        }

        return $p;
    }

    private function canView(array $p): bool
    {
        if ((int) $p['user_id'] === $this->userId()) {
            return true;
        }
        $ids = $this->manageableEventIds();

        return in_array($this->role(), ['admin', 'organizer'], true) && ($ids === null || in_array((int) $p['event_id'], $ids, true));
    }

    private function assertStaffScope(int $paymentId): void
    {
        $row = db_connect()->query('SELECT b.event_id FROM payments p JOIN bookings b ON b.id = p.booking_id WHERE p.id = ?', [$paymentId])->getRowArray();
        if (! $row) {
            throw PageNotFoundException::forPageNotFound('Pembayaran tidak ditemukan.');
        }
        $ids = $this->manageableEventIds();
        if ($ids !== null && ! in_array((int) $row['event_id'], $ids, true)) {
            throw ForbiddenException::forPageForbidden('Anda tidak berhak memverifikasi pembayaran ini.');
        }
    }
}
