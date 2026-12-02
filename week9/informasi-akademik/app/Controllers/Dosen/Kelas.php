<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Libraries\Nilai;
use App\Models\KelasModel;
use App\Models\KrsModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Dosen melihat kelas yang diampu dan menginput nilai peserta.
 */
class Kelas extends BaseController
{
    public function index(): string
    {
        $kelas = (new KelasModel())->withDetail()
            ->where('kelas.dosen_id', (int) session('profile_id'))
            ->orderBy('kelas.tahun_ajaran', 'DESC')
            ->orderBy('kelas.semester', 'DESC')
            ->urutJadwal()
            ->findAll();

        // Kelompokkan per periode: "Ganjil 2026/2027" => [kelas...]
        $perPeriode = [];
        foreach ($kelas as $k) {
            $perPeriode[$k['semester'] . ' ' . $k['tahun_ajaran']][] = $k;
        }

        return view('dosen/kelas/index', ['title' => 'Kelas Saya', 'perPeriode' => $perPeriode]);
    }

    public function show(int $id): string
    {
        return view('dosen/kelas/show', [
            'title'   => 'Input Nilai',
            'kelas'   => $this->kelasMilikSaya($id),
            'peserta' => (new KrsModel())->peserta($id),
            'skala'   => Nilai::SKALA,
        ]);
    }

    public function simpanNilai(int $id): RedirectResponse
    {
        $this->kelasMilikSaya($id);

        $input   = (array) $this->request->getPost('nilai');
        $krs     = new KrsModel();
        $peserta = $krs->peserta($id);
        $update  = [];
        $salah   = [];

        foreach ($peserta as $p) {
            $nilai = trim((string) ($input[$p['id']] ?? ''));

            if ($nilai === '') {
                $update[] = ['id' => $p['id'], 'nilai_angka' => null, 'nilai_huruf' => null];
            } elseif (is_numeric($nilai) && $nilai >= 0 && $nilai <= 100) {
                $update[] = ['id' => $p['id'], 'nilai_angka' => $nilai, 'nilai_huruf' => Nilai::huruf((float) $nilai)];
            } else {
                $salah[] = $p['nrp'];
            }
        }

        if ($salah !== []) {
            return redirect()->back()->withInput()
                ->with('error', 'Nilai harus angka 0-100. Periksa NRP: ' . implode(', ', $salah) . '.');
        }

        if ($update !== []) {
            $krs->updateBatch($update, 'id');
        }

        return redirect()->to("/dosen/kelas/{$id}")->with('success', 'Nilai berhasil disimpan.');
    }

    /** Kelas hanya bisa dibuka oleh dosen pengampunya. */
    private function kelasMilikSaya(int $id): array
    {
        $kelas = (new KelasModel())->withDetail()
            ->where('kelas.dosen_id', (int) session('profile_id'))
            ->find($id);

        return $kelas ?? throw PageNotFoundException::forPageNotFound('Kelas tidak ditemukan.');
    }
}
