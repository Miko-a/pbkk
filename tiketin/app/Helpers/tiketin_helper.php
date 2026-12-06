<?php

/**
 * Helper TIKETIN: format tampilan, akses sesi, dan pencatatan aktivitas.
 */

if (! function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('bulan_id')) {
    function bulan_id(int $m): string
    {
        return [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][$m] ?? '';
    }
}

if (! function_exists('tgl')) {
    /** 2026-12-06 -> "6 Desember 2026" */
    function tgl(?string $date, bool $short = false): string
    {
        if (! $date) {
            return '-';
        }
        $t = strtotime($date);
        if ($t === false) {
            return '-';
        }
        $bulan = bulan_id((int) date('n', $t));

        return date('j', $t) . ' ' . ($short ? substr($bulan, 0, 3) : $bulan) . ' ' . date('Y', $t);
    }
}

if (! function_exists('waktu')) {
    /** 2026-12-06 13:05:00 -> "6 Desember 2026, 13:05" */
    function waktu(?string $datetime): string
    {
        if (! $datetime) {
            return '-';
        }

        return tgl($datetime) . ', ' . date('H:i', strtotime($datetime));
    }
}

if (! function_exists('jam')) {
    function jam(?string $time): string
    {
        return $time ? substr($time, 0, 5) : '-';
    }
}

if (! function_exists('status_badge')) {
    /** Badge Bootstrap berwarna untuk status booking/pembayaran/tiket/acara. */
    function status_badge(?string $status): string
    {
        // Varian "soft": latar pucat + teks gelap + titik status (kontras teks tetap > 4.5:1).
        $map = [
            'pending'   => ['warning', 'Menunggu Bayar'],
            'paid'      => ['success', 'Lunas'],
            'expired'   => ['neutral', 'Kedaluwarsa'],
            'cancelled' => ['neutral', 'Dibatalkan'],
            'refunded'  => ['info', 'Dana Dikembalikan'],
            'failed'    => ['danger', 'Gagal'],
            'valid'     => ['success', 'Valid'],
            'used'      => ['primary', 'Sudah Dipakai'],
            'draft'     => ['neutral', 'Draft'],
            'published' => ['success', 'Terbit'],
            'archived'  => ['neutral', 'Diarsipkan'],
            'active'    => ['success', 'Aktif'],
            'inactive'  => ['neutral', 'Nonaktif'],
            'success'   => ['success', 'Berhasil'],
            'rejected'  => ['danger', 'Ditolak'],
        ];
        [$tone, $label] = $map[$status] ?? ['neutral', ucfirst((string) $status)];

        return '<span class="tk-badge is-' . $tone . '">' . esc($label) . '</span>';
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return ['admin' => 'Admin', 'organizer' => 'Organizer', 'officer' => 'Ticket Officer', 'customer' => 'Customer'][$role] ?? '-';
    }
}

if (! function_exists('current_user_id')) {
    function current_user_id(): ?int
    {
        $id = session()->get('user_id');

        return $id ? (int) $id : null;
    }
}

if (! function_exists('current_role')) {
    function current_role(): ?string
    {
        return session()->get('role');
    }
}

if (! function_exists('is_staff')) {
    function is_staff(): bool
    {
        return in_array(current_role(), ['admin', 'organizer', 'officer'], true);
    }
}

if (! function_exists('dashboard_url')) {
    /** Halaman beranda setelah login, sesuai role. */
    function dashboard_url(?string $role = null): string
    {
        return match ($role ?? current_role()) {
            'admin', 'organizer' => site_url('admin/dashboard'),
            'officer'            => site_url('officer/scan'),
            default              => site_url('customer/dashboard'),
        };
    }
}

if (! function_exists('poster_url')) {
    /**
     * URL poster. Jika acara belum punya poster, dibuat ilustrasi otomatis yang unik per acara
     * (stabil: berasal dari $seed, biasanya nama acara). Tanpa $seed dipakai gambar default.
     */
    function poster_url(?string $poster, ?string $seed = null): string
    {
        if ($poster && is_file(FCPATH . 'uploads/posters/' . $poster)) {
            return base_url('uploads/posters/' . $poster);
        }

        return $seed !== null && $seed !== '' ? poster_placeholder($seed) : base_url('assets/img/poster-default.svg');
    }
}

if (! function_exists('barcode_uri')) {
    /**
     * Garis barcode DEKORATIF (data-URI SVG) yang diturunkan dari kode tiket. Hanya hiasan visual:
     * kredensial masuk yang sah adalah QR Code, bukan gambar ini.
     */
    function barcode_uri(string $code): string
    {
        $bits = hash('sha256', $code, true);
        $x    = 0;
        $bars = '';
        for ($i = 0; $i < 32 && $x < 188; $i++) {
            $w = 1 + (ord($bits[$i]) % 4);          // lebar garis 1..4
            $g = 1 + (ord($bits[$i]) >> 4) % 3;      // jarak 1..3
            $bars .= '<rect x="' . $x . '" y="0" width="' . $w . '" height="40"/>';
            $x    += $w + $g;
        }
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $x . ' 40" preserveAspectRatio="none" fill="#14284B">' . $bars . '</svg>';

        return 'data:image/svg+xml,' . rawurlencode($svg);
    }
}

