<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Memastikan pengguna sudah login. Alias: "auth".
 *
 * Kunci sesi yang diisi saat login (AuthController):
 *   isLoggedIn (bool), user_id (int), role (string: admin|organizer|officer|customer)
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            if (strtolower($request->getMethod()) === 'get') {
                session()->set('intended', (string) current_url(true));
            }

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
