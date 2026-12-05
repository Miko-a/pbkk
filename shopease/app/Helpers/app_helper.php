<?php

/**
 * Helper kecil ShopEase yang dipakai di banyak controller dan view.
 * Dimuat otomatis lewat Config\Autoload::$helpers.
 */

use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;
use App\Models\UserModel;
use CodeIgniter\Model;

// ----------------------------------------------------------------------
// Format
// ----------------------------------------------------------------------

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    /** "2026-12-03 10:15:00" -> "3 Des 2026 10:15" */
    function tanggal(?string $datetime, bool $withTime = true): string
    {
        if ($datetime === null || $datetime === '') {
            return '-';
        }
        $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t     = strtotime($datetime);

        return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t) . ($withTime ? date(' H:i', $t) : '');
    }
}

if (! function_exists('badge')) {
    /** Badge Bootstrap dari peta [kunci => [label, warna]]. */
    function badge(array $map, ?string $key): string
    {
        [$label, $warna] = $map[$key] ?? [$key ?? '-', 'secondary'];

        return '<span class="badge text-bg-' . $warna . '">' . esc($label) . '</span>';
    }
}

if (! function_exists('status_badge')) {
    function status_badge(?string $status): string
    {
        return badge(OrderModel::STATUS, $status);
    }
}

if (! function_exists('payment_badge')) {
    function payment_badge(?string $status): string
    {
        return badge(PaymentModel::STATUS, $status);
    }
}

if (! function_exists('shipment_badge')) {
    function shipment_badge(?string $status): string
    {
        return badge(ShipmentModel::STATUS, $status);
    }
}

if (! function_exists('role_badge')) {
    function role_badge(?string $role): string
    {
        return badge(UserModel::ROLES, $role);
    }
}

if (! function_exists('courier_name')) {
    function courier_name(?string $key): string
    {
        return config('Shop')->couriers[$key]['name'] ?? ($key ?: '-');
    }
}

// ----------------------------------------------------------------------
// Produk
// ----------------------------------------------------------------------

if (! function_exists('product_image')) {
    /** URL gambar produk, atau gambar default bila kosong. */
    function product_image(?string $image): string
    {
        return base_url('uploads/products/' . rawurlencode($image ?: 'default.svg'));
    }
}

if (! function_exists('product_card')) {
    /** Kartu produk untuk grid katalog. $p berasal dari ProductModel::active(). */
    function product_card(array $p): string
    {
        $url   = site_url('produk/' . $p['slug']);
        $stock = (int) $p['stock'];
        $habis = $stock === 0;
        $flag  = match (true) {
            $habis      => '<span class="product-flag flag-out">Stok habis</span>',
            $stock <= 5 => '<span class="product-flag flag-low">Sisa ' . $stock . '</span>',
            isset($p['sold']) && (int) $p['sold'] > 0 => '<span class="product-flag flag-hot"><i class="bi bi-fire"></i> Terlaris</span>',
            default     => '',
        };
        $meta = isset($p['sold'])
            ? '<i class="bi bi-bag-check"></i> ' . (int) $p['sold'] . ' terjual'
            : '<i class="bi bi-box-seam"></i> Stok ' . $stock;

        // Tombol cepat "+ keranjang" (tamu akan diarahkan ke login lebih dulu).
        $quickAdd = '';
        if (! $habis && ! has_role('admin', 'operator')) {
            $quickAdd = '<form action="' . site_url('keranjang/tambah') . '" method="post" class="quick-add-form">'
                . csrf_field()
                . '<input type="hidden" name="product_id" value="' . (int) $p['id'] . '">'
                . '<input type="hidden" name="quantity" value="1">'
                . '<button type="submit" class="btn btn-light quick-add-btn" aria-label="Keranjang: tambah ' . esc($p['name'], 'attr') . '"><i class="bi bi-bag-plus"></i> Keranjang</button>'
                . '</form>';
        }

        return '<div class="product-card' . ($habis ? ' habis' : '') . '">'
            . '<div class="product-media">' . $flag
            . '<img src="' . product_image($p['image']) . '" alt="" loading="lazy">'
            . $quickAdd . '</div>'
            . '<div class="product-body">'
            . '<div class="product-cat">' . esc($p['category_name']) . '</div>'
            . '<a href="' . $url . '" class="product-name stretched-link">' . esc($p['name']) . '</a>'
            . '<div class="product-price">' . rupiah($p['price']) . '</div>'
            . '<div class="product-meta">' . $meta . '</div>'
            . '</div></div>';
    }
}

