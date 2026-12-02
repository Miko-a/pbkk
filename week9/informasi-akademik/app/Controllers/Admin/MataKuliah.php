<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KelasModel;
use App\Models\MataKuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class MataKuliah extends BaseController
{
    private const FIELDS = ['kode', 'nama', 'sks', 'semester', 'deskripsi'];

    private MataKuliahModel $mk;

    public function __construct()
    {
        $this->mk = new MataKuliahModel();
    }

    public function index(): string
    {
        $matakuliah = $this->mk
            ->select('mata_kuliah.*, (SELECT COUNT(*) FROM kelas WHERE kelas.mata_kuliah_id = mata_kuliah.id) AS jumlah_kelas', false)
            ->orderBy('semester')
            ->orderBy('kode')
            ->findAll();

        return view('admin/matakuliah/index', ['title' => 'Mata Kuliah', 'matakuliah' => $matakuliah]);
    }

    public function new(): string
    {
        return view('admin/matakuliah/form', ['title' => 'Tambah Mata Kuliah', 'mk' => null]);
    }

    public function create(): RedirectResponse
    {
        $data = $this->input();

        if (! $this->validateData($data, $this->rules(null))) {
            return redirect()->back()->withInput();
        }

        $this->mk->insert($data);

        return redirect()->to('/admin/matakuliah')->with('success', "Mata kuliah {$data['nama']} ditambahkan.");
    }

    public function edit(int $id): string
    {
        return view('admin/matakuliah/form', ['title' => 'Edit Mata Kuliah', 'mk' => $this->findOrFail($id)]);
    }

    public function update(int $id): RedirectResponse
    {
        $this->findOrFail($id);
        $data = $this->input();

        if (! $this->validateData($data, $this->rules($id))) {
            return redirect()->back()->withInput();
        }

        $this->mk->update($id, $data);

        return redirect()->to('/admin/matakuliah')->with('success', "Mata kuliah {$data['nama']} diperbarui.");
    }

    public function delete(int $id): RedirectResponse
    {
        $mk = $this->findOrFail($id);

        if ((new KelasModel())->where('mata_kuliah_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/matakuliah')
                ->with('error', "Mata kuliah {$mk['nama']} sudah punya kelas sehingga tidak bisa dihapus.");
        }

        $this->mk->delete($id);

        return redirect()->to('/admin/matakuliah')->with('success', "Mata kuliah {$mk['nama']} dihapus.");
    }

    private function input(): array
    {
        $data         = array_map(static fn ($v) => trim((string) $v), $this->request->getPost(self::FIELDS));
        $data['kode'] = strtoupper($data['kode']);
        $data['deskripsi'] = $data['deskripsi'] === '' ? null : $data['deskripsi'];

        return $data;
    }

    private function rules(?int $id): array
    {
        $ignore = $id === null ? '' : ',id,' . $id;

        return [
            'kode'      => ['label' => 'Kode', 'rules' => "required|alpha_numeric|max_length[10]|is_unique[mata_kuliah.kode{$ignore}]"],
            'nama'      => ['label' => 'Nama mata kuliah', 'rules' => 'required|max_length[100]'],
            'sks'       => ['label' => 'SKS', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[6]'],
            'semester'  => ['label' => 'Semester', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[8]'],
            'deskripsi' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[1000]'],
        ];
    }

    private function findOrFail(int $id): array
    {
        return $this->mk->find($id) ?? throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
    }
}
