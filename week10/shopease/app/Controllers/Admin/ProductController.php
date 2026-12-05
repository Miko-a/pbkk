<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class ProductController extends BaseController
{
    private ProductModel $products;

    public function __construct()
    {
        $this->products = new ProductModel();
    }

    public function index(): string
    {
        $q        = trim((string) $this->request->getGet('q'));
        $category = (int) $this->request->getGet('kategori');
        $status   = (string) $this->request->getGet('status');

        $this->products->withCategory()->orderBy('products.created_at', 'DESC')->orderBy('products.id', 'DESC');
        if ($q !== '') {
            $this->products->like('products.name', $q);
        }
        if ($category > 0) {
            $this->products->where('products.category_id', $category);
        }
        if (in_array($status, ['active', 'inactive'], true)) {
            $this->products->where('products.status', $status);
        }

        return view('admin/products/index', [
            'title'      => 'Produk',
            'products'   => $this->products->paginate(10),
            'pager'      => $this->products->pager,
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
            'filter'     => ['q' => $q, 'kategori' => $category, 'status' => $status],
        ]);
    }

    public function new(): string
    {
        return $this->form('Tambah Produk', null);
    }

    public function create(): RedirectResponse
    {
        if (! $this->validate($this->rules(true))) {
            return redirect()->back()->withInput();
        }

        $data          = $this->payload();
        $data['slug']  = $this->products->makeSlug($data['name']);
        $data['image'] = $this->storeImage();
        $this->products->insert($data);

        return redirect()->to('/admin/produk')->with('success', 'Produk "' . $data['name'] . '" berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        return $this->form('Ubah Produk', $this->find($id));
    }

    public function update(int $id): RedirectResponse
    {
        $product = $this->find($id);
        if (! $this->validate($this->rules(false))) {
            return redirect()->back()->withInput();
        }

        $data         = $this->payload();
        $data['slug'] = $this->products->makeSlug($data['name'], $id);

        $newImage = $this->storeImage();
        if ($newImage !== null) {
            $data['image'] = $newImage;
            $this->deleteImage($product['image']);
        }

        $this->products->update($id, $data);

        return redirect()->to('/admin/produk')->with('success', 'Produk "' . $data['name'] . '" berhasil diperbarui.');
    }

    /**
     * Produk yang sudah pernah dipesan hanya dinonaktifkan agar riwayat transaksi tetap utuh;
     * produk yang belum pernah dipesan dihapus permanen beserta gambarnya.
     */
    public function delete(int $id): RedirectResponse
    {
        $product = $this->find($id);

        if ($this->products->isUsedInOrders($id)) {
            $this->products->update($id, ['status' => 'inactive']);

            return redirect()->to('/admin/produk')->with('success', 'Produk "' . $product['name'] . '" sudah pernah dipesan, sehingga dinonaktifkan (tidak dihapus).');
        }

        $this->products->delete($id);
        $this->deleteImage($product['image']);

        return redirect()->to('/admin/produk')->with('success', 'Produk "' . $product['name'] . '" dihapus.');
    }

    // ------------------------------------------------------------------

    private function form(string $title, ?array $product): string
    {
        return view('admin/products/form', [
            'title'       => $title,
            'product'     => $product,
            'categories'  => (new CategoryModel())->orderBy('name')->findAll(),
            'maxUploadKb' => config('Shop')->maxUploadKb,
        ]);
    }

    private function rules(bool $creating): array
    {
        $max  = config('Shop')->maxUploadKb;
        $file = $this->request->getFile('image');

        // Saat mengubah produk, gambar boleh dikosongkan (tetap memakai gambar lama).
        $imageRules = ($creating || ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE))
            ? 'uploaded[image]|' . "max_size[image,{$max}]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|ext_in[image,jpg,jpeg,png,webp]"
            : 'permit_empty';

        return [
            'category_id' => ['label' => 'Kategori', 'rules' => 'required|is_not_unique[categories.id]'],
            'name'        => ['label' => 'Nama produk', 'rules' => 'required|min_length[3]|max_length[150]'],
            'description' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[5000]'],
            'price'       => ['label' => 'Harga', 'rules' => 'required|decimal|greater_than[0]|less_than[10000000000]'],
            'stock'       => ['label' => 'Stok', 'rules' => 'required|is_natural|less_than_equal_to[1000000]'],
            'status'      => ['label' => 'Status', 'rules' => 'required|in_list[active,inactive]'],
            'image'       => ['label' => 'Gambar produk', 'rules' => $imageRules],
        ];
    }

    private function payload(): array
    {
        return [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'price'       => (float) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'status'      => (string) $this->request->getPost('status'),
        ];
    }

    /** Simpan gambar dengan nama acak buatan sistem. Mengembalikan nama file, atau null bila tidak ada upload. */
    private function storeImage(): ?string
    {
        $file = $this->request->getFile('image');
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $name = $file->getRandomName();
        $file->move(FCPATH . 'uploads/products', $name);

        return $name;
    }

    private function deleteImage(?string $image): void
    {
        if ($image !== null && $image !== '' && $image !== 'default.svg') {
            @unlink(FCPATH . 'uploads/products/' . basename($image));
        }
    }

    private function find(int $id): array
    {
        return $this->products->find($id) ?? throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
    }
}
