<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * CRUD produk + upload gambar ke public/uploads/products.
 */
class Products extends BaseController
{
    private ProductModel $products;

    public function __construct()
    {
        $this->products = new ProductModel();
    }

    public function index(): string
    {
        $q        = trim((string) $this->request->getGet('q'));
        $category = (string) $this->request->getGet('kategori');
        $status   = (string) $this->request->getGet('status');

        $query = $this->products->withCategory();
        if ($q !== '') {
            $query->like('products.name', $q);
        }
        if ($category !== '') {
            $query->where('products.category_id', (int) $category);
        }
        match ($status) {
            'aktif'    => $query->where('products.is_active', 1),
            'nonaktif' => $query->where('products.is_active', 0),
            'habis'    => $query->where('products.stock', 0),
            default    => null,
        };

        return view('admin/products/index', [
            'title'      => 'Produk',
            'products'   => $query->orderBy('products.id', 'DESC')->paginate(10),
            'pager'      => $this->products->pager,
            'q'          => $q,
            'category'   => $category,
            'status'     => $status,
            'categories' => (new CategoryModel())->options(),
        ]);
    }

    public function new(): string
    {
        return $this->form(null);
    }

    public function create(): RedirectResponse
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput();
        }

        $data          = $this->input();
        $data['slug']  = $this->products->uniqueSlug($data['name']);
        $data['image'] = $this->storeImage();

        $this->products->insert($data);

        return redirect()->to('/admin/produk')->with('success', "Produk {$data['name']} ditambahkan.");
    }

    public function edit(int $id): string
    {
        return $this->form($this->findOrFail($id));
    }

    public function update(int $id): RedirectResponse
    {
        $product = $this->findOrFail($id);

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput();
        }

        $data         = $this->input();
        $data['slug'] = $this->products->uniqueSlug($data['name'], $id);

        $newImage = $this->storeImage();
        if ($newImage !== null) {
            $data['image'] = $newImage;
            $this->deleteImage($product['image']);
        } elseif ($this->request->getPost('hapus_gambar')) {
            $data['image'] = null;
            $this->deleteImage($product['image']);
        }

        $this->products->update($id, $data);

        return redirect()->to('/admin/produk')->with('success', "Produk {$data['name']} diperbarui.");
    }

    public function delete(int $id): RedirectResponse
    {
        $product = $this->findOrFail($id);

        // Riwayat pesanan tetap aman: nama & harga sudah disalin ke order_items.
        $this->products->delete($id);
        $this->deleteImage($product['image']);

        return redirect()->to('/admin/produk')->with('success', "Produk {$product['name']} dihapus.");
    }

    private function form(?array $product): string
    {
        return view('admin/products/form', [
            'title'      => $product === null ? 'Tambah Produk' : 'Edit Produk',
            'product'    => $product,
            'categories' => (new CategoryModel())->options(),
        ]);
    }

    private function input(): array
    {
        return [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ];
    }

    private function rules(): array
    {
        $rules = [
            'category_id' => ['label' => 'Kategori', 'rules' => 'required|is_not_unique[categories.id]'],
            'name'        => ['label' => 'Nama produk', 'rules' => 'required|max_length[150]'],
            'price'       => ['label' => 'Harga', 'rules' => 'required|is_natural_no_zero'],
            'stock'       => ['label' => 'Stok', 'rules' => 'required|is_natural'],
            'description' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[2000]'],
        ];

        // Gambar opsional: aturan file hanya dipakai bila ada file yang dipilih.
        $file = $this->request->getFile('image');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = [
                'label' => 'Gambar',
                'rules' => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp,image/gif]',
            ];
        }

        return $rules;
    }

    private function storeImage(): ?string
    {
        $file = $this->request->getFile('image');

        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $name = $file->getRandomName();
        $file->move(ProductModel::UPLOAD_DIR, $name);

        return $name;
    }

    private function deleteImage(?string $image): void
    {
        if ($image === null || $image === '' || $image === 'default.svg') {
            return;
        }

        $path = ProductModel::UPLOAD_DIR . basename($image);
        if (is_file($path)) {
            unlink($path);
        }
    }

    private function findOrFail(int $id): array
    {
        return $this->products->find($id) ?? throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
    }
}
