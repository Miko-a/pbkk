<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class CategoryController extends BaseController
{
    private CategoryModel $categories;

    public function __construct()
    {
        $this->categories = new CategoryModel();
    }

    public function index(): string
    {
        return view('admin/categories/index', [
            'title'      => 'Kategori',
            'categories' => $this->categories->withProductCount(),
        ]);
    }

    public function new(): string
    {
        return view('admin/categories/form', ['title' => 'Tambah Kategori', 'category' => null]);
    }

    public function create(): RedirectResponse
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput();
        }

        $name = trim((string) $this->request->getPost('name'));
        $this->categories->insert([
            'name'        => $name,
            'slug'        => $this->categories->makeSlug($name),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        return view('admin/categories/form', ['title' => 'Ubah Kategori', 'category' => $this->find($id)]);
    }

    public function update(int $id): RedirectResponse
    {
        $this->find($id);
        if (! $this->validate($this->rules($id))) {
            return redirect()->back()->withInput();
        }

        $name = trim((string) $this->request->getPost('name'));
        $this->categories->update($id, [
            'name'        => $name,
            'slug'        => $this->categories->makeSlug($name, $id),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $category = $this->find($id);
        $used     = (new ProductModel())->where('category_id', $id)->countAllResults();

        if ($used > 0) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori "' . $category['name'] . '" masih dipakai ' . $used . ' produk, sehingga tidak bisa dihapus.');
        }

        $this->categories->delete($id);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori "' . $category['name'] . '" dihapus.');
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'name'        => ['label' => 'Nama kategori', 'rules' => 'required|min_length[3]|max_length[100]|is_unique[categories.name,id,' . ($ignoreId ?? 0) . ']'],
            'description' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[500]'],
        ];
    }

    private function find(int $id): array
    {
        return $this->categories->find($id) ?? throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
    }
}
