<?php

/**
 * Pesan validasi Bahasa Indonesia.
 * Aktif karena app.defaultLocale = id di file .env.
 * Aturan yang tidak ada di sini otomatis memakai pesan bahasa Inggris.
 */
return [
    // Umum
    'noRuleSets'      => 'Tidak ada aturan validasi.',
    'ruleNotFound'    => '"{0}" bukan aturan validasi yang valid.',
    'groupNotFound'   => '"{0}" bukan grup aturan validasi.',
    'groupNotArray'   => 'Grup aturan "{0}" harus berupa array.',
    'invalidTemplate' => '"{0}" bukan template validasi yang valid.',

    // Aturan
    'alpha_numeric'         => '{field} hanya boleh berisi huruf dan angka.',
    'alpha_numeric_space'   => '{field} hanya boleh berisi huruf, angka, dan spasi.',
    'alpha_space'           => '{field} hanya boleh berisi huruf dan spasi.',
    'decimal'               => '{field} harus berupa angka desimal.',
    'differs'               => '{field} harus berbeda dengan {param}.',
    'exact_length'          => '{field} harus tepat {param} karakter.',
    'greater_than'          => '{field} harus lebih besar dari {param}.',
    'greater_than_equal_to' => '{field} minimal {param}.',
    'in_list'               => '{field} harus salah satu dari: {param}.',
    'integer'               => '{field} harus berupa bilangan bulat.',
    'is_natural'            => '{field} harus berupa angka bulat 0 atau lebih.',
    'is_natural_no_zero'    => '{field} harus berupa angka bulat lebih dari 0.',
    'is_not_unique'         => '{field} yang dipilih tidak ditemukan.',
    'is_unique'             => '{field} sudah dipakai.',
    'less_than'             => '{field} harus lebih kecil dari {param}.',
    'less_than_equal_to'    => '{field} maksimal {param}.',
    'matches'               => '{field} tidak sama dengan {param}.',
    'max_length'            => '{field} maksimal {param} karakter.',
    'min_length'            => '{field} minimal {param} karakter.',
    'numeric'               => '{field} hanya boleh berisi angka.',
    'regex_match'           => 'Format {field} tidak sesuai.',
    'required'              => '{field} wajib diisi.',
    'valid_date'            => '{field} harus berupa tanggal/waktu yang valid.',
    'valid_email'           => '{field} harus berupa alamat email yang valid.',

    // File
    'uploaded' => '{field} gagal diupload.',
    'max_size' => 'Ukuran {field} terlalu besar.',
    'is_image' => '{field} harus berupa gambar.',
    'mime_in'  => 'Format {field} tidak didukung.',
    'ext_in'   => 'Ekstensi {field} tidak didukung.',
];
