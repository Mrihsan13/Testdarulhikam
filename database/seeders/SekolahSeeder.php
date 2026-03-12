<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sekolah;


class SekolahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sekolah::create([
            'yayasan_id' => 1,
            'nama_sekolah' => 'SD 1',
            'alamat' => 'Jl. Test no.2',
            'no_telp' => '12345678',
        ]);
    }
}
