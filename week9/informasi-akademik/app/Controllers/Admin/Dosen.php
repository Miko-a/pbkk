<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * CRUD dosen. Setiap dosen otomatis punya akun login:
 * username = NIP, password awal = NIP.
 */
class Dosen extends BaseController
{
    private const FIELDS = ['nip', 'nama', 'email', 'no_hp'];

    private DosenModel $dosen;
    private UserModel $users;

    public function __construct()
    {
        $this->dosen = new DosenModel();
        $this->users = new UserModel();
    }

    public function index(): string
    {
        $dosen = $this->dosen
            ->select('dosen.*, (SELECT COUNT(*) FROM kelas WHERE kelas.dosen_id = dosen.id) AS jumlah_kelas', false)
            ->select('(SELECT COUNT(*) FROM mahasiswa WHERE mahasiswa.dosen_wali_id = dosen.id) AS jumlah_wali', false)
            ->orderBy('nama')
            ->findAll();

        return view('admin/dosen/index', ['title' => 'Data Dosen', 'dosen' => $dosen]);
    }

    public function new(): string
    {
        return view('admin/dosen/form', ['title' => 'Tambah Dosen', 'dosen' => null]);
    }

    public function create(): RedirectResponse
    {
        $data = $this->input();

        if (! $this->validateData($data, $this->rules(null))) {
            return redirect()->back()->withInput();
        }

        $db = db_connect();
        $db->transStart();
        $userId = $this->users->insert([
            'name'     => $data['nama'],
            'username' => $data['nip'],
            'email'    => $data['email'],
            'password' => password_hash($data['nip'], PASSWORD_DEFAULT),
            'role'     => 'dosen',
        ]);
        $this->dosen->insert($data + ['user_id' => $userId]);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data dosen.');
        }

        return redirect()->to('/admin/dosen')->with(
            'success',
            "Dosen {$data['nama']} ditambahkan. Akun login: username dan password awal = {$data['nip']}."
        );
    }

    public function edit(int $id): string
    {
        return view('admin/dosen/form', ['title' => 'Edit Dosen', 'dosen' => $this->findOrFail($id)]);
    }

    public function update(int $id): RedirectResponse
    {
        $dosen = $this->findOrFail($id);
        $data  = $this->input();

        if (! $this->validateData($data, $this->rules($dosen))) {
            return redirect()->back()->withInput();
        }

        $akun = ['name' => $data['nama'], 'username' => $data['nip'], 'email' => $data['email']];
        if ($this->request->getPost('reset_password')) {
            $akun['password'] = password_hash($data['nip'], PASSWORD_DEFAULT);
        }

        $db = db_connect();
        $db->transStart();
        $this->dosen->update($id, $data);
        $this->users->update($dosen['user_id'], $akun);
        $db->transComplete();

        $pesan = "Data dosen {$data['nama']} diperbarui.";
        if (isset($akun['password'])) {
            $pesan .= ' Password direset menjadi NIP.';
        }

        return redirect()->to('/admin/dosen')->with('success', $pesan);
    }

    public function delete(int $id): RedirectResponse
    {
        $dosen = $this->findOrFail($id);

        if ((new KelasModel())->where('dosen_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/dosen')
                ->with('error', "Dosen {$dosen['nama']} masih mengajar kelas. Pindahkan atau hapus kelasnya dulu.");
        }

        // Akun user dihapus -> data dosen ikut terhapus, mahasiswa perwaliannya jadi tanpa wali.
        $this->users->delete($dosen['user_id']);

        return redirect()->to('/admin/dosen')->with('success', "Dosen {$dosen['nama']} dihapus.");
    }

    private function input(): array
    {
        $data = array_map(static fn ($v) => trim((string) $v), $this->request->getPost(self::FIELDS));

        $data['email'] = $data['email'] === '' ? null : $data['email'];
        $data['no_hp'] = $data['no_hp'] === '' ? null : $data['no_hp'];

        return $data;
    }

    private function rules(?array $dosen): array
    {
        $ignoreDosen = $dosen === null ? '' : ',id,' . $dosen['id'];
        $ignoreUser  = $dosen === null ? '' : ',id,' . $dosen['user_id'];

        return [
            'nip' => [
                'label' => 'NIP',
                'rules' => "required|numeric|min_length[5]|max_length[20]|is_unique[dosen.nip{$ignoreDosen}]|is_unique[users.username{$ignoreUser}]",
            ],
            'nama'  => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'email' => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[100]'],
            'no_hp' => ['label' => 'No. HP', 'rules' => 'permit_empty|numeric|min_length[8]|max_length[20]'],
        ];
    }

    private function findOrFail(int $id): array
    {
        return $this->dosen->find($id) ?? throw PageNotFoundException::forPageNotFound('Dosen tidak ditemukan.');
    }
}
