<?php

/**
 * Helper kecil yang dipakai di banyak view.
 */

if (! function_exists('invalid_class')) {
    /** Mengembalikan " is-invalid" bila field gagal validasi. */
    function invalid_class(string $field): string
    {
        return validation_show_error($field) !== '' ? ' is-invalid' : '';
    }
}

if (! function_exists('field_error')) {
    /** Pesan error validasi untuk satu field, siap ditaruh di bawah input. */
    function field_error(string $field): string
    {
        $error = validation_show_error($field);

        return $error === '' ? '' : '<div class="invalid-feedback d-block">' . $error . '</div>';
    }
}

if (! function_exists('form_value')) {
    /**
     * Nilai input form: input lama (bila validasi gagal), lalu data yang diedit, lalu default.
     * Sudah di-escape untuk atribut HTML.
     */
    function form_value(string $field, ?array $row = null, string $default = ''): string
    {
        return esc((string) old($field, $row[$field] ?? $default, false), 'attr');
    }
}

if (! function_exists('is_selected')) {
    /** " selected" bila opsi ini yang sedang dipilih. */
    function is_selected(string $field, int|string $option, ?array $row = null, string $default = ''): string
    {
        return (string) old($field, $row[$field] ?? $default, false) === (string) $option ? ' selected' : '';
    }
}

if (! function_exists('periode_aktif')) {
    function periode_aktif(): string
    {
        $config = config('Akademik');

        return $config->semester . ' ' . $config->tahunAjaran;
    }
}

if (! function_exists('jam')) {
    /** "08:00:00" -> "08:00" */
    function jam(?string $time): string
    {
        return $time === null ? '' : substr($time, 0, 5);
    }
}

if (! function_exists('delete_button')) {
    /** Tombol hapus kecil berupa form POST + CSRF + konfirmasi. */
    function delete_button(string $url, string $konfirmasi, string $label = 'Hapus'): string
    {
        return '<form action="' . esc(site_url($url), 'attr') . '" method="post" class="d-inline"'
            . ' onsubmit="return confirm(' . esc(json_encode($konfirmasi), 'attr') . ')">'
            . csrf_field()
            . '<button type="submit" class="btn btn-sm btn-danger" title="' . esc($label, 'attr') . '">'
            . '<i class="fas fa-trash"></i> ' . esc($label) . '</button></form>';
    }
}

if (! function_exists('badge_nilai')) {
    function badge_nilai(?string $huruf): string
    {
        if ($huruf === null) {
            return '<span class="badge badge-light">Belum ada</span>';
        }

        $warna = match ($huruf) {
            'A', 'AB' => 'success',
            'B', 'BC' => 'primary',
            'C'       => 'warning',
            default   => 'danger',
        };

        return '<span class="badge badge-' . $warna . '">' . esc($huruf) . '</span>';
    }
}
