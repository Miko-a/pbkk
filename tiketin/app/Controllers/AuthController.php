<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Autentikasi (FR-001 s/d FR-007): registrasi, login, logout, lupa & reset password.
 * Sesi diisi: isLoggedIn, user_id, role, name, email.
 */
class AuthController extends BaseController
{
    private const PASSWORD_RULE = 'required|min_length[8]|regex_match[/^(?=.*[A-Za-z])(?=.*\d).+$/]';
    private const PASSWORD_MSG  = ['regex_match' => 'Password harus mengandung huruf dan angka.'];

    // -------------------------------------------------------------- login

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(dashboard_url());
        }

        // ?next=/events/slug : kembali ke halaman itu setelah login (hanya path internal)
        $next = (string) $this->request->getGet('next');
        if ($next !== '' && preg_match('#^/(?!/)[A-Za-z0-9/_\-.?=&%]*$#', $next)) {
            session()->set('intended', site_url(ltrim($next, '/')));
        }

        return view('auth/login', ['title' => 'Masuk']);
    }

    public function processLogin()
    {
        $throttle = service('throttler');
        if ($throttle->check('login_' . md5($this->request->getIPAddress()), 10, MINUTE) === false) {
            return $this->backWithErrors('Terlalu banyak percobaan login. Coba lagi dalam satu menit.');
        }

        $rules = [
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email'],
            'password' => ['label' => 'Password', 'rules' => 'required'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $users = new UserModel();
        $user  = $users->where('email', strtolower(trim((string) $this->request->getPost('email'))))->first();

        // Selalu jalankan password_verify agar waktu respons tidak membocorkan keberadaan akun.
        $hash = $user['password'] ?? '$2y$12$abcdefghijklmnopqrstuuABCDEFGHIJKLMNOPQRSTUVWXYZ01234';
        $ok   = password_verify((string) $this->request->getPost('password'), $hash);

        if (! $user || ! $ok) {
            log_activity('login_failed', 'Login gagal untuk ' . esc((string) $this->request->getPost('email')), $user['id'] ?? null);

            return $this->backWithErrors('Email atau password salah.');
        }
        if ($user['status'] !== 'active') {
            return $this->backWithErrors('Akun Anda dinonaktifkan. Hubungi administrator.');
        }

        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $users->update($user['id'], ['password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT)]);
        }

        $role = db_connect()->table('roles')->select('role_name')->where('id', $user['role_id'])->get()->getRowArray()['role_name'] ?? 'customer';

        session()->regenerate(true); // cegah session fixation
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'role'       => $role,
            'name'       => $user['name'],
            'email'      => $user['email'],
        ]);
        log_activity('login', 'Login berhasil sebagai ' . $role, (int) $user['id']);

        // Kembali ke halaman yang dituju (hanya URL internal)
        $intended = session()->get('intended');
        session()->remove('intended');
        if (is_string($intended) && str_starts_with($intended, base_url())) {
            return redirect()->to($intended);
        }

        return redirect()->to(dashboard_url($role))->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function logout()
    {
        log_activity('logout');
        session()->destroy();

        return redirect()->to('/')->with('success', 'Anda telah keluar.');
    }

    // -------------------------------------------------------------- registrasi

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(dashboard_url());
        }

        return view('auth/register', ['title' => 'Daftar Akun']);
    }

    public function processRegister()
    {
        $rules = [
            'name'             => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
            'email'            => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]|is_unique[users.email]'],
            'phone'            => ['label' => 'No. HP', 'rules' => 'permit_empty|regex_match[/^[0-9+\-\s]{8,20}$/]'],
            'password'         => ['label' => 'Password', 'rules' => self::PASSWORD_RULE, 'errors' => self::PASSWORD_MSG],
            'password_confirm' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $roleId = db_connect()->table('roles')->select('id')->where('role_name', 'customer')->get()->getRowArray()['id'] ?? null;
        if (! $roleId) {
            return $this->backWithErrors('Role customer belum tersedia. Jalankan seeder terlebih dahulu.');
        }

        $id = (new UserModel())->insert([
            'role_id'  => $roleId,
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')) ?: null,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'   => 'active',
        ]);
        log_activity('register', 'Registrasi akun baru', (int) $id);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan masuk.');
    }

    // -------------------------------------------------------------- lupa / reset password

    public function forgotPassword()
    {
        return view('auth/forgot', ['title' => 'Lupa Password']);
    }

    public function processForgot()
    {
        if (service('throttler')->check('forgot_' . md5($this->request->getIPAddress()), 5, MINUTE) === false) {
            return $this->backWithErrors('Terlalu banyak permintaan. Coba lagi nanti.');
        }
        if (! $this->validate(['email' => ['label' => 'Email', 'rules' => 'required|valid_email']])) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $user = (new UserModel())->where('email', strtolower(trim((string) $this->request->getPost('email'))))->where('status', 'active')->first();
        $flash = ['success' => 'Jika email terdaftar, tautan reset password telah dikirim.'];

        if ($user) {
            $link = site_url('reset-password/' . $this->makeToken($user));
            $sent = false;
            if ($this->cfg->emailEnabled) {
                $mail = service('email');
                $mail->setTo($user['email'])->setSubject('Reset password TIKETIN')
                    ->setMessage("Halo {$user['name']},\n\nKlik tautan berikut untuk mengatur ulang password (berlaku 1 jam):\n{$link}\n\nAbaikan email ini jika Anda tidak memintanya.");
                $sent = $mail->send(false);
            }
            log_activity('forgot_password', 'Permintaan reset password', (int) $user['id']);
            // Hanya di lingkungan development: tampilkan tautan agar bisa diuji tanpa SMTP.
            if (! $sent && ENVIRONMENT === 'development') {
                $flash['info'] = 'Mode development (email belum dikonfigurasi). Tautan reset: ' . $link;
            }
        }

        $redirect = redirect()->back()->with('success', $flash['success']);
        if (isset($flash['info'])) {
            $redirect->with('info', $flash['info']);
        }

        return $redirect;
    }

    public function resetPassword(string $token)
    {
        $user = $this->userFromToken($token);
        if (! $user) {
            return redirect()->to('/forgot-password')->with('errors', ['Tautan reset tidak valid atau sudah kedaluwarsa.']);
        }

        return view('auth/reset', ['title' => 'Reset Password', 'token' => $token]);
    }

    public function processReset()
    {
        $token = (string) $this->request->getPost('token');
        $user  = $this->userFromToken($token);
        if (! $user) {
            return redirect()->to('/forgot-password')->with('errors', ['Tautan reset tidak valid atau sudah kedaluwarsa.']);
        }

        $rules = [
            'password'         => ['label' => 'Password', 'rules' => self::PASSWORD_RULE, 'errors' => self::PASSWORD_MSG],
            'password_confirm' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        (new UserModel())->update($user['id'], ['password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT)]);
        log_activity('reset_password', 'Password diatur ulang', (int) $user['id']);

        return redirect()->to('/login')->with('success', 'Password berhasil diubah. Silakan masuk.');
    }

    /** Token stateless: id.exp.HMAC(id|exp|potongan hash password). Otomatis tidak berlaku setelah password diganti. */
    private function makeToken(array $user): string
    {
        $exp = time() + 3600;
        $sig = hash_hmac('sha256', $user['id'] . '|' . $exp . '|' . substr($user['password'], -20), $this->cfg->gatewaySecret);

        return rtrim(strtr(base64_encode($user['id'] . '.' . $exp . '.' . $sig), '+/', '-_'), '=');
    }

    private function userFromToken(string $token): ?array
    {
        $raw   = base64_decode(strtr($token, '-_', '+/'), true);
        $parts = $raw ? explode('.', $raw) : [];
        if (count($parts) !== 3 || (int) $parts[1] < time()) {
            return null;
        }
        $user = (new UserModel())->where('status', 'active')->find((int) $parts[0]);
        if (! $user) {
            return null;
        }
        $expect = hash_hmac('sha256', $user['id'] . '|' . $parts[1] . '|' . substr($user['password'], -20), $this->cfg->gatewaySecret);

        return hash_equals($expect, $parts[2]) ? $user : null;
    }
}
