<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->error('Seeder data contoh tidak dijalankan di produksi.');

            return;
        }

        $this->call([
            UserSeeder::class,
            AnalisisSeeder::class,
            DemoAntreanReviewSeeder::class,
            TantanganSeeder::class,
            PembayaranSeeder::class,
        ]);
    }
}
