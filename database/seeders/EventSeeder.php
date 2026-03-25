<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $pembina1 = User::where('email', 'pembina1@bhayangkara.local')->first();

        Event::create([
            'title' => 'Latihan Kepemimpinan Dasar',
            'date' => now()->addDays(7)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Aula Pangkalan',
            'description' => 'Kegiatan pembelajaran kepemimpinan dasar untuk semua anggota baru.',
            'pembina_id' => $pembina1->id,
            'status' => 'published',
        ]);

        Event::create([
            'title' => 'Upacara Bendera Mingguan',
            'date' => now()->addDays(3)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '09:00',
            'location' => 'Lapangan Pangkalan',
            'description' => 'Upacara bendera rutin setiap minggu untuk disiplin dan pembinaan',
            'pembina_id' => $pembina1->id,
            'status' => 'published',
        ]);

        Event::create([
            'title' => 'Outbound Team Building',
            'date' => now()->addDays(14)->toDateString(),
            'start_time' => '07:00',
            'end_time' => '15:00',
            'location' => 'Taman Rekreasi Sentosa',
            'description' => 'Kegiatan outbound untuk meningkatkan kerjasama dan kebersamaan.',
            'pembina_id' => $pembina1->id,
            'status' => 'draft',
        ]);
    }
}
