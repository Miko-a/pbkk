<?php

namespace App\Libraries;

/**
 * Ilustrasi vektor untuk produk contoh (dipakai seeder), bergaya datar dengan palet toko.
 * Kanvas 800 x 1000; objek digambar di area tengah supaya tetap utuh saat dipotong persegi.
 */
class ProductArt
{
    private const INK    = '#2E2016';
    private const BROWN  = '#664930';
    private const MOCHA  = '#997E67';
    private const GREIGE = '#CCBEB1';
    private const CREAM  = '#FFF2E6';
    private const PEACH  = '#FFDBBB';
    private const CLAY   = '#B5714B';
    private const SAGE   = '#8C9979';

    /** [slug => [warna latar, warna lengkung]] */
    private const BACKDROPS = [
        'earphone-bluetooth-tws'    => ['#E3D3C4', '#EFE3D7'],
        'mouse-wireless-ergonomis'  => ['#F3DDC8', '#FAEBDD'],
        'keyboard-mekanikal-87-key' => ['#D8C6B5', '#E6D9CC'],
        'power-bank-10000-mah'      => ['#EBDDCE', '#F6EDE3'],
        'kaos-polos-katun-combed'   => ['#E9D2BC', '#F5E5D5'],
        'kemeja-flanel-kotak'       => ['#DDD0C2', '#EBE2D8'],
        'tas-ransel-laptop-15-inci' => ['#F4E0CB', '#FBEEDF'],
        'topi-baseball-polos'       => ['#D5C4B3', '#E5D8CB'],
        'set-pisau-dapur-stainless' => ['#E6D6C6', '#F2E8DD'],
        'wajan-anti-lengket-26-cm'  => ['#F1DAC3', '#F9E9D9'],
        'botol-minum-termos-500-ml' => ['#DCD3C6', '#EAE4DA'],
        'lampu-meja-led'            => ['#C9B8A6', '#D9CCBD'],
        'matras-yoga-6-mm'          => ['#E8DDCD', '#F3ECE0'],
        'dumbel-set-2-x-3-kg'       => ['#EFD8C2', '#F8E8D8'],
        'bola-sepak-ukuran-5'       => ['#D6D2C2', '#E6E3D8'],
        'tali-skipping-digital'     => ['#E5D0BC', '#F1E2D3'],
        'buku-catatan-a5-dotted'    => ['#F2E1CF', '#FAEFE3'],
        'set-pulpen-gel-12-warna'   => ['#DECFC0', '#ECE2D7'],
        'novel-fiksi-petualangan'   => ['#E1CDB9', '#EEDFD0'],
        'planner-mingguan-2027'     => ['#D9CABB', '#E8DED3'],
    ];

    public static function svg(string $slug, string $title): string
    {
        [$bg, $arch] = self::BACKDROPS[$slug] ?? ['#E3D6C8', '#EFE6DC'];
        [$bg, $arch] = [self::soften($bg), self::soften($arch)];
        $method      = 'art' . str_replace(' ', '', ucwords(str_replace('-', ' ', $slug)));
        $art         = method_exists(self::class, $method) ? self::$method() : self::artDefault();
        $title       = htmlspecialchars($title, ENT_XML1);

        return '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="1000" viewBox="0 0 800 1000">'
            . '<title>' . $title . '</title>'
            . '<defs><radialGradient id="s" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#2E2016" stop-opacity=".28"/><stop offset="1" stop-color="#2E2016" stop-opacity="0"/></radialGradient></defs>'
            . '<rect width="800" height="1000" fill="' . $bg . '"/>'
            . '<path d="M130 1000V450a270 270 0 0 1 540 0v550z" fill="' . $arch . '"/>'
            . '<rect y="780" width="800" height="220" fill="#2E2016" opacity=".045"/>'
            . '<ellipse cx="400" cy="790" rx="230" ry="34" fill="url(#s)"/>'
            . $art
            . '</svg>';
    }

