<?php

namespace App\Controllers;

class Home extends BaseController
{
    /**
     * PBKK 2-1: welcome message sesuai biodata (lihat app/Config/Biodata.php).
     */
    public function index(): string
    {
        return view('welcome_message', [
            'title'   => 'Selamat Datang',
            'biodata' => config('Biodata'),
        ]);
    }
}
