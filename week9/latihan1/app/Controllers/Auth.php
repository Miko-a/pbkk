<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\I18n\Time;

/**
 * PBKK 2-7: login, logout, dan penyimpanan data user di session.
 */
class Auth extends BaseController
{
    public function login(): RedirectResponse|string
    {
        if (session('logged_in')) {
            return redirect()->to('/admin');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function attempt(): RedirectResponse
    {
        $rules = [
            'login'    => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Username/email dan password wajib diisi.');
        }

        $users = new UserModel();
        $user  = $users->findByLogin((string) $this->request->getPost('login'));

        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username/email atau password salah.');
        }

        // Ganti session ID setelah login untuk mencegah session fixation.
        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
            'user_role' => $user['role'],
        ]);

        $users->update($user['id'], ['last_login' => Time::now()->toDateTimeString()]);

        return redirect()->to('/admin')->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function logout(): RedirectResponse
    {
        session()->remove(['logged_in', 'user_id', 'user_name', 'user_role']);
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', 'Kamu sudah logout.');
    }
}
