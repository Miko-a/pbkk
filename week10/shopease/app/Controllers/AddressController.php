<?php

namespace App\Controllers;

use App\Models\AddressModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Buku alamat customer (satu customer dapat menyimpan beberapa alamat).
 */
class AddressController extends BaseController
{
    private AddressModel $addresses;
    private int $userId;

    private const RULES = [
        'label'          => ['label' => 'Label alamat', 'rules' => 'required|max_length[50]'],
        'recipient_name' => ['label' => 'Nama penerima', 'rules' => 'required|max_length[100]'],
        'phone'          => ['label' => 'No. HP', 'rules' => 'required|numeric|min_length[9]|max_length[15]'],
        'address'        => ['label' => 'Alamat lengkap', 'rules' => 'required|min_length[10]|max_length[500]'],
        'city'           => ['label' => 'Kota/Kabupaten', 'rules' => 'required|max_length[100]'],
        'postal_code'    => ['label' => 'Kode pos', 'rules' => 'required|numeric|exact_length[5]'],
    ];

    public function __construct()
    {
        $this->addresses = new AddressModel();
        $this->userId    = (int) session('user_id');
    }

    public function index(): string
    {
        return view('frontend/addresses/index', [
            'title'     => 'Alamat Saya',
            'addresses' => $this->addresses->forUser($this->userId),
        ]);
    }

    public function new(): string
    {
        return view('frontend/addresses/form', ['title' => 'Tambah Alamat', 'address' => null, 'next' => $this->next()]);
    }

    public function create(): RedirectResponse
    {
        if (! $this->validate(self::RULES)) {
            return redirect()->back()->withInput();
        }

        $isFirst = $this->addresses->where('user_id', $this->userId)->countAllResults() === 0;
        $id      = (int) $this->addresses->insert($this->payload() + ['user_id' => $this->userId, 'is_default' => 0]);
        if ($isFirst || $this->request->getPost('is_default')) {
            $this->addresses->makeDefault($id, $this->userId);
        }

        return redirect()->to($this->next() === 'checkout' ? '/checkout' : '/akun/alamat')->with('success', 'Alamat berhasil disimpan.');
    }

    public function edit(int $id): string
    {
        return view('frontend/addresses/form', ['title' => 'Ubah Alamat', 'address' => $this->owned($id), 'next' => $this->next()]);
    }

    public function update(int $id): RedirectResponse
    {
        $this->owned($id);
        if (! $this->validate(self::RULES)) {
            return redirect()->back()->withInput();
        }

        $this->addresses->update($id, $this->payload());
        if ($this->request->getPost('is_default')) {
            $this->addresses->makeDefault($id, $this->userId);
        }

        return redirect()->to($this->next() === 'checkout' ? '/checkout' : '/akun/alamat')->with('success', 'Alamat berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $address = $this->owned($id);
        $this->addresses->delete($id);

        // Bila alamat utama dihapus, jadikan alamat lain sebagai utama.
        if ((int) $address['is_default']) {
            $next = $this->addresses->where('user_id', $this->userId)->orderBy('id')->first();
            if ($next !== null) {
                $this->addresses->makeDefault((int) $next['id'], $this->userId);
            }
        }

        return redirect()->to('/akun/alamat')->with('success', 'Alamat dihapus. Riwayat pesanan tetap menyimpan alamat lama.');
    }

    public function makeDefault(int $id): RedirectResponse
    {
        $this->owned($id);
        $this->addresses->makeDefault($id, $this->userId);

        return redirect()->to('/akun/alamat')->with('success', 'Alamat utama diperbarui.');
    }

    private function owned(int $id): array
    {
        $address = $this->addresses->findOwned($id, $this->userId);
        if ($address === null) {
            throw PageNotFoundException::forPageNotFound('Alamat tidak ditemukan.');
        }

        return $address;
    }

    private function payload(): array
    {
        $data = [];
        foreach (array_keys(self::RULES) as $field) {
            $data[$field] = trim((string) $this->request->getPost($field));
        }

        return $data;
    }

    /** Satu-satunya tujuan kembali yang diizinkan adalah halaman checkout. */
    private function next(): ?string
    {
        return ($this->request->getGetPost('next') === 'checkout') ? 'checkout' : null;
    }
}
