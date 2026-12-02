<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table         = 'kelas';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'mata_kuliah_id', 'dosen_id', 'nama_kelas', 'tahun_ajaran', 'semester',
        'hari', 'jam_mulai', 'jam_selesai', 'ruang', 'kuota',
    ];
    protected $useTimestamps = true;

    /** Sertakan data mata kuliah, dosen, dan jumlah peserta. */
    public function withDetail(): static
    {
        return $this->select(
            'kelas.*, mata_kuliah.kode, mata_kuliah.nama AS mk_nama, mata_kuliah.sks, mata_kuliah.semester AS mk_semester, '
            . 'dosen.nama AS dosen_nama, '
            . '(SELECT COUNT(*) FROM krs WHERE krs.kelas_id = kelas.id) AS terisi',
            false
        )
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->join('dosen', 'dosen.id = kelas.dosen_id');
    }

    public function periode(string $tahunAjaran, string $semester): static
    {
        return $this->where('kelas.tahun_ajaran', $tahunAjaran)->where('kelas.semester', $semester);
    }

    /** Urut per hari (urutan ENUM = Senin..Sabtu) lalu jam mulai. */
    public function urutJadwal(): static
    {
        return $this->orderBy('kelas.hari')->orderBy('kelas.jam_mulai');
    }
}