    /** Campur warna latar dengan krem netral supaya tidak terlalu pekat. */
    private static function soften(string $hex, float $amount = 0.55): string
    {
        $base  = [0xEF, 0xEB, 0xE7];
        $mixed = array_map(
            static fn (int $c, int $b): int => (int) round($c * (1 - $amount) + $b * $amount),
            array_map('hexdec', str_split(ltrim($hex, '#'), 2)),
            $base,
        );

        return vsprintf('#%02X%02X%02X', $mixed);
    }

    // ------------------------------------------------------------------
    // Bentuk dasar
    // ------------------------------------------------------------------

    private static function rect(float $x, float $y, float $w, float $h, float $r, string $fill, string $extra = ''): string
    {
        return "<rect x=\"{$x}\" y=\"{$y}\" width=\"{$w}\" height=\"{$h}\" rx=\"{$r}\" fill=\"{$fill}\" {$extra}/>";
    }

    private static function circle(float $x, float $y, float $r, string $fill, string $extra = ''): string
    {
        return "<circle cx=\"{$x}\" cy=\"{$y}\" r=\"{$r}\" fill=\"{$fill}\" {$extra}/>";
    }

    private static function path(string $d, string $fill, string $extra = ''): string
    {
        return "<path d=\"{$d}\" fill=\"{$fill}\" {$extra}/>";
    }

    private static function line(string $d, string $color, float $width, string $extra = ''): string
    {
        return "<path d=\"{$d}\" fill=\"none\" stroke=\"{$color}\" stroke-width=\"{$width}\" stroke-linecap=\"round\" stroke-linejoin=\"round\" {$extra}/>";
    }

    // ------------------------------------------------------------------
    // Elektronik
    // ------------------------------------------------------------------

    private static function artEarphoneBluetoothTws(): string
    {
        $bud = static fn (float $x, float $tilt): string => "<g transform=\"rotate({$tilt} {$x} 390)\">"
            . self::rect($x - 22, 380, 44, 170, 22, self::CREAM)
            . self::circle($x, 360, 68, self::CREAM)
            . self::circle($x, 360, 36, self::GREIGE)
            . self::rect($x - 22, 515, 44, 26, 12, self::MOCHA)
            . '</g>';

        return $bud(305, -14) . $bud(495, 14)
            . self::rect(220, 560, 360, 225, 100, self::BROWN)
            . self::rect(220, 560, 360, 80, 40, self::INK, 'opacity=".25"')
            . self::line('M250 650h300', self::PEACH, 5, 'opacity=".6"')
            . self::circle(400, 705, 10, self::PEACH);
    }

    private static function artMouseWirelessErgonomis(): string
    {
        return self::path('M400 245c130 0 190 110 190 270 0 170-80 270-190 270s-190-100-190-270c0-160 60-270 190-270z', self::BROWN)
            . self::path('M400 245c-130 0-190 110-190 270 0 30 3 55 8 80 40-190 100-300 182-350z', self::CREAM, 'opacity=".14"')
            . self::line('M400 250v215M214 480c60 25 312 25 372 0', self::INK, 6, 'opacity=".45"')
            . self::rect(376, 305, 48, 112, 24, self::PEACH)
            . self::line('M382 340h36M382 362h36M382 384h36', self::BROWN, 5)
            . self::circle(400, 640, 14, self::GREIGE);
    }

    private static function artKeyboardMekanikal87Key(): string
    {
        $keys = '';
        foreach ([[11, 0], [11, 14], [10, 26], [9, 40]] as $row => [$count, $shift]) {
            for ($i = 0; $i < $count; $i++) {
                $accent = ($row === 0 && $i === 0) || ($row === 2 && $i === $count - 1);
                $x      = 152 + $shift + $i * 45;
                $y      = 435 + $row * 62;
                $keys .= self::rect($x, $y + 8, 37, 46, 8, self::INK, 'opacity=".35"')
                    . self::rect($x, $y, 37, 46, 8, $accent ? self::CLAY : self::CREAM);
            }
        }
        $keys .= self::rect(262, 683, 220, 46, 8, self::PEACH) . self::rect(172, 683, 74, 46, 8, self::GREIGE) . self::rect(498, 683, 130, 46, 8, self::GREIGE);

        return '<g transform="rotate(-7 400 560)">'
            . self::rect(122, 400, 556, 368, 34, self::INK)
            . self::rect(122, 400, 556, 350, 34, self::BROWN)
            . $keys . '</g>'
            . self::line('M400 385c0-70 90-60 90-140', self::INK, 9);
    }

