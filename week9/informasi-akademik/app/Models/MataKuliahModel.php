<?php

namespace App\Models;

use CodeIgniter\Model;

class MataKuliahModel extends Model
{
    protected $table         = 'mata_kuliah';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode', 'nama', 'sks', 'semester', 'deskripsi'];
    protected $useTimestamps = true;

    /** Daftar mata kuliah untuk dropdown: [id => "KODE - Nama (x SKS)"]. */
    public function options(): array
    {
        $options = [];
        foreach ($this->orderBy('kode')->findAll() as $mk) {
            $options[$mk['id']] = $mk['kode'] . ' - ' . $mk['nama'] . ' (' . $mk['sks'] . ' SKS)';
        }

        return $options;
    }
}
