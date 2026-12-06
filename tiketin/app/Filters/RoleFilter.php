<?php

namespace App\Filters;

use App\Exceptions\ForbiddenException;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Role-Based Access Control. Alias: "role".
 *
 * Contoh: 'filter' => 'role:admin'  atau  'filter' => 'role:admin,organizer'
 *
 * Filter ini hanya memeriksa role. Kepemilikan data (organizer/officer hanya
 * untuk acara miliknya, PRD bagian 3) harus diperiksa di controller/service.
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            if (strtolower($request->getMethod()) === 'get') {
                session()->set('intended', (string) current_url(true));
            }

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (empty($arguments) || ! in_array(session()->get('role'), $arguments, true)) {
            throw ForbiddenException::forPageForbidden('Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
