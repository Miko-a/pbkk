<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table         = 'order_items';
    protected $returnType    = 'array';
    protected $allowedFields = ['order_id', 'product_id', 'product_name', 'price', 'qty', 'subtotal'];

    /** Item pesanan beserta gambar & slug produk (bila produknya masih ada). */
    public function forOrder(int $orderId): array
    {
        return $this->select('order_items.*, products.image, products.slug')
            ->join('products', 'products.id = order_items.product_id', 'left')
            ->where('order_items.order_id', $orderId)
            ->findAll();
    }
}
