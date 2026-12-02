<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\KrsModel;
use App\Models\MataKuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Kelas = mata kuliah yang dibuka pada satu periode, lengkap dengan dosen dan jadwalnya.
 */
class Kelas extends BaseController
{
    private const FIELDS = [
        'mata_kuliah_id', 'dosen_id', 'nama_kelas', 'tahun_ajaran', 'semester',
        'hari', 'jam_mulai', 'jam_selesai', 'ruang', 'kuota',
    ];

    private KelasModel $kelas;

    public function __construct()
    {
        $this->kelas = new KelasModel();
    }

    public function index(): string
    {
        $akademik    = config('Akademik');
        $tahunAjaran = (string) ($this->request->getGet('tahun_ajaran') ?: $akademik->tahunAjaran);
        $semester    = (string) ($this->request->getGet('semester') ?: $akademik->semester);

        // Daftar periode yang pernah ada, untuk dropdown filter.
        $periode = (new KelasModel())->distinct()->select('tahun_ajaran, semester')
            ->orderBy('tahun_ajaran', 'DESC')->orderBy('semester', 'DESC')->findAll();

        return view('admin/kelas/index', [
            'title'       => 'Kelas & Jadwal',
            'tahunAjaran' => $tahunAjaran,
            'semester'    => $semester,
            'periode'     => $periode,
            'kelas'       => $this->kelas->withDetail()->periode($tahunAjaran, $semester)->urutJadwal()->findAll(),
        ]);
    }

    public function show(int $id): string
    {
        $kelas = $this->kelas->withDetail()->find($id) ?? throw PageNotFoundException::forPageNotFound('Kelas tidak ditemukan.');

        return view('admin/kelas/show', [
            'title'   => 'Detail Kelas',
            'kelas'   => $kelas,
            'peserta' => (new KrsModel())->peserta($id),
        ]);
    }

    public function new(): string
    {
        $akademik = config('Akademik');

        return $this->form(null, ['tahun_ajaran' => $akademik->tahunAjaran, 'semester' => $akademik->semester, 'kuota' => 40]);
    }