if (! function_exists('unique_slug')) {
    /** Slug unik untuk tabel milik $model (kolom slug), mis. "kaos-polos", "kaos-polos-2". */
    function unique_slug(Model $model, string $text, ?int $ignoreId = null): string
    {
        $base = url_title($text, '-', true) ?: 'item';
        $slug = $base;
        $n    = 2;

        while (true) {
            $builder = $model->builder()->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }
            if ($builder->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $n++;
        }
    }
}

// ----------------------------------------------------------------------
// Session & role
// ----------------------------------------------------------------------

if (! function_exists('has_role')) {
    function has_role(string ...$roles): bool
    {
        return session('logged_in') && in_array(session('role'), $roles, true);
    }
}

if (! function_exists('home_for_role')) {
    /** Halaman awal setelah login: admin & operator ke panel, customer ke toko. */
    function home_for_role(string $role): string
    {
        return in_array($role, ['admin', 'operator'], true) ? '/admin' : '/';
    }
}

if (! function_exists('cart_count')) {
    /** Jumlah barang di keranjang customer (untuk badge navbar). */
    function cart_count(): int
    {
        static $count = null;

        if (! has_role('customer')) {
            return 0;
        }

        return $count ??= (new CartModel())->countItems((int) session('user_id'));
    }
}

if (! function_exists('menu_active')) {
    /** Class "active" bila URL saat ini diawali $path (mis. 'admin/produk'). */
    function menu_active(string $path, bool $exact = false): string
    {
        $current = trim(uri_string(), '/');
        $path    = trim($path, '/');

        return ($exact ? $current === $path : ($current === $path || str_starts_with($current, $path . '/'))) ? ' active' : '';
    }
}

if (! function_exists('menu_current')) {
    /** Atribut aria-current untuk menu yang sedang aktif. */
    function menu_current(string $path, bool $exact = false): string
    {
        return menu_active($path, $exact) !== '' ? ' aria-current="page"' : '';
    }
}

// ----------------------------------------------------------------------
// Form
// ----------------------------------------------------------------------

if (! function_exists('invalid_class')) {
    function invalid_class(string $field): string
    {
        return validation_show_error($field) !== '' ? ' is-invalid' : '';
    }
}

if (! function_exists('field_error')) {
    function field_error(string $field): string
    {
        $error = validation_show_error($field);

        return $error === '' ? '' : '<div class="invalid-feedback d-block">' . $error . '</div>';
    }
}

if (! function_exists('form_value')) {
    /** Input lama (bila validasi gagal), lalu data yang diedit, lalu default. Sudah di-escape. */
    function form_value(string $field, ?array $row = null, string $default = ''): string
    {
        return esc((string) old($field, $row[$field] ?? $default, false), 'attr');
    }
}

if (! function_exists('is_selected')) {
    function is_selected(string $field, int|string $option, ?array $row = null, string $default = ''): string
    {
        return (string) old($field, $row[$field] ?? $default, false) === (string) $option ? ' selected' : '';
    }
}

if (! function_exists('post_button')) {
    /** Tombol kecil berupa form POST + CSRF + konfirmasi (untuk hapus, batal, dll.). */
    function post_button(string $url, string $label, string $konfirmasi, string $class = 'btn-outline-danger', string $icon = 'trash'): string
    {
        return '<form action="' . esc(site_url($url), 'attr') . '" method="post" class="d-inline"'
            . ' onsubmit="return confirm(' . esc(json_encode($konfirmasi), 'attr') . ')">'
            . csrf_field()
            . '<button type="submit" class="btn btn-sm ' . $class . '"><i class="bi bi-' . $icon . '"></i> ' . esc($label) . '</button></form>';
    }
}
