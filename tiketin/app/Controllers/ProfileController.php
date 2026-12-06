<?php

namespace App\Controllers;

use App\Models\UserModel;

/** Profil akun: data akun, ubah password, riwayat aktivitas (PRD 9.2). */
class ProfileController extends BaseController
{
    public function index(): string
    {
        $db = db_connect();

        return view('profile/index', [
            'title'      => 'Profil Saya',
            'user'       => (new UserModel())->find($this->userId()),
            'activities' => $db->table('activity_logs')->where('user_id', $this->userId())->orderBy('id', 'DESC')->limit(15)->get()->getResultArray(),
        ]);
    }

    public function update()
    {
        $rules = [
            'name'  => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
            'phone' => ['label' => 'No. HP', 'rules' => 'permit_empty|regex_match[/^[0-9+\-\s]{8,20}$/]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        (new UserModel())->update($this->userId(), ['name' => $name, 'phone' => trim((string) $this->request->getPost('phone')) ?: null]);
        session()->set('name', $name);
        log_activity('profile_update', 'Memperbarui data profil');

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function password()
    {
        $rules = [
            'current_password' => ['label' => 'Password saat ini', 'rules' => 'required'],
            'password'         => ['label' => 'Password baru', 'rules' => 'required|min_length[8]|regex_match[/^(?=.*[A-Za-z])(?=.*\d).+$/]', 'errors' => ['regex_match' => 'Password harus mengandung huruf dan angka.']],
            'password_confirm' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $users = new UserModel();
        $user  = $users->find($this->userId());
        if (! password_verify((string) $this->request->getPost('current_password'), $user['password'])) {
            return $this->backWithErrors('Password saat ini salah.');
        }

        $users->update($this->userId(), ['password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT)]);
        log_activity('password_change', 'Mengubah password');

        return redirect()->to('/profile')->with('success', 'Password berhasil diubah.');
    }
}
