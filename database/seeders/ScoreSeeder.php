<?php

namespace Database\Seeders;

use App\Models\Score;
use App\Models\Event;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class ScoreSeeder extends Seeder
{
    public function run(): void
    {
        $pembina1 = User::where('email', 'pembina1@bhayangkara.local')->first();

        $events = Event::where('status', '!=', 'draft')->get();
        $members = Member::all();

        foreach ($events as $event) {
            foreach ($members as $member) {
                // Skip if score already exists
                $existingScore = Score::where('event_id', $event->id)
                    ->where('member_id', $member->id)
                    ->first();

                if ($existingScore) {
                    continue;
                }

                // Generate random scores between 70-95
                $discipline = rand(70, 95);
                $activeness = rand(70, 95);
                $cooperation = rand(70, 95);

                $notes = 'Kinerja baik, terus tingkatkan';

                if ($discipline < 75 || $activeness < 75 || $cooperation < 75) {
                    $notes = 'Perlu peningkatan dalam disiplin dan keaktifan';
                }

                Score::create([
                    'event_id' => $event->id,
                    'member_id' => $member->id,
                    'discipline' => $discipline,
                    'activeness' => $activeness,
                    'cooperation' => $cooperation,
                    'notes' => $notes,
                    'created_by' => $pembina1->id,
                    'updated_by' => null,
                ]);
            }
        }
    }
}
