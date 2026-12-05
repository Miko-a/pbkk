<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaymentModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Verifikasi pembayaran: hanya administrator (dibatasi lewat filter route auth:admin).
 */
class PaymentController extends BaseController
{
    public function index(): string
    {
        $status = (string) ($this->request->getGet('status') ?? 'waiting');
        $model  = (new PaymentModel())->withOrder()->orderBy('payments.updated_at', 'DESC');
        if (isset(PaymentModel::STATUS[$status])) {
            $model->where('payments.status', $status);
        }

        return view('admin/payments/index', [
            'title'    => 'Pembayaran',
            'payments' => $model->paginate(15),
            'pager'    => $model->pager,
            'status'   => $status,
        ]);
    }

    public function verify(int $id): RedirectResponse
    {
        $payment = (new PaymentModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $rules = [
            'decision' => ['label' => 'Keputusan', 'rules' => 'required|in_list[accept,reject]'],
            // Alasan wajib diisi bila pembayaran ditolak.
            'note'     => [
                'label' => 'Alasan penolakan',
                'rules' => ($this->request->getPost('decision') === 'reject' ? 'required|' : 'permit_empty|') . 'max_length[255]',
            ],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $accept = $this->request->getPost('decision') === 'accept';
        $note   = trim((string) $this->request->getPost('note')) ?: null;
        $ok     = (new PaymentModel())->decide($payment, $accept, (int) session('user_id'), $note);

        if (! $ok) {
            return redirect()->back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        return redirect()->back()->with('success', $accept
            ? 'Pembayaran diterima. Pesanan masuk ke tahap Diproses.'
            : 'Pembayaran ditolak. Customer diminta mengunggah bukti baru.');
    }
}
