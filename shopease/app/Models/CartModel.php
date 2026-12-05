<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Keranjang belanja yang disimpan di database (tabel carts + cart_items).
 * Setiap customer memiliki satu keranjang aktif.
 */
class CartModel extends Model
{
    protected $table         = 'carts';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['user_id'];

    /** Id keranjang milik user; dibuat otomatis bila belum ada. */
    public function cartIdFor(int $userId): int
    {
        $cart = $this->where('user_id', $userId)->first();

        return $cart !== null ? (int) $cart['id'] : (int) $this->insert(['user_id' => $userId]);
    }

    /** Baris keranjang + data produk terbaru (harga & stok selalu diambil dari tabel products). */
    public function rows(int $userId): array
    {
        return $this->db->table('cart_items')
            ->select('cart_items.id, cart_items.product_id, cart_items.quantity')
            ->select('products.name, products.slug, products.price, products.stock, products.image, products.status')
            ->join('carts', 'carts.id = cart_items.cart_id')
            ->join('products', 'products.id = cart_items.product_id')
            ->where('carts.user_id', $userId)
            ->orderBy('cart_items.id', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Isi keranjang lengkap dengan subtotal dan peringatan stok.
     *
     * @return array{items: list<array>, subtotal: float, count: int, has_problem: bool}
     */
    public function summary(int $userId): array
    {
        $items    = [];
        $subtotal = 0.0;
        $count    = 0;
        $problem  = false;

        foreach ($this->rows($userId) as $row) {
            $row['quantity'] = (int) $row['quantity'];
            $row['stock']    = (int) $row['stock'];
            $row['subtotal'] = (float) $row['price'] * $row['quantity'];
            $row['problem']  = match (true) {
                $row['status'] !== 'active' => 'Produk ini sudah tidak dijual. Hapus dari keranjang.',
                $row['stock'] === 0         => 'Stok habis. Hapus dari keranjang.',
                $row['quantity'] > $row['stock'] => 'Stok tersisa ' . $row['stock'] . '. Kurangi jumlahnya.',
                default => null,
            };

            $problem = $problem || $row['problem'] !== null;
            $subtotal += $row['subtotal'];
            $count += $row['quantity'];
            $items[] = $row;
        }

        return ['items' => $items, 'subtotal' => $subtotal, 'count' => $count, 'has_problem' => $problem];
    }

    public function countItems(int $userId): int
    {
        $row = $this->db->table('cart_items')
            ->selectSum('cart_items.quantity', 'qty')
            ->join('carts', 'carts.id = cart_items.cart_id')
            ->where('carts.user_id', $userId)
            ->get()->getRowArray();

        return (int) ($row['qty'] ?? 0);
    }

    /**
     * Tambah produk ke keranjang. Mengembalikan pesan error, atau null bila berhasil.
     */
    public function addItem(int $userId, int $productId, int $qty): ?string
    {
        if ($qty < 1) {
            return 'Jumlah minimal 1.';
        }

        $product = (new ProductModel())->where('status', 'active')->find($productId);
        if ($product === null) {
            return 'Produk tidak ditemukan atau sudah tidak dijual.';
        }

        $items  = new CartItemModel();
        $cartId = $this->cartIdFor($userId);
        $item   = $items->where('cart_id', $cartId)->where('product_id', $productId)->first();
        $newQty = $qty + (int) ($item['quantity'] ?? 0);

        if ($newQty > (int) $product['stock']) {
            return 'Stok ' . $product['name'] . ' tersisa ' . $product['stock']
                . ($item !== null ? ' dan ' . $item['quantity'] . ' sudah ada di keranjangmu.' : '.');
        }

        $item === null
            ? $items->insert(['cart_id' => $cartId, 'product_id' => $productId, 'quantity' => $newQty])
            : $items->update($item['id'], ['quantity' => $newQty]);

        return null;
    }

    /** Ubah kuantitas satu item milik user. Mengembalikan pesan error, atau null bila berhasil. */
    public function updateQuantity(int $userId, int $itemId, int $qty): ?string
    {
        $row = $this->ownedItem($userId, $itemId);
        if ($row === null) {
            return 'Item keranjang tidak ditemukan.';
        }
        if ($qty < 1) {
            return 'Jumlah ' . $row['name'] . ' minimal 1. Gunakan tombol hapus untuk mengeluarkannya.';
        }
        if ($qty > (int) $row['stock']) {
            return 'Stok ' . $row['name'] . ' hanya tersisa ' . $row['stock'] . '.';
        }

        (new CartItemModel())->update($itemId, ['quantity' => $qty]);

        return null;
    }

    public function removeItem(int $userId, int $itemId): bool
    {
        if ($this->ownedItem($userId, $itemId) === null) {
            return false;
        }

        return (new CartItemModel())->delete($itemId);
    }

    public function clear(int $userId): void
    {
        $cart = $this->where('user_id', $userId)->first();
        if ($cart !== null) {
            $this->db->table('cart_items')->where('cart_id', $cart['id'])->delete();
        }
    }

    private function ownedItem(int $userId, int $itemId): ?array
    {
        return $this->db->table('cart_items')
            ->select('cart_items.*, products.name, products.stock')
            ->join('carts', 'carts.id = cart_items.cart_id')
            ->join('products', 'products.id = cart_items.product_id')
            ->where('cart_items.id', $itemId)
            ->where('carts.user_id', $userId)
            ->get()->getRowArray();
    }
}
