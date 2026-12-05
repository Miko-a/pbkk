<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ShipmentModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use RuntimeException;

/**
 * Pengelolaan kurir, nomor resi, dan status pengiriman (admin + operator).
 */
class ShipmentController extends BaseController
{
    public function index(): string
    {
        $status = (string) ($this->request->getGet('status') ?? 'packing');
        $model  = (new ShipmentModel())->withOrder()->orderBy('orders.created_at', 'DESC');
        if (isset(ShipmentModel::STATUS[$status])) {
            $model->where('shipments.status', $status);
        }

        return view('admin/shipments/index', [
            'title'     => 'Pengiriman',
            'shipments' => $model->paginate(15),
            'pager'     => $model->pager,
            'status'    => $status,
            'couriers'  => config('Shop')->couriers,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $shipment = (new ShipmentModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $couriers = config('Shop')->couriers;

        $rules = [
            'courier'         => ['label' => 'Kurir', 'rules' => 'required|in_list[' . implode(',', array_keys($couriers)) . ']'],
            'tracking_number' => ['label' => 'Nomor resi', 'rules' => 'permit_empty|alpha_numeric|max_length[50]'],
            'status'          => ['label' => 'Status pengiriman', 'rules' => 'required|in_list[packing,shipped,delivered]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        try {
            (new ShipmentModel())->updateShipping(
                $shipment,
                (string) $this->request->getPost('courier'),
                strtoupper(trim((string) $this->request->getPost('tracking_number'))) ?: null,
                (string) $this->request->getPost('status'),
                (int) session('user_id'),
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Data pengiriman berhasil diperbarui.');
    }
}
