<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = [
            [
                'name' => 'Admin Pendaftaran',
                'email' => 'pendaftaran@rsqadr.com',
                'role' => 'admin-pendaftaran',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@rsqadr.com',
                'role' => 'superadmin',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'Admin Farmasi',
                'email' => 'farmasi@rsqdr.com',
                'role' => 'admin-farmasi',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'Admin Poli',
                'email' => 'poli@rsqadr.com',
                'role' => 'admin-poli',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'Admin IGD Lab',
                'email' => 'igd-Lab@rsqadr.com',
                'role' => 'admin-igd-lab',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'Admin Ruangan',
                'email' => 'ruangan@rsqadr.com',
                'role' => 'admin-ruangan',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'Admin Kasir',
                'email' => 'kasir@rsqadr.com',
                'role' => 'admin-kasir',
                'password' => bcrypt('12345678'),
            ]

        ];

        User::insert($user);
    }
}
