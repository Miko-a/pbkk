<?php

namespace App\Services;

use App\Models\PaymentModel;

/**
 * Pembayaran + callback gateway (PRD 11.5).
 *
 * Callback: verifikasi signature HMAC-SHA256, cocokkan referensi/nominal/order,
 * cek transisi status, idempotent (gateway_event_id unik), dan semua callback
 * dicatat di payment_logs untuk audit.
 */
class PaymentService
{
    public const METHODS = [
        'va_bca'        => 'Virtual Account BCA',
        'va_mandiri'    => 'Virtual Account Mandiri',
        'va_bni'        => 'Virtual Account BNI',
        'qris'          => 'QRIS',
        'ewallet'       => 'E-Wallet (GoPay / OVO / DANA)',
        'bank_transfer' => 'Transfer Bank (konfirmasi manual)',
    ];

    public static function methodLabel(?string $method): string
    {
        return self::METHODS[$method] ?? ($method ?: '-');
    }

    // ---------------------------------------------------------------- membuat transaksi

    /**
     * Membuat percobaan pembayaran baru untuk booking pending.
     * Percobaan pending sebelumnya ditandai expired (digantikan).
     *
     * @throws BookingException
     */
    public function create(string $bookingCode, int $userId, string $method, bool $asAdmin = false): array
    {
        if (! isset(self::METHODS[$method])) {
            throw new BookingException('Metode pembayaran tidak valid.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $b = $db->query('SELECT * FROM bookings WHERE booking_code = ? FOR UPDATE', [$bookingCode])->getRowArray();
            if (! $b || (! $asAdmin && (int) $b['user_id'] !== $userId)) {
                throw new BookingException('Booking tidak ditemukan.');
            }
            if ($b['status'] !== 'pending') {
                throw new BookingException('Booking ini tidak dapat dibayar (status: ' . $b['status'] . ').');
            }
            if ($b['expired_at'] && $b['expired_at'] < date('Y-m-d H:i:s')) {
                throw new BookingException('Batas waktu pembayaran sudah lewat.');
            }

            $db->query("UPDATE payments SET payment_status = 'expired' WHERE booking_id = ? AND payment_status = 'pending'", [$b['id']]);

            $payments = new PaymentModel();
            $payments->insert([
                'booking_id'        => $b['id'],
                'payment_reference' => 'PAY-' . strtoupper(bin2hex(random_bytes(6))),
                'payment_method'    => $method,
                'amount'            => $b['total_amount'],
                'payment_status'    => 'pending',
            ]);
            $payment = $payments->find($payments->getInsertID());

            $db->transCommit();

            return $payment;
        } catch (\Throwable $e) {
            $db->transRollback();

            throw $e;
        }
    }

    /** Data tampilan instruksi bayar (simulasi gateway). */
    public function displayInfo(array $payment): array
    {
        $ref    = $payment['payment_reference'];
        $method = $payment['payment_method'];
        $digits = sprintf('%010d', hexdec(substr(md5($ref), 0, 8)) % 10000000000);

        return match (true) {
            str_starts_with((string) $method, 'va_') => [
                'type'   => 'va',
                'title'  => self::methodLabel($method),
                'number' => ['va_bca' => '39158', 'va_mandiri' => '88608', 'va_bni' => '8808'][$method] . $digits,
                'steps'  => ['Buka aplikasi mobile/internet banking Anda.', 'Pilih menu Transfer > Virtual Account.', 'Masukkan nomor Virtual Account di atas.', 'Pastikan nominal sesuai, lalu konfirmasi pembayaran.'],
            ],
            $method === 'qris', $method === 'ewallet' => [
                'type'   => 'qr',
                'title'  => self::methodLabel($method),
                'qr'     => 'TIKETIN-PAY|' . $ref . '|' . (int) $payment['amount'],
                'steps'  => ['Buka aplikasi e-wallet atau mobile banking yang mendukung QRIS.', 'Pindai QR Code di atas.', 'Periksa nominal, lalu konfirmasi pembayaran.'],
            ],
            default => [
                'type'   => 'transfer',
                'title'  => self::methodLabel($method),
                'number' => '1234567890 a.n. PT TIKETIN Indonesia',
                'steps'  => ['Transfer tepat sesuai nominal ke rekening di atas.', 'Cantumkan referensi pembayaran pada berita transfer.', 'Admin akan memverifikasi pembayaran Anda secara manual.'],
            ],
        };
    }

    // ---------------------------------------------------------------- signature & callback

    public function sign(string $rawBody): string
    {
        return hash_hmac('sha256', $rawBody, config('Tiketin')->gatewaySecret);
    }

    /**
     * Sandbox: membuat payload callback bertanda tangan seperti yang dikirim gateway.
     *
     * @return array{0:string,1:string} [raw body, signature]
     */
    public function buildCallback(array $payment, string $status = 'paid'): array
    {
        $booking = db_connect()->table('bookings')->select('booking_code')->where('id', $payment['booking_id'])->get()->getRowArray();
        $raw     = json_encode([
            'gateway_event_id'  => 'evt_' . bin2hex(random_bytes(10)),
            'order_id'          => $booking['booking_code'] ?? '',
            'payment_reference' => $payment['payment_reference'],
            'status'            => $status,
            'amount'            => (float) $payment['amount'],
            'timestamp'         => time(),
        ]);

        return [$raw, $this->sign($raw)];
    }

    /**
     * Memproses callback dari gateway.
     *
     * @return array{http:int, status:string, message:string}
     */
    public function handleCallback(string $raw, ?string $signature): array
    {
        $db    = db_connect();
        $valid = $signature !== null && $signature !== '' && hash_equals($this->sign($raw), strtolower(trim($signature)));
        $data  = json_decode($raw, true);
        $logId = null;

        $payloadLog = mb_substr($raw, 0, 60000);

        // 1) Signature wajib valid. Callback tidak sah tetap dicatat (tanpa gateway_event_id).
        if (! $valid) {
            $this->writeLog(null, null, $payloadLog, false);
            log_message('warning', 'Webhook pembayaran: signature tidak valid dari ' . service('request')->getIPAddress());

            return ['http' => 401, 'status' => 'invalid_signature', 'message' => 'Signature tidak valid.'];
        }

        // 2) Struktur payload
        $need = ['gateway_event_id', 'payment_reference', 'status', 'amount', 'timestamp', 'order_id'];
        if (! is_array($data) || array_diff($need, array_keys($data))) {
            $this->writeLog(null, null, $payloadLog, true);

            return ['http' => 400, 'status' => 'bad_request', 'message' => 'Payload tidak lengkap.'];
        }
        if (! in_array($data['status'], ['paid', 'failed', 'expired'], true)) {
            $this->writeLog(null, (string) $data['gateway_event_id'], $payloadLog, true);

            return ['http' => 400, 'status' => 'bad_request', 'message' => 'Status tidak dikenal.'];
        }

        // 3) Anti-replay: timestamp harus dekat dengan waktu sekarang
        if (abs(time() - (int) $data['timestamp']) > config('Tiketin')->webhookTolerance) {
            $this->writeLog(null, null, $payloadLog, true);

            return ['http' => 400, 'status' => 'stale', 'message' => 'Timestamp callback kedaluwarsa.'];
        }

        // 4) Idempotency: gateway_event_id yang sama hanya diproses sekali (unique index)
        try {
            $logId = $this->writeLog(null, (string) $data['gateway_event_id'], $payloadLog, true);
        } catch (\Throwable $e) {
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return ['http' => 200, 'status' => 'duplicate', 'message' => 'Callback sudah diproses sebelumnya.'];
            }

            throw $e;
        }

        // 5) Cocokkan referensi, order dan nominal
        $payment = $db->query(
            'SELECT p.*, b.booking_code FROM payments p JOIN bookings b ON b.id = p.booking_id WHERE p.payment_reference = ? LIMIT 1',
            [(string) $data['payment_reference']]
        )->getRowArray();

        if (! $payment) {
            return ['http' => 404, 'status' => 'unknown_reference', 'message' => 'Referensi pembayaran tidak dikenal.'];
        }
        $db->table('payment_logs')->where('id', $logId)->update(['payment_id' => $payment['id']]);

        if ((string) $data['order_id'] !== $payment['booking_code']) {
            return ['http' => 422, 'status' => 'order_mismatch', 'message' => 'Order tidak cocok dengan pembayaran.'];
        }
        if (abs((float) $data['amount'] - (float) $payment['amount']) > 0.009) {
            log_message('warning', 'Webhook pembayaran: nominal tidak cocok untuk ' . $payment['payment_reference']);

            return ['http' => 422, 'status' => 'amount_mismatch', 'message' => 'Nominal tidak cocok.'];
        }

        // 6) Terapkan perubahan status
        $result = $this->settle((int) $payment['id'], $data['status']);
        $db->table('payment_logs')->where('id', $logId)->update(['processed_at' => date('Y-m-d H:i:s')]);

        return ['http' => 200, 'status' => $result['result'], 'message' => $result['message']];
    }

