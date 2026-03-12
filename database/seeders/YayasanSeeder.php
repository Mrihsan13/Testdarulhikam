<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Yayasan;


class YayasanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Yayasan::create([
            'nama_yayasan' => 'Yayasan Test 1',
            'alamat' => 'Jl. Test no.1',
            'no_telp' => '1234567',
        ]);
    }
}
