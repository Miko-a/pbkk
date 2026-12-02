<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'nrp', 'nama', 'email', 'angkatan', 'prodi', 'dosen_wali_id'];
    protected $useTimestamps = true;

    /** Sertakan nama dosen wali. */
    public function withWali(): static
    {
        return $this->select('mahasiswa.*, dosen.nama AS wali_nama')
            ->join('dosen', 'dosen.id = mahasiswa.dosen_wali_id', 'left');
    }
}
