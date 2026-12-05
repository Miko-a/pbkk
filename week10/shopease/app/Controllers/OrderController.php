<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;

/**
 * Riwayat & detail pesanan customer, unggah bukti bayar, batal, dan konfirmasi diterima.
 */
class OrderController extends BaseController
{
    public function index(): string
    {
        return view('frontend/orders', [
            'title'  => 'Pesanan Saya',
            'orders' => (new OrderModel())->forUser((int) session('user_id')),
        ]);
    }

    public function show(string $invoice): string
    {
        $order = $this->ownedOrder($invoice);

        return view('frontend/order_detail', [
            'title'        => 'Pesanan ' . $order['invoice'],
            'order'        => (new OrderModel())->detail((int) $order['id']),
            'bankAccounts' => config('Shop')->bankAccounts,
            'maxUploadKb'  => config('Shop')->maxUploadKb,
        ]);
    }

    public function pay(string $invoice): RedirectResponse
    {
        $order = $this->ownedOrder($invoice);
        $back  = '/pesanan/' . $order['invoice'];

        if ($order['status'] !== 'pending') {
            return redirect()->to($back)->with('error', 'Pesanan ini tidak sedang menunggu pembayaran.');
        }

        $max   = config('Shop')->maxUploadKb;
        $rules = [
            'bank_name'    => ['label' => 'Bank pengirim', 'rules' => 'required|max_length[50]'],
            'account_name' => ['label' => 'Nama pemilik rekening', 'rules' => 'required|max_length[100]'],
            'proof'        => [
                'label' => 'Bukti pembayaran',
                'rules' => "uploaded[proof]|max_size[proof,{$max}]|is_image[proof]|mime_in[proof,image/jpeg,image/png,image/webp]|ext_in[proof,jpg,jpeg,png,webp]",
            ],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to($back)->withInput()->with('error', 'Bukti pembayaran belum valid. ' . implode(' ', $this->validator->getErrors()));
        }

        $file = $this->request->getFile('proof');
        // Nama file dibuat oleh sistem; file disimpan di writable (tidak bisa diakses langsung lewat URL).
        $name = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/payments', $name);

        try {
            $old = (new PaymentModel())->submit($order, [
                'bank_name'    => trim((string) $this->request->getPost('bank_name')),
                'account_name' => trim((string) $this->request->getPost('account_name')),
                'proof_image'  => $name,
            ]);
        } catch (RuntimeException $e) {
            @unlink(WRITEPATH . 'uploads/payments/' . $name);

            return redirect()->to($back)->with('error', $e->getMessage());
        }

        if ($old !== null && $old !== $name) {
            @unlink(WRITEPATH . 'uploads/payments/' . basename($old));
        }

        return redirect()->to($back)->with('success', 'Bukti pembayaran terkirim. Pesanan menunggu verifikasi admin.');
    }

    public function cancel(string $invoice): RedirectResponse
    {
        $order = $this->ownedOrder($invoice);

        $ok = (new OrderModel())->cancel((int) $order['id'], ['pending'], 'Dibatalkan oleh customer.');

        return redirect()->to('/pesanan/' . $order['invoice'])->with(
            $ok ? 'success' : 'error',
            $ok ? 'Pesanan dibatalkan dan stok produk telah dikembalikan.' : 'Pesanan hanya bisa dibatalkan selama belum dibayar.',
        );
    }

    public function received(string $invoice): RedirectResponse
    {
        $order = $this->ownedOrder($invoice);
        $ok    = (new ShipmentModel())->confirmReceived((int) $order['id']);

        return redirect()->to('/pesanan/' . $order['invoice'])->with(
            $ok ? 'success' : 'error',
            $ok ? 'Terima kasih! Pesanan telah selesai.' : 'Pesanan belum dalam status dikirim.',
        );
    }

    /** Menampilkan file bukti pembayaran: hanya untuk pemilik pesanan, admin, atau operator. */
    public function proof(int $paymentId): ResponseInterface
    {
        $payment = (new PaymentModel())->find($paymentId);
        $order   = $payment !== null ? (new OrderModel())->find($payment['order_id']) : null;

        if ($order === null || ! (has_role('admin', 'operator') || (int) $order['user_id'] === (int) session('user_id'))) {
            throw PageNotFoundException::forPageNotFound();
        }

        $path = WRITEPATH . 'uploads/payments/' . basename((string) $payment['proof_image']);
        if (! is_file($path)) {
            throw PageNotFoundException::forPageNotFound('File bukti pembayaran tidak ditemukan.');
        }

        $mime = str_ends_with($path, '.svg') ? 'image/svg+xml' : (mime_content_type($path) ?: 'application/octet-stream');

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Security-Policy', "default-src 'none'; style-src 'unsafe-inline'")
            ->setHeader('Cache-Control', 'private, max-age=600')
            ->setBody((string) file_get_contents($path));
    }

    private function ownedOrder(string $invoice): array
    {
        $order = (new OrderModel())->findByInvoice($invoice, (int) session('user_id'));
        if ($order === null) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return $order;
    }
}
