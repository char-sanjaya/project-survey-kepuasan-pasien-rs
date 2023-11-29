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
            ],
            [
                'id' => '2',
                'name' => 'Memuaskan',
            ],
            [
                'id' => '3',
                'name' => 'Cukup Memuaskan',
            ],
            [
                'id' => '4',
                'name' => 'Tidak Memuaskan',
            ],
        ];

        Jawaban::insert($jawaban);
    }
}
