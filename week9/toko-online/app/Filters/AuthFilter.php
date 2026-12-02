<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Wajib login, bisa dibatasi role: ['filter' => 'auth:admin'] atau 'auth:customer'.
 * Halaman yang dituju disimpan, supaya setelah login pengguna kembali ke sana.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session('logged_in')) {
            if (strtolower($request->getMethod()) === 'get') {
                $query = $request->getUri()->getQuery();
                session()->set('redirect_after_login', current_url() . ($query !== '' ? '?' . $query : ''));
            }

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $roles = (array) $arguments;

        if ($roles !== [] && ! in_array(session('role'), $roles, true)) {
            $tujuan = session('role') === 'admin' ? '/admin' : '/';

            return redirect()->to($tujuan)->with('error', 'Halaman tersebut tidak bisa dibuka dengan akun ini.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
