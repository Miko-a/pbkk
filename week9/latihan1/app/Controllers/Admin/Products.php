<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * PBKK 2-5: CRUD produk.
 * PBKK 2-6: upload gambar produk ke public/upload/product.
 */
class Products extends BaseController
{
    private ProductModel $products;

    public function __construct()
    {
        $this->products = new ProductModel();
    }

    // READ: daftar produk
    public function index(): string
    {
        return view('admin/products/index', [
            'title'    => 'Data Produk',
            'products' => $this->products->orderBy('product_id', 'DESC')->findAll(),
        ]);
    }

    // CREATE: form tambah
    public function new(): string
    {
        return view('admin/products/form', [
            'title'   => 'Tambah Produk',
            'product' => null,
        ]);
    }

    // CREATE: simpan data baru
    public function create(): RedirectResponse
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput();
        }

        $data          = $this->request->getPost(['name', 'price', 'description']);
        $data['image'] = $this->storeImage() ?? ProductModel::DEFAULT_IMAGE;

        $this->products->insert($data);

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $data['name'] . '" berhasil ditambahkan.');
    }

    // UPDATE: form edit
    public function edit(int $id): string
    {
        return view('admin/products/form', [
            'title'   => 'Edit Produk',
            'product' => $this->findOrFail($id),
        ]);
    }

    // UPDATE: simpan perubahan
    public function update(int $id): RedirectResponse
    {
        $product = $this->findOrFail($id);

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput();
        }

        $data = $this->request->getPost(['name', 'price', 'description']);

        $newImage = $this->storeImage();
        if ($newImage !== null) {
            $data['image'] = $newImage;
            $this->deleteImage($product['image']);
        }

        $this->products->update($id, $data);

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $data['name'] . '" berhasil diperbarui.');
    }

    // DELETE (hanya role admin, lihat filter di Routes.php)
    public function delete(int $id): RedirectResponse
    {
        $product = $this->findOrFail($id);

        $this->products->delete($id);
        $this->deleteImage($product['image']);

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $product['name'] . '" berhasil dihapus.');
    }

    private function rules(): array
    {
        $rules = [
            'name' => [
                'rules'  => 'required|max_length[255]',
                'errors' => [
                    'required'   => 'Nama produk wajib diisi.',
                    'max_length' => 'Nama produk maksimal 255 karakter.',
                ],
            ],
            'price' => [
                'rules'  => 'required|is_natural',
                'errors' => [
                    'required'   => 'Harga wajib diisi.',
                    'is_natural' => 'Harga harus berupa angka bulat 0 atau lebih.',
                ],
            ],
            'description' => [
                'rules'  => 'permit_empty|max_length[2000]',
                'errors' => ['max_length' => 'Deskripsi maksimal 2000 karakter.'],
            ],
        ];

        // Gambar boleh kosong. Aturan file hanya dipakai kalau user benar-benar memilih file.
        $file = $this->request->getFile('image');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = [
                'rules'  => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp,image/gif]',
                'errors' => [
                    'uploaded' => 'Gambar gagal diupload (mungkin ukurannya melebihi batas server).',
                    'max_size' => 'Ukuran gambar maksimal 2 MB.',
                    'is_image' => 'File yang diupload harus berupa gambar.',
                    'mime_in'  => 'Format gambar harus JPG, PNG, WEBP, atau GIF.',
                ],
            ];
        }

        return $rules;
    }

    private function findOrFail(int $id): array
    {
        $product = $this->products->find($id);

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk dengan ID ' . $id . ' tidak ditemukan.');
        }

        return $product;
    }

    /**
     * Memindahkan file upload ke public/upload/product dengan nama acak.
     * Mengembalikan nama file, atau null kalau tidak ada file yang diupload.
     */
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

    private function deleteImage(string $image): void
    {
        $path = ProductModel::UPLOAD_DIR . basename($image);

        if ($image !== ProductModel::DEFAULT_IMAGE && is_file($path)) {
            unlink($path);
        }
    }
}
