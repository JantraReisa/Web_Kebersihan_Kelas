<?php

namespace Database\Factories;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    protected $model = Kelas::class; // <-- PASTIKAN INI BENAR

    public function definition(): array
    {
        $jurusan = ['RPL', 'TKJ', 'MM', 'AKL', 'OTKP', 'TB', 'TBSM'];

        return [
            'nama_kelas' => 'Kelas ' . $this->faker->randomElement(['X', 'XI', 'XII']) . ' ' .
                           $this->faker->randomElement($jurusan) . ' ' .
                           $this->faker->numberBetween(1, 4),
            'jurusan' => $this->faker->randomElement($jurusan),
            'tahun_ajaran' => '2024/2025',
        ];
    }
}
