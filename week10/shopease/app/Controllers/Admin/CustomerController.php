<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AddressModel;
use App\Models\OrderModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class CustomerController extends BaseController
{
    public function index(): string
    {
        $q     = trim((string) $this->request->getGet('q'));
        $users = (new UserModel())->customersWithStats($q);

        return view('admin/customers/index', [
            'title'     => 'Pelanggan',
            'customers' => $users->paginate(15),
            'pager'     => $users->pager,
            'q'         => $q,
        ]);
    }

    public function show(int $id): string
    {
        $customer = $this->find($id);

        return view('admin/customers/show', [
            'title'     => $customer['name'],
            'customer'  => $customer,
            'addresses' => (new AddressModel())->forUser($id),
            'orders'    => (new OrderModel())->forUser($id),
        ]);
    }

    /** Aktifkan / nonaktifkan akun customer (akun nonaktif tidak bisa login). */
    public function toggle(int $id): RedirectResponse
    {
        $customer = $this->find($id);
        $active   = (int) $customer['is_active'] ? 0 : 1;
        (new UserModel())->update($id, ['is_active' => $active]);

        return redirect()->to('/admin/pelanggan/' . $id)
            ->with('success', 'Akun ' . $customer['name'] . ($active ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    private function find(int $id): array
    {
        $customer = (new UserModel())->where('role', 'customer')->find($id);

        return $customer ?? throw PageNotFoundException::forPageNotFound('Pelanggan tidak ditemukan.');
    }
}
