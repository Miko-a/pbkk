<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'status'];

    public const SORTS = [
        'terbaru'    => 'Terbaru',
        'harga_asc'  => 'Harga terendah',
        'harga_desc' => 'Harga tertinggi',
        'nama'       => 'Nama A-Z',
    ];

    /** Produk + nama kategori. */
    public function withCategory(): self
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id');
    }

    /** Hanya produk aktif yang tampil di etalase. */
    public function active(): self
    {
        return $this->withCategory()->where('products.status', 'active');
    }

    /**
     * Katalog customer: pencarian, filter kategori, dan pengurutan. Lanjutkan dengan paginate().
     *
     * @param array{q?: string, kategori?: string, sort?: string, min?: string, max?: string} $filter
     */
    public function catalog(array $filter): self
    {
        $this->active();

        if (($filter['q'] ?? '') !== '') {
            $this->groupStart()
                ->like('products.name', $filter['q'])
                ->orLike('products.description', $filter['q'])
                ->groupEnd();
        }
        if (($filter['kategori'] ?? '') !== '') {
            $this->where('categories.slug', $filter['kategori']);
        }
        if (is_numeric($filter['min'] ?? null)) {
            $this->where('products.price >=', (float) $filter['min']);
        }
        if (is_numeric($filter['max'] ?? null)) {
            $this->where('products.price <=', (float) $filter['max']);
        }

        match ($filter['sort'] ?? 'terbaru') {
            'harga_asc'  => $this->orderBy('products.price', 'ASC'),
            'harga_desc' => $this->orderBy('products.price', 'DESC'),
            'nama'       => $this->orderBy('products.name', 'ASC'),
            default      => $this->orderBy('products.created_at', 'DESC')->orderBy('products.id', 'DESC'),
        };

        return $this;
    }

    /**
     * Beberapa produk aktif (yang masih ada stok lebih dulu) per kategori, untuk gambar banner homepage.
     *
     * @param list<string> $slugs
     *
     * @return array<string, list<array<string, mixed>>> [slug kategori => produk]
     */
    public function showcaseByCategory(array $slugs, int $perCategory = 2): array
    {
        $result = [];
        foreach ($slugs as $slug) {
            $result[$slug] = $this->active()
                ->where('categories.slug', $slug)
                ->orderBy('products.stock > 0', 'DESC', false)
                ->orderBy('products.price', 'DESC')
                ->findAll($perCategory);
        }

        return $result;
    }

    public function findActiveBySlug(string $slug): ?array
    {
        return $this->active()->where('products.slug', $slug)->first();
    }

    public function latest(int $limit = 8): array
    {
        return $this->active()->orderBy('products.created_at', 'DESC')->orderBy('products.id', 'DESC')->findAll($limit);
    }

    /** Produk terlaris berdasarkan kuantitas terjual pada pesanan yang tidak dibatalkan. */
    public function bestSellers(int $limit = 8): array
    {
        return $this->active()
            ->select('COALESCE(SUM(CASE WHEN orders.id IS NOT NULL THEN order_items.quantity ELSE 0 END), 0) AS sold', false)
            ->join('order_items', 'order_items.product_id = products.id', 'left')
            ->join('orders', "orders.id = order_items.order_id AND orders.status <> 'cancelled'", 'left')
            ->groupBy('products.id')
            ->having('sold >', 0)
            ->orderBy('sold', 'DESC')
            ->findAll($limit);
    }

    /** Produk dari kategori yang sama, untuk rekomendasi di halaman detail. */
    public function related(array $product, int $limit = 4): array
    {
        return $this->active()
            ->where('products.category_id', $product['category_id'])
            ->where('products.id !=', $product['id'])
            ->orderBy('RAND()', '', false)
            ->findAll($limit);
    }

    public function lowStock(int $threshold = 5, int $limit = 6): array
    {
        return $this->withCategory()
            ->where('products.status', 'active')
            ->where('products.stock <=', $threshold)
            ->orderBy('products.stock', 'ASC')
            ->findAll($limit);
    }

    /** Produk yang pernah dipesan tidak boleh dihapus permanen agar riwayat transaksi tetap utuh. */
    public function isUsedInOrders(int $id): bool
    {
        return $this->db->table('order_items')->where('product_id', $id)->countAllResults() > 0;
    }

    public function makeSlug(string $name, ?int $ignoreId = null): string
    {
        return unique_slug($this, $name, $ignoreId);
    }
}
