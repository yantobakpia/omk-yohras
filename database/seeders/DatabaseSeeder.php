<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Data contoh hanya dimuat di luar lingkungan produksi.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('Seeder data contoh dilewati pada lingkungan produksi.');

            return;
        }

        $this->call(DemoSeeder::class);
    }
}