    public function create(): RedirectResponse
    {
        $data = $this->input();

        if (! $this->validateData($data, $this->rules())) {
            return redirect()->back()->withInput();
        }
        if (($error = $this->cekKonflik($data, null)) !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $this->kelas->insert($data);

        return redirect()->to('/admin/kelas?' . $this->periodeQuery($data))->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $kelas = $this->findOrFail($id);

        return $this->form($kelas, $kelas);
    }

    public function update(int $id): RedirectResponse
    {
        $this->findOrFail($id);
        $data = $this->input();

        if (! $this->validateData($data, $this->rules())) {
            return redirect()->back()->withInput();
        }
        if (($error = $this->cekKonflik($data, $id)) !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $terisi = (new KrsModel())->where('kelas_id', $id)->countAllResults();
        if ((int) $data['kuota'] < $terisi) {
            return redirect()->back()->withInput()->with('error', "Kuota tidak boleh lebih kecil dari jumlah peserta saat ini ({$terisi}).");
        }

        $this->kelas->update($id, $data);

        return redirect()->to('/admin/kelas?' . $this->periodeQuery($data))->with('success', 'Kelas berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $kelas = $this->findOrFail($id);

        if ((new KrsModel())->where('kelas_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/kelas?' . $this->periodeQuery($kelas))
                ->with('error', 'Kelas yang sudah punya peserta tidak bisa dihapus.');
        }

        $this->kelas->delete($id);

        return redirect()->to('/admin/kelas?' . $this->periodeQuery($kelas))->with('success', 'Kelas berhasil dihapus.');
    }

    private function form(?array $kelas, array $nilaiAwal): string
    {
        return view('admin/kelas/form', [
            'title'     => $kelas === null ? 'Buka Kelas' : 'Edit Kelas',
            'kelas'     => $kelas,
            'nilaiAwal' => $nilaiAwal,
            'mkOptions' => (new MataKuliahModel())->options(),
            'dosenOptions' => (new DosenModel())->options(),
            'hariOptions'  => config('Akademik')->hari,
        ]);
    }

    private function input(): array
    {
        $data               = array_map(static fn ($v) => trim((string) $v), $this->request->getPost(self::FIELDS));
        $data['nama_kelas'] = strtoupper($data['nama_kelas']);
        $data['ruang']      = strtoupper($data['ruang']);

        return $data;
    }

    private function rules(): array
    {
        $hari = implode(',', config('Akademik')->hari);

        return [
            'mata_kuliah_id' => ['label' => 'Mata kuliah', 'rules' => 'required|is_not_unique[mata_kuliah.id]'],
            'dosen_id'       => ['label' => 'Dosen', 'rules' => 'required|is_not_unique[dosen.id]'],
            'nama_kelas'     => ['label' => 'Nama kelas', 'rules' => 'required|alpha_numeric|max_length[5]'],
            'tahun_ajaran'   => ['label' => 'Tahun ajaran', 'rules' => 'required|regex_match[/^\d{4}\/\d{4}$/]'],
            'semester'       => ['label' => 'Semester', 'rules' => 'required|in_list[Ganjil,Genap]'],
            'hari'           => ['label' => 'Hari', 'rules' => "required|in_list[{$hari}]"],
            'jam_mulai'      => ['label' => 'Jam mulai', 'rules' => 'required|valid_date[H:i]'],
            'jam_selesai'    => ['label' => 'Jam selesai', 'rules' => 'required|valid_date[H:i]'],
            'ruang'          => ['label' => 'Ruang', 'rules' => 'required|max_length[20]'],
            'kuota'          => ['label' => 'Kuota', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[200]'],
        ];
    }

    /**
     * Cek kelas kembar, jam terbalik, dan jadwal bentrok (dosen atau ruang yang sama).
     */
    private function cekKonflik(array $data, ?int $id): ?string
    {
        if ($data['jam_selesai'] <= $data['jam_mulai']) {
            return 'Jam selesai harus setelah jam mulai.';
        }

        // Query baru tiap kali dipakai: kelas lain pada periode yang sama.
        $kelasLain = static function () use ($data, $id): KelasModel {
            $model = (new KelasModel())->periode($data['tahun_ajaran'], $data['semester']);
            if ($id !== null) {
                $model->where('kelas.id !=', $id);
            }

            return $model;
        };

        $kembar = $kelasLain()->where('kelas.mata_kuliah_id', $data['mata_kuliah_id'])
            ->where('kelas.nama_kelas', $data['nama_kelas'])->countAllResults();
        if ($kembar > 0) {
            return "Kelas {$data['nama_kelas']} untuk mata kuliah ini sudah ada pada periode tersebut.";
        }

        $bentrok = $kelasLain()->withDetail()
            ->where('kelas.hari', $data['hari'])
            ->where('kelas.jam_mulai <', $data['jam_selesai'])
            ->where('kelas.jam_selesai >', $data['jam_mulai'])
            ->groupStart()
                ->where('kelas.dosen_id', $data['dosen_id'])
                ->orWhere('kelas.ruang', $data['ruang'])
            ->groupEnd()
            ->first();

        if ($bentrok !== null) {
            $siapa = (int) $bentrok['dosen_id'] === (int) $data['dosen_id'] ? 'Dosen' : 'Ruang ' . $bentrok['ruang'];

            return sprintf(
                '%s sudah dipakai kelas %s %s pada %s %s-%s.',
                $siapa,
                $bentrok['mk_nama'],
                $bentrok['nama_kelas'],
                $bentrok['hari'],
                jam($bentrok['jam_mulai']),
                jam($bentrok['jam_selesai'])
            );
        }

        return null;
    }

    private function periodeQuery(array $kelas): string
    {
        return http_build_query(['tahun_ajaran' => $kelas['tahun_ajaran'], 'semester' => $kelas['semester']]);
    }

    private function findOrFail(int $id): array
    {
        return $this->kelas->find($id) ?? throw PageNotFoundException::forPageNotFound('Kelas tidak ditemukan.');
    }
}
