<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kelas;
use App\Models\KriteriaPenilaian;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Buat user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sipekul.test',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Penilai',
            'email' => 'penilai@sipekul.test',
            'password' => bcrypt('password'),
            'role' => 'penilai'
        ]);

        User::create([
            'name' => 'Guru',
            'email' => 'guru@sipekul.test',
            'password' => bcrypt('password'),
            'role' => 'guru'
        ]);

        // Buat kelas
        Kelas::factory(10)->create();

        // Buat kriteria penilaian
        $kriteria = [
            ['nama_kriteria' => 'Kebersihan Lantai', 'bobot' => 20],
            ['nama_kriteria' => 'Kerapihan Meja & Kursi', 'bobot' => 15],
            ['nama_kriteria' => 'Kebersihan Papan Tulis', 'bobot' => 10],
            ['nama_kriteria' => 'Kebersihan Jendela', 'bobot' => 15],
            ['nama_kriteria' => 'Penataan Peralatan Kelas', 'bobot' => 10],
            ['nama_kriteria' => 'Kebersihan Tempat Sampah', 'bobot' => 10],
            ['nama_kriteria' => 'Kelengkapan Poster/Hisasan', 'bobot' => 5],
            ['nama_kriteria' => 'Kebersihan WC Kelas', 'bobot' => 15],
        ];

        foreach ($kriteria as $k) {
            KriteriaPenilaian::create($k);
        }
    }
}
