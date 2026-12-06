<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

/** Pembungkus dompdf. Gambar hanya boleh berupa data-URI (tanpa akses remote). */
class PdfService
{
    public function render(string $html, string $paper = 'A4', string $orientation = 'portrait'): string
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('chroot', [ROOTPATH . 'public']);

        $pdf = new Dompdf($options);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper($paper, $orientation);
        $pdf->render();

        return $pdf->output();
    }
}
