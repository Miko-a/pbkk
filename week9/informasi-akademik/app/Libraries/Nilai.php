<?php

namespace App\Libraries;

/**
 * Konversi nilai angka ke huruf dan perhitungan IP/IPK.
 */
final class Nilai
{
    /** Batas bawah nilai angka => [huruf, bobot]. Urut dari yang terbesar. */
    public const SKALA = [
        86 => ['A', 4.0],
        76 => ['AB', 3.5],
        66 => ['B', 3.0],
        61 => ['BC', 2.5],
        56 => ['C', 2.0],
        41 => ['D', 1.0],
        0  => ['E', 0.0],
    ];

    public static function huruf(float $angka): string
    {
        foreach (self::SKALA as $batas => [$huruf]) {
            if ($angka >= $batas) {
                return $huruf;
            }
        }

        return 'E';
    }

    public static function bobot(string $huruf): float
    {
        foreach (self::SKALA as [$h, $bobot]) {
            if ($h === $huruf) {
                return $bobot;
            }
        }

        return 0.0;
    }

    /**
     * Hitung IP dari baris yang punya kolom "sks" dan "nilai_huruf".
     * Mata kuliah yang belum dinilai diabaikan.
     *
     * @return array{ip: float, sks: int}
     */
    public static function ip(array $rows): array
    {
        $totalSks   = 0;
        $totalMutu  = 0.0;

        foreach ($rows as $row) {
            if (($row['nilai_huruf'] ?? null) === null) {
                continue;
            }
            $totalSks  += (int) $row['sks'];
            $totalMutu += (int) $row['sks'] * self::bobot($row['nilai_huruf']);
        }

        return [
            'ip'  => $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0.0,
            'sks' => $totalSks,
        ];
    }
}
