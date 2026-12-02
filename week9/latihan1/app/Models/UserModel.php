<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PBKK 2-7: model untuk tabel users.
 */
class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'username', 'email', 'password', 'role', 'last_login'];
    protected $useTimestamps = true;

    /**
     * Cari user berdasarkan username atau email.
     */
    public function findByLogin(string $login): ?array
    {
        return $this->where('username', $login)
            ->orWhere('email', $login)
            ->first();
    }
}
