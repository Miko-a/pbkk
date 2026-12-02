<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PBKK 2-5: model untuk tabel products.
 */
class ProductModel extends Model
{
    public const DEFAULT_IMAGE = 'default.svg';
    public const UPLOAD_DIR    = FCPATH . 'upload/product/';

    protected $table         = 'products';
    protected $primaryKey    = 'product_id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'price', 'image', 'description'];
    protected $useTimestamps = true;
}
