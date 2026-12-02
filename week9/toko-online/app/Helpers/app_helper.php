<?php

/**
 * Helper kecil yang dipakai di banyak view.
 */

use App\Models\OrderModel;

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('product_image')) {
    /** URL gambar produk, atau gambar default bila kosong. */
    function product_image(?string $image): string
    {
        return base_url('uploads/products/' . rawurlencode($image ?: 'default.svg'));
    }
}

if (! function_exists('product_card')) {
    /** Kartu produk untuk grid katalog. $p berasal dari ProductModel::withCategory(). */
    function product_card(array $p): string
    {
        $url   = site_url('produk/' . $p['slug']);
        $habis = (int) $p['stock'] === 0;
        $stok  = $habis
            ? '<span class="badge badge-secondary">Stok habis</span>'
            : ((int) $p['stock'] <= 5 ? '<span class="badge badge-warning">Sisa ' . (int) $p['stock'] . '</span>' : '');

        return '<div class="card h-100 shadow-sm product-card' . ($habis ? ' habis' : '') . '">'
            . '<a href="' . $url . '"><img src="' . product_image($p['image']) . '" class="card-img-top" alt="' . esc($p['name'], 'attr') . '" loading="lazy"></a>'
            . '<div class="card-body d-flex flex-column p-3">'
            . '<small class="text-muted">' . esc($p['category_name']) . '</small>'
            . '<a href="' . $url . '" class="stretched-link text-dark font-weight-bold mb-1">' . esc($p['name']) . '</a>'
            . '<div class="mt-auto d-flex justify-content-between align-items-center">'
            . '<span class="text-primary font-weight-bold">' . rupiah($p['price']) . '</span>' . $stok
            . '</div></div></div>';
    }
}

if (! function_exists('cart_count')) {
    /** Jumlah barang di keranjang (untuk badge di navbar). */
    function cart_count(): int
    {
        return array_sum((array) session('cart'));
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        [$label, $warna] = OrderModel::STATUS[$status] ?? [$status, 'secondary'];

        return '<span class="badge badge-' . $warna . '">' . esc($label) . '</span>';
    }
}

if (! function_exists('tanggal')) {
    /** "2026-12-02 10:15:00" -> "2 Des 2026 10:15" */
    function tanggal(?string $datetime): string
    {
        if ($datetime === null) {
            return '-';
        }
        $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t     = strtotime($datetime);

        return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y H:i', $t);
    }
}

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

if (! function_exists('delete_button')) {
    /** Tombol hapus kecil berupa form POST + CSRF + konfirmasi. */
    function delete_button(string $url, string $konfirmasi, string $label = 'Hapus'): string
    {
        return '<form action="' . esc(site_url($url), 'attr') . '" method="post" class="d-inline"'
            . ' onsubmit="return confirm(' . esc(json_encode($konfirmasi), 'attr') . ')">'
            . csrf_field()
            . '<button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> ' . esc($label) . '</button></form>';
    }
}
