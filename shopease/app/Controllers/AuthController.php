<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Registrasi customer, login semua role, dan logout.
 */
class AuthController extends BaseController
{
    public function register(): RedirectResponse|string
    {
        if (session('logged_in')) {
            return redirect()->to(home_for_role((string) session('role')));
        }

        return view('auth/register', ['title' => 'Daftar Akun']);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'name'             => ['label' => 'Nama lengkap', 'rules' => 'required|min_length[3]|max_length[100]'],
            'email'            => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[120]|is_unique[users.email]'],
            'phone'            => ['label' => 'No. HP', 'rules' => 'required|numeric|min_length[9]|max_length[15]'],
            'password'         => ['label' => 'Password', 'rules' => 'required|min_length[8]|max_length[72]'],
            'password_confirm' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]'],
        ];

        $data = $this->request->getPost(array_keys($rules));
        $data['email'] = strtolower(trim((string) $data['email']));

        if (! $this->validateData($data, $rules)) {
            return redirect()->back()->withInput();
        }

        $users = new UserModel();
        $id    = $users->insert([
            'name'      => trim((string) $data['name']),
            'email'     => $data['email'],
            'phone'     => trim((string) $data['phone']),
            // Password tidak pernah disimpan dalam bentuk asli.
            'password'  => password_hash((string) $data['password'], PASSWORD_DEFAULT),
            'role'      => 'customer',
            'is_active' => 1,
        ]);

        $this->startSession($users->find($id));

        return redirect()->to($this->redirectAfterLogin('customer'))
            ->with('success', 'Akun berhasil dibuat. Selamat berbelanja di ShopEase!');
    }

    public function login(): RedirectResponse|string
    {
        if (session('logged_in')) {
            return redirect()->to(home_for_role((string) session('role')));
        }

        return view('auth/login', ['title' => 'Masuk']);
    }

    public function attempt(): RedirectResponse
    {
        $rules = [
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email'],
            'password' => ['label' => 'Password', 'rules' => 'required'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $user = (new UserModel())->findByEmail((string) $this->request->getPost('email'));

        // Pesan dibuat sama agar tidak membocorkan email mana yang terdaftar.
        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }
        if (! (int) $user['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Akun kamu dinonaktifkan. Hubungi admin ShopEase.');
        }

        $this->startSession($user);

        return redirect()->to($this->redirectAfterLogin($user['role']))
            ->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function logout(): RedirectResponse
    {
        session()->remove(['logged_in', 'user_id', 'name', 'email', 'role', 'redirect_after_login']);
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', 'Kamu sudah keluar.');
    }

    private function startSession(array $user): void
    {
        // Ganti ID session setelah login untuk mencegah session fixation.
        session()->regenerate(true);
        session()->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ]);
    }

    /** Admin/operator ke panel; customer kembali ke halaman yang tadi dituju (mis. checkout). */
    private function redirectAfterLogin(string $role): string
    {
        $target = session('redirect_after_login');
        session()->remove('redirect_after_login');

        if ($role !== 'customer') {
            return home_for_role($role);
        }

        return is_string($target) && str_starts_with($target, base_url()) && ! str_contains($target, '/admin')
            ? $target
            : '/';
    }
}
