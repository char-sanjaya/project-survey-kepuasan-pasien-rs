<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Bagian;

class BagianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bagian = [
            [
                'name' => 'Pendaftaran',
                'role' => 'admin-pendaftaran'

            ],
            [
                'name' => 'Farmasi',
                'role' => 'admin-farmasi'
            ],
            [
                'name' => 'Poli',
                'role' => 'admin-poli'
            ],
            [
                'name' => 'Kasir',
                'role' => 'admin-kasir'
            ],
            [
                'name' => 'IGD Laboratorium',
                'role' => 'admin-igd-lab'
            ],
            [
                'name' => 'Ruangan',
                'role' => 'admin-ruangan'
            ],

        ];

        Bagian::insert($bagian);
    }
}
