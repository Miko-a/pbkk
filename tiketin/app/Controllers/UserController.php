<?php

namespace App\Controllers;

use App\Models\UserModel;

/** Manajemen pengguna oleh admin (FR-004, FR-005, FR-007): CRUD, role, aktif/nonaktif. */
class UserController extends BaseController
{
    public function index(): string
    {
        $users = new UserModel();
        $users->select('users.*, r.role_name')->join('roles r', 'r.id = users.role_id');

        if ($q = trim((string) $this->request->getGet('q'))) {
            $users->groupStart()->like('users.name', $q)->orLike('users.email', $q)->groupEnd();
        }
        if ($role = $this->request->getGet('role')) {
            $users->where('r.role_name', $role);
        }
        if (in_array($this->request->getGet('status'), ['active', 'inactive'], true)) {
            $users->where('users.status', $this->request->getGet('status'));
        }

        return view('admin/users/index', [
            'title' => 'Data Pengguna',
            'users' => $users->orderBy('users.id', 'DESC')->paginate($this->perPage(), 'users'),
            'pager' => $users->pager,
            'roles' => db_connect()->table('roles')->get()->getResultArray(),
        ]);
    }

    public function new(): string
    {
        return view('admin/users/form', ['title' => 'Tambah Pengguna', 'user' => null, 'roles' => $this->roles()]);
    }

    public function create()
    {
        $rules = $this->rules() + [
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]|is_unique[users.email]'],
            'password' => ['label' => 'Password', 'rules' => 'required|min_length[8]|regex_match[/^(?=.*[A-Za-z])(?=.*\d).+$/]', 'errors' => ['regex_match' => 'Password harus mengandung huruf dan angka.']],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $id = (new UserModel())->insert($this->payload() + [
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);
        log_activity('user_create', 'Menambah pengguna #' . $id);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function show($id = null)
    {
        return redirect()->to('/admin/users/' . (int) $id . '/edit');
    }

    public function edit($id = null): string
    {
        $user = $this->find((int) $id);

        return view('admin/users/form', ['title' => 'Ubah Pengguna', 'user' => $user, 'roles' => $this->roles()]);
    }

    public function update($id = null)
    {
        $user  = $this->find((int) $id);
        $rules = $this->rules() + [
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]|is_unique[users.email,id,' . $user['id'] . ']'],
            'password' => ['label' => 'Password', 'rules' => 'permit_empty|min_length[8]|regex_match[/^(?=.*[A-Za-z])(?=.*\d).+$/]', 'errors' => ['regex_match' => 'Password harus mengandung huruf dan angka.']],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $data = $this->payload() + ['email' => strtolower(trim((string) $this->request->getPost('email')))];
        if ((int) $user['id'] === $this->userId() && ($data['status'] !== 'active' || (int) $data['role_id'] !== (int) $user['role_id'])) {
            return $this->backWithErrors('Anda tidak dapat menonaktifkan atau mengubah role akun Anda sendiri.');
        }
        if ($pw = (string) $this->request->getPost('password')) {
            $data['password'] = password_hash($pw, PASSWORD_DEFAULT);
        }

        (new UserModel())->update($user['id'], $data);
        log_activity('user_update', 'Mengubah pengguna #' . $user['id']);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /** Aktifkan / nonaktifkan akun. */
    public function toggle($id = null)
    {
        $user = $this->find((int) $id);
        if ((int) $user['id'] === $this->userId()) {
            return $this->backWithErrors('Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $new = $user['status'] === 'active' ? 'inactive' : 'active';
        (new UserModel())->update($user['id'], ['status' => $new]);
        log_activity('user_toggle', 'Akun #' . $user['id'] . ' menjadi ' . $new);

        return redirect()->back()->with('success', 'Akun ' . ($new === 'active' ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    public function delete($id = null)
    {
        $user = $this->find((int) $id);
        if ((int) $user['id'] === $this->userId()) {
            return $this->backWithErrors('Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $db   = db_connect();
        $used = $db->table('bookings')->where('user_id', $user['id'])->countAllResults()
            + $db->table('events')->where('organizer_id', $user['id'])->where('deleted_at', null)->countAllResults()
            + $db->table('check_ins')->where('officer_id', $user['id'])->countAllResults();
        if ($used > 0) {
            return $this->backWithErrors('Pengguna ini memiliki riwayat transaksi/acara. Nonaktifkan saja akunnya.');
        }

        (new UserModel())->delete($user['id']); // soft delete
        log_activity('user_delete', 'Menghapus pengguna #' . $user['id']);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }

    // ---------------------------------------------------------------- privat

    private function find(int $id): array
    {
        $user = (new UserModel())->find($id);
        if (! $user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        return $user;
    }

    private function roles(): array
    {
        return db_connect()->table('roles')->orderBy('id')->get()->getResultArray();
    }

    private function rules(): array
    {
        return [
            'name'    => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
            'phone'   => ['label' => 'No. HP', 'rules' => 'permit_empty|regex_match[/^[0-9+\-\s]{8,20}$/]'],
            'role_id' => ['label' => 'Role', 'rules' => 'required|is_not_unique[roles.id]'],
            'status'  => ['label' => 'Status', 'rules' => 'required|in_list[active,inactive]'],
        ];
    }

    private function payload(): array
    {
        return [
            'name'    => trim((string) $this->request->getPost('name')),
            'phone'   => trim((string) $this->request->getPost('phone')) ?: null,
            'role_id' => (int) $this->request->getPost('role_id'),
            'status'  => (string) $this->request->getPost('status'),
        ];
    }
}