    private static function artPowerBank10000Mah(): string
    {
        $dots = '';
        foreach ([0, 1, 2, 3] as $i) {
            $dots .= self::circle(352 + $i * 32, 660, 9, $i < 3 ? self::PEACH : self::MOCHA);
        }

        return self::line('M455 300c0-110 160-90 160 40v190c0 90 60 100 70 150', self::MOCHA, 14)
            . self::rect(250, 290, 300, 495, 46, self::INK)
            . self::rect(250, 290, 284, 495, 46, self::BROWN)
            . self::rect(426, 270, 58, 44, 8, self::GREIGE)
            . self::rect(300, 288, 62, 16, 8, self::INK, 'opacity=".5"')
            . self::path('M410 420l-62 100h45l-17 82 76-112h-47z', self::PEACH)
            . $dots
            . self::line('M286 340v380', self::CREAM, 10, 'opacity=".16"');
    }

    // ------------------------------------------------------------------
    // Fashion
    // ------------------------------------------------------------------

    private static function artKaosPolosKatunCombed(): string
    {
        $shirt = 'M295 280c30 55 180 55 210 0l130 55 55 150-100 42-20-45v278c-100 24-240 24-340 0V482l-20 45-100-42 55-150z';

        return self::path($shirt, self::CLAY)
            . self::path('M295 280c30 55 180 55 210 0l-22-8c-30 40-136 40-166 0z', self::INK, 'opacity=".3"')
            . self::line('M295 280c30 55 180 55 210 0', self::PEACH, 10)
            . self::line('M230 482V380M570 482V380', self::INK, 4, 'opacity=".25"')
            . self::line('M236 726c100 20 228 20 328 0M118 455l96 40M682 455l-96 40', self::PEACH, 4, 'opacity=".55" stroke-dasharray="10 10"');
    }

    private static function artKemejaFlanelKotak(): string
    {
        $shirt = 'M315 260h170l120 55 75 330-85 20-45-210v320c-90 20-210 20-300 0V455l-45 210-85-20 75-330z';
        $plaid = '';
        for ($x = 150; $x <= 690; $x += 70) {
            $plaid .= self::rect($x, 240, 26, 560, 0, self::INK, 'opacity=".22"') . self::rect($x + 40, 240, 6, 560, 0, self::PEACH, 'opacity=".45"');
        }
        for ($y = 300; $y <= 790; $y += 70) {
            $plaid .= self::rect(100, $y, 620, 26, 0, self::INK, 'opacity=".22"') . self::rect(100, $y + 40, 620, 6, 0, self::PEACH, 'opacity=".45"');
        }
        $buttons = '';
        foreach ([390, 465, 540, 615, 690] as $y) {
            $buttons .= self::circle(400, $y, 9, self::CREAM);
        }

        return '<clipPath id="c"><path d="' . $shirt . '"/></clipPath>'
            . self::path($shirt, self::CLAY) . '<g clip-path="url(#c)">' . $plaid . '</g>'
            . self::rect(378, 330, 44, 445, 0, self::BROWN)
            . self::path('M315 260l85 70-55 55-62-100zM485 260l-85 70 55 55 62-100z', self::BROWN)
            . $buttons;
    }

    private static function artTasRanselLaptop15Inci(): string
    {
        return self::line('M335 305c0-100 130-100 130 0', self::INK, 26)
            . self::rect(175, 430, 80, 270, 36, self::MOCHA) . self::rect(545, 430, 80, 270, 36, self::MOCHA)
            . self::rect(220, 280, 360, 505, 120, self::BROWN)
            . self::path('M220 460c90 45 270 45 360 0v-60c0-80-60-120-180-120s-180 40-180 120z', self::INK, 'opacity=".18"')
            . self::rect(265, 540, 270, 200, 50, self::MOCHA)
            . self::line('M290 585h220', self::INK, 8)
            . self::rect(470, 585, 16, 52, 8, self::PEACH)
            . self::rect(370, 655, 60, 34, 8, self::PEACH)
            . self::line('M285 385c60 26 170 26 230 0', self::PEACH, 6, 'stroke-dasharray="14 12"');
    }

