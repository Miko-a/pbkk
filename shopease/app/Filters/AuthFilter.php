<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Wajib login dan (opsional) role tertentu, diperiksa di sisi server.
 * Contoh: ['filter' => 'auth:customer'] atau ['filter' => 'auth:admin,operator'].
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session('logged_in')) {
            if (strtolower($request->getMethod()) === 'get') {
                $query = $request->getUri()->getQuery();
                session()->set('redirect_after_login', current_url() . ($query !== '' ? '?' . $query : ''));
            } else {
                // Mis. tombol "Tambah ke Keranjang" ditekan sebelum login: kembali ke halaman produk.
                session()->set('redirect_after_login', previous_url());
            }

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $roles = (array) $arguments;

        if ($roles !== [] && ! in_array(session('role'), $roles, true)) {
            return redirect()->to(home_for_role((string) session('role')))
                ->with('error', 'Akun kamu tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
