<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $pembinaRole = Role::where('slug', 'pembina')->first();
        $anggotaRole = Role::where('slug', 'anggota')->first();

        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@bhayangkara.local'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Admin Pangkalan',
                'password' => Hash::make('admin123'),
                'active' => true,
            ]
        );

        // Pembina users
        $pembina1 = User::firstOrCreate(
            ['email' => 'pembina1@bhayangkara.local'],
            [
                'role_id' => $pembinaRole->id,
                'name' => 'Pembina Satu',
                'password' => Hash::make('pembina123'),
                'active' => true,
            ]
        );

        $pembina2 = User::firstOrCreate(
            ['email' => 'pembina2@bhayangkara.local'],
            [
                'role_id' => $pembinaRole->id,
                'name' => 'Pembina Dua',
                'password' => Hash::make('pembina123'),
                'active' => true,
            ]
        );

        // Anggota users
        $anggota1 = User::firstOrCreate(
            ['email' => 'anggota1@bhayangkara.local'],
            [
                'role_id' => $anggotaRole->id,
                'name' => 'Adi Pratama',
                'password' => Hash::make('anggota123'),
                'active' => true,
            ]
        );

        $anggota2 = User::firstOrCreate(
            ['email' => 'anggota2@bhayangkara.local'],
            [
                'role_id' => $anggotaRole->id,
                'name' => 'Budi Santoso',
                'password' => Hash::make('anggota123'),
                'active' => true,
            ]
        );

        $anggota3 = User::firstOrCreate(
            ['email' => 'anggota3@bhayangkara.local'],
            [
                'role_id' => $anggotaRole->id,
                'name' => 'Citra Dewi',
                'password' => Hash::make('anggota123'),
                'active' => true,
            ]
        );

        // Create members for anggota users
        Member::firstOrCreate(
            ['user_id' => $anggota1->id],
            [
                'nia_nis' => 'NIA001',
                'birth_place' => 'Jakarta',
                'birth_date' => '2008-05-15',
                'address' => 'Jl. Merdeka No. 1, Jakarta',
                'phone' => '081234567890',
                'joined_date' => now()->toDateString(),
                'status' => 'active',
            ]
        );

        Member::firstOrCreate(
            ['user_id' => $anggota2->id],
            [
                'nia_nis' => 'NIA002',
                'birth_place' => 'Bogor',
                'birth_date' => '2009-03-20',
                'address' => 'Jl. Sudirman No. 5, Bogor',
                'phone' => '082345678901',
                'joined_date' => now()->toDateString(),
                'status' => 'active',
            ]
        );

        Member::firstOrCreate(
            ['user_id' => $anggota3->id],
            [
                'nia_nis' => 'NIA003',
                'birth_place' => 'Bandung',
                'birth_date' => '2008-11-08',
                'address' => 'Jl. Ahmad Yani No. 10, Bandung',
                'phone' => '083456789012',
                'joined_date' => now()->toDateString(),
                'status' => 'active',
            ]
        );
    }
}