    private static function artTopiBaseballPolos(): string
    {
        return self::path('M185 615c0-185 95-305 235-305s220 115 225 290c-140-45-320-40-460 15z', self::BROWN)
            . self::path('M185 615c0-185 95-305 235-305-90 55-135 160-140 285z', self::CREAM, 'opacity=".12"')
            . self::line('M420 315c-60 70-85 165-85 262M420 315c75 60 112 160 115 258', self::PEACH, 4, 'opacity=".5"')
            . self::circle(420, 308, 22, self::INK)
            . self::circle(330, 430, 9, self::INK, 'opacity=".5"') . self::circle(510, 428, 9, self::INK, 'opacity=".5"')
            . self::path('M185 615c140-55 320-60 460-15 55 18 100 50 90 85-8 28-45 25-90 12-130-38-290-30-430 5-40 10-55-60-30-87z', self::MOCHA)
            . self::line('M215 662c130-35 300-40 450-5', self::INK, 4, 'opacity=".3"');
    }

    // ------------------------------------------------------------------
    // Rumah tangga
    // ------------------------------------------------------------------

    private static function artSetPisauDapurStainless(): string
    {
        $handles = '';
        foreach ([[262, 330, 175], [322, 285, 205], [382, 250, 230], [442, 290, 200], [502, 345, 165]] as $i => [$x, $y, $h]) {
            $handles .= self::rect($x + 8, $y + $h - 10, 20, 70, 3, '#D9D6D0')
                . self::rect($x, $y, 38, $h, 17, $i % 2 === 0 ? self::INK : '#45311F')
                . self::circle($x + 19, $y + 45, 6, self::GREIGE) . self::circle($x + 19, $y + 105, 6, self::GREIGE);
        }

        return $handles
            . self::path('M225 535h350l-30 250H255z', self::CLAY)
            . self::rect(215, 515, 370, 46, 14, self::BROWN)
            . self::line('M280 605l18 140M335 605l10 140M390 605v140', self::INK, 5, 'opacity=".2"')
            . self::rect(430, 650, 90, 46, 10, self::PEACH);
    }

    private static function artWajanAntiLengket26Cm(): string
    {
        return '<g transform="rotate(-28 400 520)">'
            . self::rect(540, 495, 240, 56, 28, self::BROWN)
            . self::circle(745, 523, 12, self::PEACH)
            . self::rect(515, 505, 50, 36, 6, '#C8C2BA')
            . '</g>'
            . self::circle(340, 560, 222, self::INK)
            . self::circle(340, 548, 205, '#4A3B30')
            . self::circle(340, 548, 170, '#3A2D23')
            . self::line('M215 495c25-60 90-98 150-94', self::CREAM, 14, 'opacity=".18"')
            . self::path('M330 505c55-20 115 12 105 62-8 40-45 32-70 55-35 30-98 12-100-32-2-48 20-70 65-85z', self::CREAM)
            . self::circle(352, 562, 36, '#E5A24A');
    }

    private static function artBotolMinumTermos500Ml(): string
    {
        return self::rect(350, 228, 100, 78, 18, self::INK)
            . self::line('M452 250c55 0 62 55 18 70', self::INK, 15)
            . self::rect(362, 300, 76, 40, 6, '#CFC8BF')
            . self::path('M362 335h76c0 35 65 45 65 100v300c0 30-20 50-50 50H347c-30 0-50-20-50-50V435c0-55 65-65 65-100z', self::SAGE)
            . self::rect(297, 520, 206, 150, 0, self::CREAM)
            . self::line('M340 575h120M360 612h80', self::BROWN, 9)
            . self::line('M325 435v300', self::CREAM, 14, 'opacity=".3"');
    }

