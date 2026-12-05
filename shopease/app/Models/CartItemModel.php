<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table         = 'cart_items';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['cart_id', 'product_id', 'quantity'];
}
