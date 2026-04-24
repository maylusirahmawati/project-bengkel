<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JenisServisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::insert([
            ['jenis_service' => 'Ganti Oli'],
            ['jenis_service' => 'Servis Mesin'],
            ['jenis_service' => 'Tambal Ban'],
        ]);
    }
}
