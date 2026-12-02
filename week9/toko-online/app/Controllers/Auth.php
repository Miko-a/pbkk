<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Registrasi pelanggan, login (pelanggan & admin), dan logout.
 */
class Auth extends BaseController
{
    public function register(): RedirectResponse|string
    {
        if (session('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/register', ['title' => 'Daftar']);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'name'             => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'email'            => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]|is_unique[users.email]'],
            'phone'            => ['label' => 'No. HP', 'rules' => 'permit_empty|numeric|min_length[8]|max_length[20]'],
            'password'         => ['label' => 'Password', 'rules' => 'required|min_length[6]'],
            'password_confirm' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $users = new UserModel();
        $id    = $users->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')) ?: null,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer',
        ]);

        $this->startSession($users->find($id));

        return redirect()->to($this->tujuanSetelahLogin('customer'))->with('success', 'Akun berhasil dibuat. Selamat berbelanja!');
    }

    public function login(): RedirectResponse|string
    {
        if (session('logged_in')) {
            return redirect()->to(session('role') === 'admin' ? '/admin' : '/');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function attempt(): RedirectResponse
    {
        if (! $this->validate(['email' => 'required', 'password' => 'required'])) {
            return redirect()->back()->withInput()->with('error', 'Email dan password wajib diisi.');
        }

        $user = (new UserModel())->where('email', strtolower(trim((string) $this->request->getPost('email'))))->first();

        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $this->startSession($user);

        return redirect()->to($this->tujuanSetelahLogin($user['role']))->with('success', 'Halo, ' . $user['name'] . '!');
    }

    public function logout(): RedirectResponse
    {
        session()->remove(['logged_in', 'user_id', 'name', 'email', 'role', 'cart', 'redirect_after_login']);
        session()->regenerate(true);

        return redirect()->to('/')->with('success', 'Kamu sudah logout.');
    }

    private function startSession(array $user): void
    {
        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ]);
    }

    /** Admin ke dashboard; pelanggan kembali ke halaman yang tadi dituju (mis. checkout). */
    private function tujuanSetelahLogin(string $role): string
    {
        $tujuan = session('redirect_after_login');
        session()->remove('redirect_after_login');

        if ($role === 'admin') {
            return '/admin';
        }

        return is_string($tujuan) && str_starts_with($tujuan, base_url()) ? $tujuan : '/';
    }
}
