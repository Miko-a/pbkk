<?php

namespace App\Controllers;

/**
 * PBKK 2-2: controller baru yang dipanggil lewat router /about dan /contact.
 */
class Page extends BaseController
{
    public function about(): string
    {
        return view('page/about', [
            'title'   => 'Tentang',
            'biodata' => config('Biodata'),
        ]);
    }

    public function contact(): string
    {
        return view('page/contact', [
            'title'   => 'Kontak',
            'biodata' => config('Biodata'),
        ]);
    }
}
