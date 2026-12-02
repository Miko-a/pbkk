<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Profil extends BaseController
{
    public function index(): string
    {
        return view('profil/index', [
            'title' => 'Profil',
            'user'  => (new UserModel())->find(session('user_id')),
        ]);
    }

    public function password(): RedirectResponse
    {
        $rules = [
            'password_lama' => ['label' => 'Password lama', 'rules' => 'required'],
            'password_baru' => ['label' => 'Password baru', 'rules' => 'required|min_length[6]|differs[password_lama]'],
            'konfirmasi'    => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password_baru]'],
        ];

        if (! $this->validate($rules)) {
            // withInput() juga membawa pesan error validasi ke halaman berikutnya.
            return redirect()->back()->withInput();
        }

        $users = new UserModel();
        $user  = $users->find(session('user_id'));

        if (! password_verify((string) $this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }

        $users->update($user['id'], [
            'password' => password_hash((string) $this->request->getPost('password_baru'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/profil')->with('success', 'Password berhasil diganti.');
    }
}