    private static function artLampuMejaLed(): string
    {
        return self::path('M430 375L300 780h330L545 330z', '#FFE9B8', 'opacity=".55"')
            . self::rect(185, 745, 220, 44, 22, self::INK)
            . self::line('M295 748l-72-218 215-215', self::BROWN, 24)
            . self::circle(223, 530, 24, self::MOCHA) . self::circle(295, 745, 20, self::MOCHA)
            . self::path('M405 305c30-75 135-95 190-40l25 90-185 85z', self::CLAY)
            . self::path('M435 440l185-85c-20 55-130 105-185 85z', '#FFE9B8')
            . self::circle(438, 315, 24, self::MOCHA);
    }

    // ------------------------------------------------------------------
    // Olahraga
    // ------------------------------------------------------------------

    private static function artMatrasYoga6Mm(): string
    {
        return '<g transform="rotate(-18 400 540)">'
            . self::rect(170, 430, 450, 220, 40, self::SAGE)
            . self::rect(170, 590, 450, 60, 30, self::INK, 'opacity=".16"')
            . '<ellipse cx="610" cy="540" rx="68" ry="110" fill="#A9B596"/>'
            . self::line('M610 540c0-18 28-16 28 8 0 40-62 44-62-8 0-70 102-74 90 8', self::BROWN, 7)
            . self::rect(285, 424, 38, 232, 10, self::BROWN) . self::rect(450, 424, 38, 232, 10, self::BROWN)
            . self::line('M300 430c20-110 150-110 169 0', self::BROWN, 14)
            . '</g>';
    }

    private static function artDumbelSet2X3Kg(): string
    {
        $bell = static fn (float $x, float $y, string $c): string => self::rect($x + 80, $y + 58, 170, 36, 10, '#CFC8BF')
            . self::rect($x + 40, $y + 15, 54, 122, 20, self::INK, 'opacity=".75"')
            . self::rect($x + 236, $y + 15, 54, 122, 20, self::INK, 'opacity=".75"')
            . self::rect($x - 12, $y, 64, 152, 28, $c) . self::rect($x + 278, $y, 64, 152, 28, $c)
            . self::line('M' . ($x + 130) . ' ' . ($y + 64) . 'v24M' . ($x + 165) . ' ' . ($y + 64) . 'v24M' . ($x + 200) . ' ' . ($y + 64) . 'v24', self::MOCHA, 5);

        return '<g transform="rotate(-12 400 420)">' . $bell(190, 335, self::BROWN) . '</g>' . $bell(285, 605, self::CLAY);
    }

    private static function artBolaSepakUkuran5(): string
    {
        return self::circle(400, 545, 240, self::CREAM)
            . self::path('M400 462l80 58-31 94h-98l-31-94z', self::BROWN)
            . self::line('M400 462V345M480 520l108-38M449 614l68 94M351 614l-68 94M320 520l-108-38', self::BROWN, 8)
            . self::path('M335 314l65 31 65-31c-42-12-88-12-130 0zM588 482l52-48c20 38 29 80 27 122zM517 708l72-6c-28 34-66 58-108 72zM283 708l-72-6c28 34 66 58 108 72zM212 482l-52-48c-20 38-29 80-27 122z', self::BROWN, 'transform="translate(40 55) scale(.9)"')
            . self::path('M400 305a240 240 0 0 1 0 480c110-50 160-140 160-240S510 355 400 305z', self::INK, 'opacity=".1"');
    }

    private static function artTaliSkippingDigital(): string
    {
        $handle = static fn (float $x, float $tilt): string => "<g transform=\"rotate({$tilt} {$x} 400)\">"
            . self::rect($x - 34, 270, 68, 260, 32, self::CLAY)
            . self::rect($x - 34, 320, 68, 130, 0, self::INK, 'opacity=".22"')
            . self::rect($x - 22, 515, 44, 36, 8, self::INK)
            . '</g>';

        return self::line('M262 540c-110 190 20 270 140 240s200-200 -10-190-80 220 70 195 150-130 76-245', self::BROWN, 13)
            . $handle(285, 16) . $handle(515, -16)
            . '<g transform="rotate(16 285 400)">' . self::rect(262, 292, 46, 56, 8, self::CREAM) . self::line('M272 310h26M272 328h18', self::BROWN, 6) . '</g>';
    }

    // ------------------------------------------------------------------
    // Buku & alat tulis
    // ------------------------------------------------------------------

