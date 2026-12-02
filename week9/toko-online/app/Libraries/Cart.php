<?php

namespace App\Libraries;

use App\Models\ProductModel;

/**
 * Keranjang belanja disimpan di session: [product_id => qty].
 * Bisa dipakai tanpa login; login baru diminta saat checkout.
 */
class Cart
{
    private const KEY = 'cart';

    public function add(int $productId, int $qty): void
    {
        $cart             = $this->raw();
        $cart[$productId] = ($cart[$productId] ?? 0) + max(1, $qty);
        $this->save($cart);
    }

    public function set(int $productId, int $qty): void
    {
        $cart = $this->raw();
        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $qty;
        }
        $this->save($cart);
    }

    public function remove(int $productId): void
    {
        $this->set($productId, 0);
    }

    public function clear(): void
    {
        session()->remove(self::KEY);
    }

    public function qtyOf(int $productId): int
    {
        return $this->raw()[$productId] ?? 0;
    }

    /**
     * Isi keranjang dengan data produk terbaru dari database.
     * Produk yang sudah tidak dijual dibuang, dan jumlah yang melebihi stok diturunkan.
     *
     * @return array{items: list<array{product: array, qty: int, subtotal: int}>, total: int, warnings: list<string>}
     */
    public function contents(): array
    {
        $cart     = $this->raw();
        $items    = [];
        $warnings = [];
        $total    = 0;

        $products = $cart === [] ? [] : (new ProductModel())->withCategory()->whereIn('products.id', array_keys($cart))->findAll();
        $byId     = array_column($products, null, 'id');

        foreach ($cart as $id => $qty) {
            $product = $byId[$id] ?? null;

            if ($product === null || ! $product['is_active']) {
                unset($cart[$id]);
                $warnings[] = 'Ada produk yang sudah tidak dijual sehingga dihapus dari keranjang.';

                continue;
            }
            if ((int) $product['stock'] === 0) {
                unset($cart[$id]);
                $warnings[] = "{$product['name']} sedang habis sehingga dihapus dari keranjang.";

                continue;
            }
            if ($qty > (int) $product['stock']) {
                $qty        = (int) $product['stock'];
                $cart[$id]  = $qty;
                $warnings[] = "Jumlah {$product['name']} disesuaikan dengan stok yang tersedia ({$qty}).";
            }

            $subtotal = (int) $product['price'] * $qty;
            $total += $subtotal;
            $items[] = ['product' => $product, 'qty' => $qty, 'subtotal' => $subtotal];
        }

        $this->save($cart);

        return ['items' => $items, 'total' => $total, 'warnings' => array_values(array_unique($warnings))];
    }

    private function raw(): array
    {
        return array_map('intval', (array) session(self::KEY));
    }

    private function save(array $cart): void
    {
        session()->set(self::KEY, $cart);
    }
}
