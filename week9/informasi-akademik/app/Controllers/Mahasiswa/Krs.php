<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KelasModel;
use App\Models\KrsModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Kartu Rencana Studi: mahasiswa memilih kelas pada periode aktif.
 */
class Krs extends BaseController
{
    private KrsModel $krs;
    private object $akademik;
    private int $mhsId;

    public function __construct()
    {
        $this->krs      = new KrsModel();
        $this->akademik = config('Akademik');
        $this->mhsId    = (int) session('profile_id');
    }

    public function index(): string
    {
        $diambil  = $this->diambil();
        $totalSks = array_sum(array_column($diambil, 'sks'));

        $query = (new KelasModel())->withDetail()
            ->periode($this->akademik->tahunAjaran, $this->akademik->semester);
        if ($diambil !== []) {
            $query->whereNotIn('kelas.id', array_column($diambil, 'kelas_id'));
        }

        $tersedia = [];
        foreach ($query->orderBy('mata_kuliah.semester')->orderBy('mata_kuliah.kode')->orderBy('kelas.nama_kelas')->findAll() as $kelas) {
            $kelas['alasan'] = $this->alasanTidakBisa($kelas, $diambil, $totalSks);
            $tersedia[]      = $kelas;
        }

        return view('mahasiswa/krs/index', [
            'title'    => 'KRS',
            'akademik' => $this->akademik,
            'diambil'  => $diambil,
            'totalSks' => $totalSks,
            'tersedia' => $tersedia,
        ]);
    }

    public function ambil(): RedirectResponse
    {
        if (! $this->akademik->krsDibuka) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Masa pengisian KRS sudah ditutup.');
        }

        $kelas = (new KelasModel())->withDetail()
            ->periode($this->akademik->tahunAjaran, $this->akademik->semester)
            ->find((int) $this->request->getPost('kelas_id'));

        if ($kelas === null) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Kelas tidak ditemukan pada periode ini.');
        }

        $diambil = $this->diambil();
        $alasan  = $this->alasanTidakBisa($kelas, $diambil, array_sum(array_column($diambil, 'sks')));

        if ($alasan !== null) {
            return redirect()->to('/mahasiswa/krs')->with('error', "Tidak bisa mengambil {$kelas['mk_nama']} {$kelas['nama_kelas']}: {$alasan}.");
        }

        $this->krs->insert(['mahasiswa_id' => $this->mhsId, 'kelas_id' => $kelas['id']]);

        return redirect()->to('/mahasiswa/krs')->with('success', "{$kelas['mk_nama']} kelas {$kelas['nama_kelas']} ditambahkan ke KRS.");
    }

    public function batal(int $krsId): RedirectResponse
    {
        if (! $this->akademik->krsDibuka) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Masa pengisian KRS sudah ditutup.');
        }

        $item = $this->krs->withKelas()
            ->where('krs.id', $krsId)
            ->where('krs.mahasiswa_id', $this->mhsId)
            ->where('kelas.tahun_ajaran', $this->akademik->tahunAjaran)
            ->where('kelas.semester', $this->akademik->semester)
            ->first();

        if ($item === null) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Data KRS tidak ditemukan.');
        }
        if ($item['nilai_huruf'] !== null) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Mata kuliah yang sudah dinilai tidak bisa dibatalkan.');
        }

        $this->krs->delete($krsId);

        return redirect()->to('/mahasiswa/krs')->with('success', "{$item['mk_nama']} dihapus dari KRS.");
    }

    private function diambil(): array
    {
        return $this->krs->milikMahasiswa($this->mhsId, $this->akademik->tahunAjaran, $this->akademik->semester);
    }

    /**
     * Mengembalikan alasan kelas tidak bisa diambil, atau null bila boleh.
     */
    private function alasanTidakBisa(array $kelas, array $diambil, int $totalSks): ?string
    {
        foreach ($diambil as $d) {
            if ((int) $d['kelas_id'] === (int) $kelas['id']) {
                return 'sudah ada di KRS';
            }
            if ((int) $d['mata_kuliah_id'] === (int) $kelas['mata_kuliah_id']) {
                return "sudah mengambil kelas {$d['nama_kelas']}";
            }
        }

        if ((int) $kelas['terisi'] >= (int) $kelas['kuota']) {
            return 'kelas penuh';
        }

        if ($totalSks + (int) $kelas['sks'] > $this->akademik->maxSks) {
            return "melebihi batas {$this->akademik->maxSks} SKS";
        }

        foreach ($diambil as $d) {
            $bentrok = $d['hari'] === $kelas['hari']
                && $d['jam_mulai'] < $kelas['jam_selesai']
                && $d['jam_selesai'] > $kelas['jam_mulai'];

            if ($bentrok) {
                return "jadwal bentrok dengan {$d['mk_nama']} ({$d['hari']} " . jam($d['jam_mulai']) . '-' . jam($d['jam_selesai']) . ')';
            }
        }

        return null;
    }
}
