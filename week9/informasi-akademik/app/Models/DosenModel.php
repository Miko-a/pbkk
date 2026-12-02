<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table         = 'dosen';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'nip', 'nama', 'email', 'no_hp'];
    protected $useTimestamps = true;

    /** Daftar dosen untuk pilihan dropdown: [id => "nama (NIP)"]. */
    public function options(): array
    {
        $options = [];
        foreach ($this->orderBy('nama')->findAll() as $dosen) {
            $options[$dosen['id']] = $dosen['nama'] . ' (' . $dosen['nip'] . ')';
        }

        return $options;
    }
}
