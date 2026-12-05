<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Katalog dan detail produk untuk customer/pengunjung.
 */
class ProductController extends BaseController
{
    public function index(): string
    {
        $filter = [
            'q'        => trim((string) $this->request->getGet('q')),
            'kategori' => (string) $this->request->getGet('kategori'),
            'sort'     => (string) $this->request->getGet('sort'),
            'min'      => (string) $this->request->getGet('min'),
            'max'      => (string) $this->request->getGet('max'),
        ];
        if (! isset(ProductModel::SORTS[$filter['sort']])) {
            $filter['sort'] = 'terbaru';
        }

        $categories = (new CategoryModel())->withActiveProductCount();
        $current    = null;
        foreach ($categories as $c) {
            if ($c['slug'] === $filter['kategori']) {
                $current = $c;
            }
        }

        $model    = new ProductModel();
        $products = $model->catalog($filter)->paginate(config('Shop')->perPage);

        return view('frontend/catalog', [
            'title'      => $current['name'] ?? ($filter['q'] !== '' ? 'Hasil pencarian "' . $filter['q'] . '"' : 'Katalog Produk'),
            'products'   => $products,
            'pager'      => $model->pager,
            'categories' => $categories,
            'current'    => $current,
            'filter'     => $filter,
        ]);
    }

    public function show(string $slug): string
    {
        $model   = new ProductModel();
        $product = $model->findActiveBySlug($slug);

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('frontend/product', [
            'title'   => $product['name'],
            'product' => $product,
            'related' => (new ProductModel())->related($product),
        ]);
    }
}