if (! function_exists('poster_placeholder')) {
    /** Ilustrasi SVG deterministik (data-URI) dari sebuah seed: 6 palet x 3 komposisi. */
    function poster_placeholder(string $seed): string
    {
        $palettes = [   // duotone bergaya cetak: [gelap, terang, aksen]
            ['#14284B', '#2E5AA8', '#E9A21A'],  // tinta navy + mustard
            ['#5B1F12', '#C63F22', '#F6E1A6'],  // bata
            ['#1F3A22', '#4C7A3A', '#F2C14E'],  // hijau botol
            ['#3A1D4A', '#7A3FA0', '#F4B6A0'],  // anggur
            ['#0F4A4F', '#2A8C8C', '#F6E1A6'],  // teal
            ['#6B3F0A', '#D98A1D', '#14284B'],  // sepia
        ];
        $h        = crc32(mb_strtolower($seed));
        [$a, $b, $c] = $palettes[$h % count($palettes)];
        $variant  = ($h >> 4) % 3;
        $rot      = -18 + ($h >> 8) % 14;          // sudut tiket -18..-5 derajat
        $dx       = 60 + ($h >> 12) % 120;         // posisi dekorasi bervariasi
        $dy       = 40 + ($h >> 16) % 80;

        $deco = match ($variant) {
            0 => "<circle cx=\"" . (640 + $dx % 80) . "\" cy=\"{$dy}\" r=\"170\" fill=\"{$c}\" opacity=\".32\"/><circle cx=\"90\" cy=\"" . (420 - $dy % 60) . "\" r=\"120\" fill=\"#fff\" opacity=\".10\"/>",
            1 => "<g fill=\"#fff\" opacity=\".09\"><rect x=\"-40\" y=\"60\" width=\"1000\" height=\"46\" transform=\"rotate(-12 400 250)\"/><rect x=\"-40\" y=\"170\" width=\"1000\" height=\"46\" transform=\"rotate(-12 400 250)\"/><rect x=\"-40\" y=\"280\" width=\"1000\" height=\"46\" transform=\"rotate(-12 400 250)\"/></g><circle cx=\"" . (660 + $dx % 60) . "\" cy=\"90\" r=\"110\" fill=\"{$c}\" opacity=\".38\"/>",
            default => "<g fill=\"none\" stroke=\"#fff\" opacity=\".14\" stroke-width=\"3\"><circle cx=\"700\" cy=\"70\" r=\"80\"/><circle cx=\"700\" cy=\"70\" r=\"140\"/><circle cx=\"700\" cy=\"70\" r=\"200\"/></g><circle cx=\"110\" cy=\"430\" r=\"130\" fill=\"{$c}\" opacity=\".30\"/>",
        };

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500">'
            . "<defs><linearGradient id=\"g\" x1=\"0\" y1=\"0\" x2=\"1\" y2=\"1\"><stop offset=\"0\" stop-color=\"{$a}\"/><stop offset=\"1\" stop-color=\"{$b}\"/></linearGradient></defs>"
            . '<rect width="800" height="500" fill="url(#g)"/><defs><pattern id="d" width="12" height="12" patternUnits="userSpaceOnUse"><circle cx="3" cy="3" r="1.5" fill="#FBF3DF" opacity=".16"/></pattern></defs><rect width="800" height="500" fill="url(#d)"/>' . $deco
            . "<g transform=\"translate(400 262) rotate({$rot})\" fill=\"none\" stroke=\"#FBF3DF\" stroke-width=\"9\" stroke-linejoin=\"round\" opacity=\".92\">"
            . '<path d="M-130 -62h260a20 20 0 0 1 20 20v22a28 28 0 0 0 0 56v22a20 20 0 0 1-20 20h-260a20 20 0 0 1-20-20v-22a28 28 0 0 0 0-56v-22a20 20 0 0 1 20-20z"/>'
            . '<path d="M40 -62v144" stroke-dasharray="14 12"/></g></svg>';

        return 'data:image/svg+xml,' . rawurlencode($svg);
    }
}

if (! function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';

        return trim($text, '-') ?: 'acara';
    }
}

if (! function_exists('log_activity')) {
    /** Mencatat aktivitas pengguna ke tabel activity_logs (audit). */
    function log_activity(string $activity, ?string $description = null, ?int $userId = null): void
    {
        try {
            db_connect()->table('activity_logs')->insert([
                'user_id'     => $userId ?? current_user_id(),
                'activity'    => $activity,
                'description' => $description,
                'ip_address'  => service('request')->getIPAddress(),
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mencatat activity log: ' . $e->getMessage());
        }
    }
}

if (! function_exists('layout_for_role')) {
    /** Layout view: staf memakai layout dashboard, customer/tamu memakai layout publik. */
    function layout_for_role(): string
    {
        return is_staff() ? 'layouts/dashboard' : 'layouts/main';
    }
}

if (! function_exists('nav_active')) {
    /** "active" jika URI saat ini diawali salah satu segmen yang diberikan. */
    function nav_active(string ...$prefixes): string
    {
        $path = trim(service('request')->getUri()->getPath(), '/');
        foreach ($prefixes as $p) {
            if ($p === '' ? $path === '' : str_starts_with($path, trim($p, '/'))) {
                return 'active';
            }
        }

        return '';
    }
}