    /** Verifikasi manual oleh admin/organizer (konfirmasi transfer bank). */
    public function markPaidManually(int $paymentId): array
    {
        return $this->settle($paymentId, 'paid');
    }

    // ---------------------------------------------------------------- perubahan status

    /**
     * Menerapkan status pembayaran. Atomik: booking dikunci lebih dulu, lalu payment.
     * Saat 'paid': stok berpindah reserved -> sold, booking jadi paid, e-ticket diterbitkan.
     *
     * @return array{result:string, message:string}
     */
    public function settle(int $paymentId, string $newStatus): array
    {
        $db = db_connect();
        $db->transBegin();

        try {
            $pre = $db->table('payments')->select('booking_id')->where('id', $paymentId)->get()->getRowArray();
            if (! $pre) {
                $db->transRollback();

                return ['result' => 'not_found', 'message' => 'Pembayaran tidak ditemukan.'];
            }

            $booking = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$pre['booking_id']])->getRowArray();
            $payment = $db->query('SELECT * FROM payments WHERE id = ? FOR UPDATE', [$paymentId])->getRowArray();

            // Sudah final -> idempotent
            if (in_array($payment['payment_status'], ['paid', 'refunded'], true)) {
                $db->transRollback();

                return ['result' => 'duplicate', 'message' => 'Pembayaran sudah diproses.'];
            }

