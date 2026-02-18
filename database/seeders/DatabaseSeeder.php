<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Tim Penilai/OSIS (Aktor sistem Bab 1.1)
        User::factory()->create([
            'name' => 'Tim Penilai OSIS',
            'email' => 'osis@smkn1maja.sch.id',
            'password' => bcrypt('password123'),
        ]);

        // 2. Isi Data Kelas SMKN 1 Maja (Bab 3.5) [cite: 198, 201]
        Kelas::create(['nama_kelas' => 'XII RPL 1', 'wali_kelas' => 'Bpk. Budi']);
        Kelas::create(['nama_kelas' => 'XII RPL 2', 'wali_kelas' => 'Ibu Siti']);
        Kelas::create(['nama_kelas' => 'XII TKJ 1', 'wali_kelas' => 'Bpk. Cecep']);

        // 3. Isi Data Kriteria Penilaian & Bobot (Bab 1.4 & 3.5) [cite: 80, 202]
        Kriteria::create(['nama_kriteria' => 'Kebersihan Lantai', 'bobot' => 25]);
        Kriteria::create(['nama_kriteria' => 'Kerapihan Meja & Kursi', 'bobot' => 25]);
        Kriteria::create(['nama_kriteria' => 'Kebersihan Kaca', 'bobot' => 25]);
        Kriteria::create(['nama_kriteria' => 'Tempat Sampah', 'bobot' => 25]);
    }
}