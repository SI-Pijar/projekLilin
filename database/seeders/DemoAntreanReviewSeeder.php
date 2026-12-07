<?php

namespace Database\Seeders;

use App\Models\Analisis;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoAntreanReviewSeeder extends Seeder
{
    public function run(): void
    {
        // Data demo hanya dibuat di lingkungan non-produksi oleh DatabaseSeeder.
        $mentor = User::where('role', 'mentor')->where('status', 'aktif')->orderBy('id')->first();
        $members = User::where('role', 'member')->orderBy('id')->get();
        $gambar = Analisis::whereNotNull('gambar')->pluck('gambar')->unique()->values();

        if (! $mentor || $members->isEmpty() || $gambar->isEmpty()) {
            $this->command?->warn('Demo antrean tidak dibuat: akun mentor/member atau gambar contoh belum tersedia.');

            return;
        }

        $sudahAda = Analisis::where('model_ai', 'data-demo-antrean')->count();
        if ($sudahAda >= 100) {
            return;
        }

        $trenList = ['naik', 'datar', 'turun'];
        $rentangList = ['1H', '1D', '1W'];

        for ($i = $sudahAda + 1; $i <= 100; $i++) {
            $tren = $trenList[($i - 1) % count($trenList)];
            $rentang = $rentangList[($i - 1) % count($rentangList)];
            $support = 1400 + ($i * 7);
            $resistance = $support + 60 + (($i % 5) * 10);
            $waktu = now()->subMinutes(100 - $i);

            $hasil = [
                'status' => 'ok',
                'tren' => $tren,
                'support' => ['harga' => $support, 'kekuatan' => $i % 2 ? 'kuat' : 'lemah'],
                'resistance' => ['harga' => $resistance, 'kekuatan' => $i % 3 ? 'kuat' : 'lemah'],
                'pola' => [$tren === 'naik' ? 'higher low' : ($tren === 'turun' ? 'lower high' : 'sideways')],
                'channel' => [
                    'ada' => $tren !== 'datar',
                    'arah' => $tren === 'datar' ? null : $tren,
                    'posisi_harga' => $tren === 'datar' ? null : 'di tengah',
                ],
                'keyakinan' => ['rendah', 'sedang', 'tinggi'][$i % 3],
                'penjelasan' => 'Ini adalah data demonstrasi antrean review nomor '.$i.'. Mentor dapat memeriksa tren, area support, resistance, dan pola chart pada contoh ini.',
                'skenario_naik' => 'Jika harga menembus resistance '.number_format($resistance, 0, ',', '.').', pergerakan naik perlu dikonfirmasi dengan candle berikutnya.',
                'skenario_turun' => 'Jika harga turun menembus support '.number_format($support, 0, ',', '.').', tren perlu dievaluasi kembali.',
                'tidak_terbaca' => 'Data ini dibuat untuk demonstrasi fitur antrean, bukan hasil analisis pasar sungguhan.',
            ];

            $member = $members[($i - 1) % $members->count()];
            $analisis = Analisis::forceCreate([
                'user_id' => $member->id,
                'gambar' => $gambar[($i - 1) % $gambar->count()],
                'kode_saham' => 'D'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'rentang' => $rentang,
                'catatan' => null,
                'tebakan' => [
                    'tren' => $trenList[$i % count($trenList)],
                    'support' => $support - 15,
                    'resistance' => $resistance + 20,
                ],
                'status' => 'selesai',
                'hasil' => $hasil,
                'model_ai' => 'data-demo-antrean',
                'status_review' => 'menunggu',
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);

            Review::forceCreate([
                'analisis_id' => $analisis->id,
                'mentor_id' => $mentor->id,
                'status' => 'menunggu',
                'ditugaskan_pada' => $waktu,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);
        }

        $this->command?->info('100 data demo antrean review berhasil disiapkan.');
    }
}
