<?php

namespace Database\Seeders;

use App\Models\MaterialCategory;
use Illuminate\Database\Seeder;

class MaterialCategorySeeder extends Seeder
{
    public function run(): void
    {
        MaterialCategory::firstOrCreate(
            ['name' => 'Kepemimpinan'],
            ['description' => 'Materi tentang kepemimpinan dan pengembangan diri']
        );

        MaterialCategory::firstOrCreate(
            ['name' => 'Keterampilan Teknis'],
            ['description' => 'Materi keterampilan teknis dan operasional']
        );

        MaterialCategory::firstOrCreate(
            ['name' => 'Regulasi & SOP'],
            ['description' => 'Standar operasional prosedur dan regulasi pangkalan']
        );

        MaterialCategory::firstOrCreate(
            ['name' => 'Pengetahuan Umum'],
            ['description' => 'Pengetahuan umum dan wawasan']
        );

        MaterialCategory::firstOrCreate(
            ['name' => 'Dokumentasi Acara'],
            ['description' => 'Dokumentasi dan laporan acara']
        );
    }
}
