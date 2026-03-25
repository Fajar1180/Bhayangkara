<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'Administrator - Kelola semua sistem',
            ]
        );

        Role::firstOrCreate(
            ['slug' => 'pembina'],
            [
                'name' => 'Pembina',
                'description' => 'Pembina - Kelola kegiatan dan penilaian',
            ]
        );

        Role::firstOrCreate(
            ['slug' => 'anggota'],
            [
                'name' => 'Anggota',
                'description' => 'Anggota - Akses data pribadi',
            ]
        );
    }
}
