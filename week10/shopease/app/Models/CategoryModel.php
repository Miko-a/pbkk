<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'slug', 'description'];

    /** Kategori + jumlah produk (semua status) untuk halaman admin. */
    public function withProductCount(): array
    {
        return $this->select('categories.*, COUNT(products.id) AS product_count')
            ->join('products', 'products.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name')
            ->findAll();
    }

    /** Kategori + jumlah produk aktif untuk etalase customer. */
    public function withActiveProductCount(): array
    {
        return $this->select('categories.*')
            ->select("SUM(CASE WHEN products.status = 'active' THEN 1 ELSE 0 END) AS product_count", false)
            ->join('products', 'products.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name')
            ->findAll();
    }

    public function makeSlug(string $name, ?int $ignoreId = null): string
    {
        return unique_slug($this, $name, $ignoreId);
    }
}
