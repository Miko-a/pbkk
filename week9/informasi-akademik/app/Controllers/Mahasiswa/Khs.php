<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Libraries\Nilai;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;

/**
 * Kartu Hasil Studi: nilai per semester, IP semester, dan IPK.
 */
class Khs extends BaseController
{
    public function index(): string
    {
        $mhsId = (int) session('profile_id');

        $semua = (new KrsModel())->withKelas()
            ->where('krs.mahasiswa_id', $mhsId)
            ->orderBy('kelas.tahun_ajaran')
            ->orderBy('kelas.semester') // urutan ENUM: Ganjil lalu Genap
            ->orderBy('mata_kuliah.kode')
            ->findAll();

        $perPeriode = [];
        foreach ($semua as $row) {
            $perPeriode[$row['semester'] . ' ' . $row['tahun_ajaran']][] = $row;
        }

        return view('mahasiswa/khs/index', [
            'title'      => 'KHS & Transkrip',
            'mahasiswa'  => (new MahasiswaModel())->withWali()->find($mhsId),
            'perPeriode' => $perPeriode,
            'ipk'        => Nilai::ip($semua),
        ]);
    }
}
