<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * CRUD mahasiswa. Setiap mahasiswa otomatis punya akun login:
 * username = NRP, password awal = NRP.
 */
class Mahasiswa extends BaseController
{
    private const FIELDS = ['nrp', 'nama', 'email', 'angkatan', 'prodi', 'dosen_wali_id'];

    private MahasiswaModel $mahasiswa;
    private UserModel $users;

    public function __construct()
    {
        $this->mahasiswa = new MahasiswaModel();
        $this->users     = new UserModel();
    }

    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));

        $query = $this->mahasiswa->withWali();
        if ($q !== '') {
            $query->groupStart()->like('mahasiswa.nrp', $q)->orLike('mahasiswa.nama', $q)->groupEnd();
        }

        return view('admin/mahasiswa/index', [
            'title'     => 'Data Mahasiswa',
            'q'         => $q,
            'mahasiswa' => $query->orderBy('mahasiswa.nrp')->findAll(),
        ]);
    }

    public function new(): string
    {
        return $this->form(null);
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
            'username' => $data['nrp'],
            'email'    => $data['email'],
            'password' => password_hash($data['nrp'], PASSWORD_DEFAULT),
            'role'     => 'mahasiswa',
        ]);
        $this->mahasiswa->insert($data + ['user_id' => $userId]);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data mahasiswa.');
        }

        return redirect()->to('/admin/mahasiswa')->with(
            'success',
            "Mahasiswa {$data['nama']} ditambahkan. Akun login: username dan password awal = {$data['nrp']}."
        );
    }

    public function edit(int $id): string
    {
        return $this->form($this->findOrFail($id));
    }

    public function update(int $id): RedirectResponse
    {
        $mhs  = $this->findOrFail($id);
        $data = $this->input();

        if (! $this->validateData($data, $this->rules($mhs))) {
            return redirect()->back()->withInput();
        }

        $akun = ['name' => $data['nama'], 'username' => $data['nrp'], 'email' => $data['email']];
        if ($this->request->getPost('reset_password')) {
            $akun['password'] = password_hash($data['nrp'], PASSWORD_DEFAULT);
        }

        $db = db_connect();
        $db->transStart();
        $this->mahasiswa->update($id, $data);
        $this->users->update($mhs['user_id'], $akun);
        $db->transComplete();

        $pesan = "Data mahasiswa {$data['nama']} diperbarui.";
        if (isset($akun['password'])) {
            $pesan .= ' Password direset menjadi NRP.';
        }

        return redirect()->to('/admin/mahasiswa')->with('success', $pesan);
    }

    public function delete(int $id): RedirectResponse
    {
        $mhs = $this->findOrFail($id);

        // Menghapus akun user ikut menghapus data mahasiswa dan KRS-nya (ON DELETE CASCADE).
        $this->users->delete($mhs['user_id']);

        return redirect()->to('/admin/mahasiswa')->with('success', "Mahasiswa {$mhs['nama']} dihapus.");
    }

    private function form(?array $mhs): string
    {
        return view('admin/mahasiswa/form', [
            'title'        => $mhs === null ? 'Tambah Mahasiswa' : 'Edit Mahasiswa',
            'mhs'          => $mhs,
            'dosenOptions' => (new DosenModel())->options(),
        ]);
    }

    private function input(): array
    {
        $data = array_map(static fn ($v) => trim((string) $v), $this->request->getPost(self::FIELDS));

        // Kolom opsional disimpan sebagai NULL bila kosong.
        $data['email']         = $data['email'] === '' ? null : $data['email'];
        $data['dosen_wali_id'] = $data['dosen_wali_id'] === '' ? null : $data['dosen_wali_id'];

        return $data;
    }

    private function rules(?array $mhs): array
    {
        $ignoreMhs  = $mhs === null ? '' : ',id,' . $mhs['id'];
        $ignoreUser = $mhs === null ? '' : ',id,' . $mhs['user_id'];

        return [
            'nrp' => [
                'label' => 'NRP',
                'rules' => "required|numeric|min_length[5]|max_length[15]|is_unique[mahasiswa.nrp{$ignoreMhs}]|is_unique[users.username{$ignoreUser}]",
            ],
            'nama'          => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'email'         => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[100]'],
            'angkatan'      => ['label' => 'Angkatan', 'rules' => 'required|integer|greater_than_equal_to[2000]|less_than_equal_to[2100]'],
            'prodi'         => ['label' => 'Program studi', 'rules' => 'required|max_length[100]'],
            'dosen_wali_id' => ['label' => 'Dosen wali', 'rules' => 'permit_empty|is_not_unique[dosen.id]'],
        ];
    }

    private function findOrFail(int $id): array
    {
        return $this->mahasiswa->find($id) ?? throw PageNotFoundException::forPageNotFound('Mahasiswa tidak ditemukan.');
    }
}
