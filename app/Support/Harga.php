<?php

namespace App\Support;

class Harga
{
    public static function urai(mixed $nilai): ?float
    {
        if (is_int($nilai) || is_float($nilai)) {
            return (float) $nilai;
        }
        if (! is_string($nilai)) {
            return null;
        }

        $nilai = preg_replace('/[^0-9.,]/', '', $nilai);
        if (str_contains($nilai, '.') && str_contains($nilai, ',')) {
            // Ada titik dan koma: yang muncul terakhir adalah desimal (4.115,5 atau 4,115.5).
            $desimal = strrpos($nilai, ',') > strrpos($nilai, '.') ? ',' : '.';
            $nilai = str_replace([$desimal === ',' ? '.' : ',', $desimal], ['', '.'], $nilai);
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $nilai) || str_contains($nilai, ',')) {
            $nilai = str_replace(['.', ','], ['', '.'], $nilai);
        }

        return is_numeric($nilai) ? (float) $nilai : null;
    }

    public static function rupiah(int|float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }

    public static function paket(int $bulan): int
    {
        return $bulan * (int) config('lilin.harga_per_bulan');
    }

    public static function rekeningSiap(): bool
    {
        $r = config('lilin.rekening');

        return filled($r['bank'] ?? null) && filled($r['nomor'] ?? null) && filled($r['nama'] ?? null);
    }
}
