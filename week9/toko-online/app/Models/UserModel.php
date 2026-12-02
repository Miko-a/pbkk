<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'email', 'password', 'role', 'phone', 'address'];
    protected $useTimestamps = true;
}
