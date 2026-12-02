<?php

namespace App\Controllers;

use App\Libraries\Nilai;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;

/**
 * Satu URL /dashboard, isinya berbeda untuk tiap role.
 */
class Dashboard extends BaseController
{
    public function index(): string
    {
        $akademik = config('Akademik');

        return match (session('role')) {
            'admin'     => $this->admin($akademik),
            'dosen'     => $this->dosen($akademik),
            'mahasiswa' => $this->mahasiswa($akademik),
        };
    }

    private function admin(object $akademik): string
    {
        $kelasAktif = (new KelasModel())->periode($akademik->tahunAjaran, $akademik->semester);

        return view('dashboard/admin', [
            'title'          => 'Dashboard',
            'jumlahMhs'      => (new MahasiswaModel())->countAllResults(),
            'jumlahDosen'    => (new DosenModel())->countAllResults(),
            'jumlahMk'       => (new MataKuliahModel())->countAllResults(),
            'jumlahKelas'    => $kelasAktif->countAllResults(),
            'jumlahKrsAktif' => (new KrsModel())
                ->join('kelas', 'kelas.id = krs.kelas_id')
                ->where('kelas.tahun_ajaran', $akademik->tahunAjaran)
                ->where('kelas.semester', $akademik->semester)
                ->countAllResults(),
            'kelas' => (new KelasModel())->withDetail()
                ->periode($akademik->tahunAjaran, $akademik->semester)
                ->urutJadwal()
                ->findAll(),
        ]);
    }

    private function dosen(object $akademik): string
    {
        $dosenId = (int) session('profile_id');

        return view('dashboard/dosen', [
            'title' => 'Dashboard',
            'kelas' => (new KelasModel())->withDetail()
                ->periode($akademik->tahunAjaran, $akademik->semester)
                ->where('kelas.dosen_id', $dosenId)
                ->urutJadwal()
                ->findAll(),
            'mahasiswaWali' => (new MahasiswaModel())->where('dosen_wali_id', $dosenId)->orderBy('nrp')->findAll(),
        ]);
    }

    private function mahasiswa(object $akademik): string
    {
        $mhsId = (int) session('profile_id');
        $krs   = new KrsModel();
        $semua = $krs->withKelas()->where('krs.mahasiswa_id', $mhsId)->findAll();

        return view('dashboard/mahasiswa', [
            'title'     => 'Dashboard',
            'mahasiswa' => (new MahasiswaModel())->withWali()->find($mhsId),
            'ipk'       => Nilai::ip($semua),
            'jadwal'    => $krs->milikMahasiswa($mhsId, $akademik->tahunAjaran, $akademik->semester),
        ]);
    }
}
