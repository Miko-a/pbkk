<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Categories extends BaseController
{
    private CategoryModel $categories;

    public function __construct()
    {
        $this->categories = new CategoryModel();
    }

    public function index(): string
    {
        $categories = $this->categories
            ->select('categories.*, (SELECT COUNT(*) FROM products WHERE products.category_id = categories.id) AS product_count', false)
            ->orderBy('name')
            ->findAll();

        return view('admin/categories/index', ['title' => 'Kategori', 'categories' => $categories]);
    }

    public function new(): string
    {
        return view('admin/categories/form', ['title' => 'Tambah Kategori', 'category' => null]);
    }

    public function create(): RedirectResponse
    {
        if (! $this->validate($this->rules(null))) {
            return redirect()->back()->withInput();
        }

        $name = trim((string) $this->request->getPost('name'));
        $this->categories->insert(['name' => $name, 'slug' => $this->slug($name, null)]);

        return redirect()->to('/admin/kategori')->with('success', "Kategori {$name} ditambahkan.");
    }

    public function edit(int $id): string
    {
        return view('admin/categories/form', ['title' => 'Edit Kategori', 'category' => $this->findOrFail($id)]);
    }

    public function update(int $id): RedirectResponse
    {
        $this->findOrFail($id);

        if (! $this->validate($this->rules($id))) {
            return redirect()->back()->withInput();
        }

        $name = trim((string) $this->request->getPost('name'));
        $this->categories->update($id, ['name' => $name, 'slug' => $this->slug($name, $id)]);

        return redirect()->to('/admin/kategori')->with('success', "Kategori {$name} diperbarui.");
    }

    public function delete(int $id): RedirectResponse
    {
        $category = $this->findOrFail($id);

        if ((new ProductModel())->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/kategori')
                ->with('error', "Kategori {$category['name']} masih punya produk. Pindahkan atau hapus produknya dulu.");
        }

        $this->categories->delete($id);

        return redirect()->to('/admin/kategori')->with('success', "Kategori {$category['name']} dihapus.");
    }

    private function rules(?int $id): array
    {
        $ignore = $id === null ? '' : ',id,' . $id;

        return ['name' => ['label' => 'Nama kategori', 'rules' => "required|max_length[50]|is_unique[categories.name{$ignore}]"]];
    }

    private function slug(string $name, ?int $ignoreId): string
    {
        $base = url_title($name, '-', true) ?: 'kategori';
        $slug = $base;

        for ($i = 2; ; $i++) {
            $query = $this->categories->builder()->where('slug', $slug);
            if ($ignoreId !== null) {
                $query->where('id !=', $ignoreId);
            }
            if ($query->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i;
        }
    }

    private function findOrFail(int $id): array
    {
        return $this->categories->find($id) ?? throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
    }
}
