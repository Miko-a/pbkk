<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    public const UPLOAD_DIR = FCPATH . 'uploads/products/';

    protected $table         = 'products';
    protected $returnType    = 'array';
    protected $allowedFields = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'is_active'];
    protected $useTimestamps = true;

    public function withCategory(): static
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id');
    }

    /** Hanya produk yang tampil di toko. */
    public function active(): static
    {
        return $this->where('products.is_active', 1);
    }

    /** Slug unik dari nama produk: "kaos-polos", "kaos-polos-2", ... */
    public function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        helper('url');
        $base = url_title($name, '-', true) ?: 'produk';
        $slug = $base;

        for ($i = 2; ; $i++) {
            $query = $this->builder()->where('slug', $slug);
            if ($ignoreId !== null) {
                $query->where('id !=', $ignoreId);
            }
            if ($query->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i;
        }
    }
}
