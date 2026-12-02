<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'slug'];
    protected $useTimestamps = true;

    /** Kategori beserta jumlah produk aktifnya. */
    public function withProductCount(): array
    {
        return $this->select('categories.*, (SELECT COUNT(*) FROM products WHERE products.category_id = categories.id AND products.is_active = 1) AS product_count', false)
            ->orderBy('name')
            ->findAll();
    }

    /** [id => nama] untuk dropdown. */
    public function options(): array
    {
        return array_column($this->orderBy('name')->findAll(), 'name', 'id');
    }
}
