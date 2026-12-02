<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * PBKK 2-7: membatasi akses berdasarkan role.
 * Contoh pemakaian di route: ['filter' => 'role:admin'].
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $allowed = (array) $arguments;

        if ($allowed !== [] && ! in_array(session('user_role'), $allowed, true)) {
            return redirect()->to('/admin/products')
                ->with('error', 'Akses ditolak: aksi ini hanya untuk role ' . implode(', ', $allowed) . '.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
