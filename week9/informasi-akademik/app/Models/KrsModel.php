<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table         = 'krs';
    protected $returnType    = 'array';
    protected $allowedFields = ['mahasiswa_id', 'kelas_id', 'nilai_angka', 'nilai_huruf'];
    protected $useTimestamps = true;

    /** Sertakan data kelas, mata kuliah, dan dosen pengajar. */
    public function withKelas(): static
    {
        return $this->select(
            'krs.*, kelas.nama_kelas, kelas.tahun_ajaran, kelas.semester, kelas.hari, kelas.jam_mulai, '
            . 'kelas.jam_selesai, kelas.ruang, kelas.mata_kuliah_id, mata_kuliah.kode, '
            . 'mata_kuliah.nama AS mk_nama, mata_kuliah.sks, dosen.nama AS dosen_nama'
        )
            ->join('kelas', 'kelas.id = krs.kelas_id')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->join('dosen', 'dosen.id = kelas.dosen_id');
    }

    /** KRS seorang mahasiswa pada satu periode, urut jadwal. */
    public function milikMahasiswa(int $mahasiswaId, string $tahunAjaran, string $semester): array
    {
        return $this->withKelas()
            ->where('krs.mahasiswa_id', $mahasiswaId)
            ->where('kelas.tahun_ajaran', $tahunAjaran)
            ->where('kelas.semester', $semester)
            ->orderBy('kelas.hari')
            ->orderBy('kelas.jam_mulai')
            ->findAll();
    }

    /** Daftar peserta satu kelas beserta nilainya. */
    public function peserta(int $kelasId): array
    {
        return $this->select('krs.*, mahasiswa.nrp, mahasiswa.nama, mahasiswa.prodi')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->where('krs.kelas_id', $kelasId)
            ->orderBy('mahasiswa.nrp')
            ->findAll();
    }
}
