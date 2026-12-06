<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Services\BookingException;
use App\Services\BookingService;
use App\Exceptions\ForbiddenException;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Pemesanan (FR-026 s/d FR-035). Logika stok & transaksi ada di BookingService. */
class BookingController extends BaseController
{
    private BookingService $service;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->service = new BookingService();
    }

    // ============================================================ CUSTOMER

    /** Langkah 1: pilih tiket -> halaman checkout (data peserta + ringkasan biaya). */
    public function checkout()
    {
        $eventId = (int) $this->request->getPost('event_id');
        $qty     = (array) $this->request->getPost('qty');

        try {
            $quote = $this->service->quote($eventId, $qty);
        } catch (BookingException $e) {
            return $this->backWithErrors($e->getMessage());
        }

        return $this->checkoutView($quote);
    }

    /**
     * Halaman checkout dirender oleh POST, sehingga redirect()->back() akan mengarah ke GET /customer/checkout
     * (tidak ada). Karena itu kegagalan pada langkah berikutnya merender ulang halaman ini langsung.
     *
     * @param list<string> $errors
     */
    private function checkoutView(array $quote, array $errors = [])
    {
        return view('customer/checkout', [
            'title'      => 'Checkout',
            'quote'      => $quote,
            'event'      => $quote['event'],
            'user'       => db_connect()->table('users')->where('id', $this->userId())->get()->getRowArray(),
            'minutes'    => $this->cfg->bookingExpiryMinutes,
            'posted'     => (array) $this->request->getPost('attendees'),
            'viewErrors' => $errors,
        ]);
    }

    /** Langkah 2: buat booking + reservasi stok. */
    public function store()
    {
        $eventId   = (int) $this->request->getPost('event_id');
        $qty       = (array) $this->request->getPost('qty');
        $attendees = (array) $this->request->getPost('attendees');

        // Validasi data peserta
        $errors = [];
        foreach ($qty as $tcId => $n) {
            for ($i = 0; $i < (int) $n; $i++) {
                $a     = $attendees[$tcId][$i] ?? [];
                $name  = trim((string) ($a['name'] ?? ''));
                $email = trim((string) ($a['email'] ?? ''));
                if ($name === '' || mb_strlen($name) > 100) {
                    $errors[] = 'Nama peserta wajib diisi (maks. 100 karakter).';
                    break 2;
                }
                if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Email peserta "' . esc($name) . '" tidak valid.';
                    break 2;
                }
            }
        }
        if ($errors) {
            return $this->rerenderCheckout($eventId, $qty, $errors);
        }

        try {
            $booking = $this->service->create($this->userId(), $eventId, $qty, $attendees);
        } catch (BookingException $e) {
            return $this->rerenderCheckout($eventId, $qty, [$e->getMessage()]);
        }
        log_activity('booking_create', 'Membuat booking ' . $booking['booking_code']);

        return redirect()->to('/customer/bookings/' . $booking['booking_code'])
            ->with('success', 'Booking berhasil dibuat. Selesaikan pembayaran sebelum ' . jam($booking['expired_at'] ? date('H:i:s', strtotime($booking['expired_at'])) : null) . '.');
    }

    /** Tampilkan checkout lagi dengan pesan error; jika tiket tak lagi bisa dipesan, kembali ke halaman acara. */
    private function rerenderCheckout(int $eventId, array $qty, array $errors)
    {
        try {
            return $this->checkoutView($this->service->quote($eventId, $qty), $errors);
        } catch (BookingException $e) {
            $slug = db_connect()->table('events')->select('slug')->where('id', $eventId)->get()->getRowArray()['slug'] ?? null;

            return redirect()->to($slug ? '/events/' . $slug : '/events')->with('errors', array_values(array_unique(array_merge($errors, [$e->getMessage()]))));
        }
    }

    public function index(): string
    {
        $this->service->expireOverdue(50);

        $bookings = new BookingModel();
        $bookings->select('bookings.*, e.event_name, e.event_date, e.slug')
            ->join('events e', 'e.id = bookings.event_id')
            ->where('bookings.user_id', $this->userId());
        if (in_array($this->request->getGet('status'), ['pending', 'paid', 'expired', 'cancelled', 'refunded'], true)) {
            $bookings->where('bookings.status', $this->request->getGet('status'));
        }

        return view('customer/bookings', [
            'title'    => 'Riwayat Pemesanan',
            'bookings' => $bookings->orderBy('bookings.id', 'DESC')->paginate($this->perPage(), 'bookings'),
            'pager'    => $bookings->pager,
        ]);
    }

    public function show(string $code): string
    {
        $this->service->expireOverdue(50);

        $booking = $this->service->detail($code);
        if (! $booking || (int) $booking['user_id'] !== $this->userId()) {
            throw PageNotFoundException::forPageNotFound('Booking tidak ditemukan.');
        }

        return view('customer/booking_detail', [
            'title'   => 'Booking ' . $code,
            'booking' => $booking,
            'methods' => \App\Services\PaymentService::METHODS,
        ]);
    }

    public function cancel(string $code)
    {
        try {
            $ok = $this->service->cancel($code, $this->userId());
        } catch (BookingException $e) {
            return $this->backWithErrors($e->getMessage());
        }
        if ($ok) {
            log_activity('booking_cancel', 'Membatalkan booking ' . $code);
        }

        return redirect()->to('/customer/bookings/' . $code)->with($ok ? 'success' : 'errors', $ok ? 'Booking dibatalkan dan stok dikembalikan.' : ['Booking tidak dapat dibatalkan.']);
    }

    // ============================================================ ADMIN / ORGANIZER

    public function adminIndex(): string
    {
        $this->service->expireOverdue(50);

        $bookings = new BookingModel();
        $bookings->select('bookings.*, e.event_name, u.name AS buyer_name, u.email AS buyer_email')
            ->join('events e', 'e.id = bookings.event_id')->join('users u', 'u.id = bookings.user_id');

        $ids = $this->manageableEventIds();
        if ($ids !== null) {
            $ids ? $bookings->whereIn('bookings.event_id', $ids) : $bookings->where('1 = 0', null, false);
        }
        if (in_array($this->request->getGet('status'), ['pending', 'paid', 'expired', 'cancelled', 'refunded'], true)) {
            $bookings->where('bookings.status', $this->request->getGet('status'));
        }
        if ($eid = (int) $this->request->getGet('event_id')) {
            $bookings->where('bookings.event_id', $eid);
        }
        if ($q = trim((string) $this->request->getGet('q'))) {
            $bookings->groupStart()->like('bookings.booking_code', $q)->orLike('u.name', $q)->orLike('u.email', $q)->groupEnd();
        }

        $evq = db_connect()->table('events')->select('id, event_name')->where('deleted_at', null)->orderBy('event_date', 'DESC');
        $ids !== null ? ($ids ? $evq->whereIn('id', $ids) : $evq->where('1 = 0', null, false)) : null;

        return view('admin/bookings/index', [
            'title'    => 'Data Pemesanan',
            'bookings' => $bookings->orderBy('bookings.id', 'DESC')->paginate($this->perPage(), 'bookings'),
            'pager'    => $bookings->pager,
            'events'   => $evq->get()->getResultArray(),
        ]);
    }

    public function adminShow(string $code): string
    {
        $booking = $this->service->detail($code);
        if (! $booking) {
            throw PageNotFoundException::forPageNotFound('Booking tidak ditemukan.');
        }
        $ids = $this->manageableEventIds();
        if ($ids !== null && ! in_array((int) $booking['event_id'], $ids, true)) {
            throw ForbiddenException::forPageForbidden('Anda tidak berhak melihat booking ini.');
        }

        return view('admin/bookings/show', ['title' => 'Booking ' . $code, 'booking' => $booking]);
    }
}
