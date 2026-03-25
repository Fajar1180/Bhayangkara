<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $pembina1 = User::where('email', 'pembina1@bhayangkara.local')->first();
        $leadership = MaterialCategory::where('name', 'Kepemimpinan')->first();
        $technical = MaterialCategory::where('name', 'Keterampilan Teknis')->first();
        $general = MaterialCategory::where('name', 'Pengetahuan Umum')->first();

        Material::create([
            'title' => 'Prinsip Dasar Kepemimpinan',
            'description' => 'Panduan lengkap tentang prinsip-prinsip dasar kepemimpinan dan cara menerapkannya.',
            'category_id' => $leadership->id,
            'link' => 'https://example.com/leadership-basics',
            'created_by' => $pembina1->id,
        ]);

        Material::create([
            'title' => 'SOP Upacara Bendera',
            'description' => 'Standar operasional prosedur untuk pelaksanaan upacara bendera yang baik dan benar.',
            'category_id' => $technical->id,
            'link' => 'https://example.com/sop-upacara',
            'created_by' => $pembina1->id,
        ]);

        Material::create([
            'title' => 'Pengenalan Visi dan Misi Pangkalan',
            'description' => 'Memahami visi, misi, dan nilai-nilai yang dianut oleh pangkalan kami.',
            'category_id' => $general->id,
            'link' => 'https://example.com/visi-misi',
            'created_by' => $pembina1->id,
        ]);

        Material::create([
            'title' => 'Panduan Etika dan Disiplin',
            'description' => 'Peraturan etika, tata tertib, dan panduan disiplin yang harus dipatuhi semua anggota.',
            'category_id' => $technical->id,
            'link' => 'https://example.com/etika-disiplin',
            'created_by' => $pembina1->id,
        ]);
    }
}
