<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@bhayangkara.local')->first();
        $pembina1 = User::where('email', 'pembina1@bhayangkara.local')->first();

        $events = Event::all();
        $members = Member::all();

        $statuses = ['hadir', 'izin', 'sakit', 'alpa'];

        foreach ($events as $event) {
            foreach ($members as $member) {
                // Skip if attendance already exists
                $existingAttendance = Attendance::where('event_id', $event->id)
                    ->where('member_id', $member->id)
                    ->first();

                if ($existingAttendance) {
                    continue;
                }

                $status = $statuses[array_rand($statuses)];
                $notes = '';

                if ($status === 'izin') {
                    $notes = 'Ada keperluan keluarga';
                } elseif ($status === 'sakit') {
                    $notes = 'Sakit demam';
                } elseif ($status === 'alpa') {
                    $notes = 'Tanpa keterangan';
                }

                Attendance::create([
                    'event_id' => $event->id,
                    'member_id' => $member->id,
                    'status' => $status,
                    'notes' => $notes,
                    'created_by' => $pembina1->id,
                    'updated_by' => null,
                ]);
            }
        }
    }
}
