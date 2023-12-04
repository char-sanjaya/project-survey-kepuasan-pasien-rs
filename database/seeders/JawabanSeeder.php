<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jawaban;

class JawabanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jawaban = [
            [
                'id' => '1',
                'name' => 'Sangat Memuaskan',
                'icon' => 'bi-emoji-heart-eyes-fill',
            ],
            [
                'id' => '2',
                'name' => 'Memuaskan',
                'icon' => 'bi-emoji-smile-fill',
            ],
            [
                'id' => '3',
                'name' => 'Cukup Memuaskan',
                'icon' => 'bi-emoji-neutral-fill',
            ],
            [
                'id' => '4',
                'name' => 'Tidak Memuaskan',
                'icon' => 'bi-emoji-angry-fill',
            ],
        ];

        Jawaban::insert($jawaban);
    }
}