    private static function artBukuCatatanA5Dotted(): string
    {
        $dots = '';
        for ($x = 330; $x <= 480; $x += 50) {
            for ($y = 590; $y <= 690; $y += 50) {
                $dots .= self::circle($x, $y, 5, self::PEACH, 'opacity=".55"');
            }
        }

        return '<g transform="rotate(-8 400 530)">'
            . self::rect(262, 292, 320, 465, 26, self::CREAM)
            . self::rect(238, 275, 320, 465, 26, self::BROWN)
            . self::rect(238, 275, 46, 465, 20, self::INK, 'opacity=".28"')
            . self::rect(325, 345, 170, 86, 12, self::PEACH)
            . self::line('M350 378h120M365 404h90', self::BROWN, 8)
            . $dots
            . self::rect(505, 272, 20, 472, 4, self::INK)
            . self::path('M345 740h34v78l-17-18-17 18z', self::CLAY)
            . '</g>';
    }

    private static function artSetPulpenGel12Warna(): string
    {
        $pens = '';
        foreach (['#664930', self::CLAY, '#E5A24A', self::SAGE, '#5E7480', '#9B1F2E', self::MOCHA] as $i => $c) {
            $x = 232 + $i * 49;
            $y = 300 + abs(3 - $i) * 28;
            $pens .= self::path("M{$x} {$y}l19-52 19 52z", self::INK)
                . self::rect($x, $y, 38, 320, 8, $c)
                . self::rect($x + 7, $y + 25, 7, 210, 3, self::CREAM, 'opacity=".35"');
        }

        return $pens
            . self::rect(205, 545, 390, 240, 30, self::GREIGE)
            . self::rect(205, 545, 390, 52, 26, self::CREAM)
            . self::rect(300, 645, 200, 78, 12, self::CREAM)
            . self::line('M335 673h130M360 698h80', self::BROWN, 8);
    }

    private static function artNovelFiksiPetualangan(): string
    {
        return '<g transform="rotate(5 400 530)">'
            . self::rect(268, 268, 308, 490, 14, self::CREAM)
            . self::rect(238, 258, 314, 500, 14, self::INK)
            . self::rect(262, 284, 266, 448, 6, '#7A8E8B')
            . self::circle(450, 405, 46, self::PEACH)
            . self::path('M262 640l85-150 55 82 52-62 74 130z', self::BROWN)
            . self::path('M347 490l-26 46 28-12 16 18 10-12z', self::CREAM)
            . self::path('M262 630c60-30 110 25 170 0 40-16 70-8 96 4v98H262z', '#4F6664')
            . self::line('M300 680c25-14 45 14 70 0M410 700c25-14 45 14 70 0', self::CREAM, 6, 'opacity=".6"')
            . self::line('M300 324h190M340 356h110', self::CREAM, 11)
            . '</g>';
    }

    private static function artPlannerMingguan2027(): string
    {
        $rings = '';
        for ($x = 270; $x <= 530; $x += 52) {
            $rings .= self::line("M{$x} 335v-58a14 14 0 0 1 28 0v20", self::INK, 9);
        }
        $cells = '';
        for ($r = 0; $r < 3; $r++) {
            for ($c = 0; $c < 5; $c++) {
                $cells .= self::rect(256 + $c * 60, 535 + $r * 66, 46, 46, 8, ($r === 1 && $c === 2) ? self::CLAY : self::GREIGE);
            }
        }

        return self::rect(215, 315, 370, 470, 26, self::CREAM)
            . self::path('M215 341c0-14 12-26 26-26h318c14 0 26 12 26 26v145H215z', self::BROWN)
            . '<text x="400" y="450" font-family="Georgia, serif" font-size="84" font-weight="700" fill="#FFDBBB" text-anchor="middle">2027</text>'
            . $cells . $rings;
    }

    private static function artDefault(): string
    {
        return self::line('M320 420c0-130 160-130 160 0', self::BROWN, 22)
            . self::path('M240 400h320l32 385H208z', self::MOCHA)
            . self::path('M400 530c25-40 90-20 75 30-12 40-75 82-75 82s-63-42-75-82c-15-50 50-70 75-30z', self::PEACH);
    }
}
