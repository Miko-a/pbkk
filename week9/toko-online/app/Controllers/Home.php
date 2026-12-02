<?php

namespace App\Controllers;

use App\Libraries\Cart;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Katalog produk: pencarian, filter kategori, urutan, dan halaman detail.
 */
class Home extends BaseController
{
    public const SORTS = [
        'terbaru'  => ['Terbaru', 'products.id', 'DESC'],
        'termurah' => ['Harga terendah', 'products.price', 'ASC'],
        'termahal' => ['Harga tertinggi', 'products.price', 'DESC'],
        'nama'     => ['Nama A-Z', 'products.name', 'ASC'],
    ];

    public function index(): string
    {
        $q        = trim((string) $this->request->getGet('q'));
        $kategori = (string) $this->request->getGet('kategori');
        $sort     = array_key_exists((string) $this->request->getGet('sort'), self::SORTS) ? (string) $this->request->getGet('sort') : 'terbaru';

        $products = (new ProductModel())->withCategory()->active();

        if ($q !== '') {
            $products->groupStart()->like('products.name', $q)->orLike('products.description', $q)->groupEnd();
        }
        if ($kategori !== '') {
            $products->where('categories.slug', $kategori);
        }

        [, $column, $direction] = self::SORTS[$sort];
        // Produk yang stoknya habis ditaruh paling belakang.
        $products->orderBy('products.stock = 0', 'ASC', false)->orderBy($column, $direction);

        $categoryModel = new CategoryModel();

        return view('shop/index', [
            'title'          => 'Belanja',
            'products'       => $products->paginate(8),
            'pager'          => $products->pager,
            'q'              => $q,
            'kategori'       => $kategori,
            'sort'           => $sort,
            'sorts'          => self::SORTS,
            'categories'     => $categoryModel->withProductCount(),
            'activeCategory' => $kategori === '' ? null : $categoryModel->where('slug', $kategori)->first(),
        ]);
    }

    public function show(string $slug): string
    {
        $productModel = new ProductModel();
        $product      = $productModel->withCategory()->active()->where('products.slug', $slug)->first();

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('shop/show', [
            'title'   => $product['name'],
            'product' => $product,
            'inCart'  => (new Cart())->qtyOf((int) $product['id']),
            'related' => $productModel->withCategory()->active()
                ->where('products.category_id', $product['category_id'])
                ->where('products.id !=', $product['id'])
                ->orderBy('RAND()', '', false)
                ->findAll(4),
        ]);
    }
}
