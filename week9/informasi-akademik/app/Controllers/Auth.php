<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function login(): RedirectResponse|string
    {
        if (session('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function attempt(): RedirectResponse
    {
        if (! $this->validate(['username' => 'required', 'password' => 'required'])) {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $user = (new UserModel())->where('username', trim((string) $this->request->getPost('username')))->first();

        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        // ID data dosen / mahasiswa yang terhubung dengan akun ini.
        $profile = match ($user['role']) {
            'dosen'     => (new DosenModel())->where('user_id', $user['id'])->first(),
            'mahasiswa' => (new MahasiswaModel())->where('user_id', $user['id'])->first(),
            default     => null,
        };

        session()->regenerate();
        session()->set([
            'logged_in'  => true,
            'user_id'    => (int) $user['id'],
            'username'   => $user['username'],
            'name'       => $user['name'],
            'role'       => $user['role'],
            'profile_id' => $profile === null ? null : (int) $profile['id'],
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function logout(): RedirectResponse
    {
        session()->remove(['logged_in', 'user_id', 'username', 'name', 'role', 'profile_id']);
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', 'Kamu sudah logout.');
    }
}