            if ($newStatus !== 'paid') {
                if ($payment['payment_status'] === 'pending') {
                    $db->query('UPDATE payments SET payment_status = ? WHERE id = ?', [$newStatus, $paymentId]);
                }
                $db->transCommit();

                return ['result' => $newStatus, 'message' => 'Status pembayaran diperbarui: ' . $newStatus . '.'];
            }

            $items = $db->table('booking_items')->where('booking_id', $booking['id'])->orderBy('ticket_category_id')->get()->getResultArray();

            // Booking sudah lunas lewat pembayaran lain -> pembayaran ini dobel, perlu refund
            if ($booking['status'] === 'paid' || $booking['status'] === 'refunded') {
                $db->query("UPDATE payments SET payment_status = 'refunded' WHERE id = ?", [$paymentId]);
                $db->transCommit();
                log_message('warning', 'Pembayaran ganda untuk booking ' . $booking['booking_code'] . ', perlu refund: ' . $payment['payment_reference']);

                return ['result' => 'double_payment', 'message' => 'Booking sudah lunas; pembayaran ganda perlu dikembalikan.'];
            }

            // Pembayaran terlambat (booking sudah expired/cancelled): coba reservasi ulang stok
            if (in_array($booking['status'], ['expired', 'cancelled'], true)) {
                $ok = true;
                foreach ($items as $it) {
                    $tc = $db->query('SELECT * FROM ticket_categories WHERE id = ? FOR UPDATE', [$it['ticket_category_id']])->getRowArray();
                    if (! $tc || TicketService::available($tc) < (int) $it['quantity']) {
                        $ok = false;
                    }
                }
                if (! $ok) {
                    $db->query("UPDATE payments SET payment_status = 'refunded' WHERE id = ?", [$paymentId]);
                    $db->transCommit();
                    log_message('warning', 'Pembayaran terlambat & stok habis, perlu refund: ' . $payment['payment_reference']);

                    return ['result' => 'late_refund', 'message' => 'Pembayaran terlambat dan stok sudah habis; dana perlu dikembalikan.'];
                }
                foreach ($items as $it) {
                    $db->query('UPDATE ticket_categories SET reserved_qty = reserved_qty + ? WHERE id = ?', [$it['quantity'], $it['ticket_category_id']]);
                }
            }

            // Finalisasi: reserved -> sold
            foreach ($items as $it) {
                $db->query(
                    'UPDATE ticket_categories SET reserved_qty = GREATEST(reserved_qty - ?, 0), sold_qty = sold_qty + ? WHERE id = ?',
                    [$it['quantity'], $it['quantity'], $it['ticket_category_id']]
                );
            }
            $now = date('Y-m-d H:i:s');
            $db->query("UPDATE payments SET payment_status = 'paid', paid_at = ? WHERE id = ?", [$now, $paymentId]);
            $db->query("UPDATE payments SET payment_status = 'expired' WHERE booking_id = ? AND id <> ? AND payment_status = 'pending'", [$booking['id'], $paymentId]);
            $db->query("UPDATE bookings SET status = 'paid', updated_at = ? WHERE id = ?", [$now, $booking['id']]);

            (new TicketService())->issueTickets((int) $booking['id']);

            $db->transCommit();

            log_activity('payment_paid', 'Pembayaran ' . $payment['payment_reference'] . ' untuk booking ' . $booking['booking_code'] . ' terverifikasi.', (int) $booking['user_id']);

            return ['result' => 'paid', 'message' => 'Pembayaran berhasil. E-ticket telah diterbitkan.'];
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal memproses pembayaran #' . $paymentId . ': ' . $e->getMessage());

            throw $e;
        }
    }

    private function writeLog(?int $paymentId, ?string $gatewayEventId, string $payload, bool $signatureValid): int
    {
        $db = db_connect();
        $ok = $db->table('payment_logs')->insert([
            'payment_id'       => $paymentId,
            'gateway_event_id' => $gatewayEventId,
            'payload'          => $payload,
            'signature_valid'  => $signatureValid ? 1 : 0,
            'processed_at'     => null,
        ]);
        if ($ok === false) {
            // Jangan bergantung pada DBDebug: duplikat gateway_event_id harus terdeteksi.
            throw new \RuntimeException($db->error()['message'] ?? 'Gagal menulis payment_logs');
        }

        return (int) $db->insertID();
    }
}
