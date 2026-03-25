<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\User;
use App\Models\Member;

return new class extends Migration
{
    public function up(): void
    {
        // Auto-create member records for users without one
        $usersWithoutMember = User::whereDoesntHave('member')->get();

        foreach ($usersWithoutMember as $user) {
            Member::create([
                'user_id' => $user->id,
                'status' => 'active',
                'joined_date' => now()->toDateString(),
            ]);
        }
    }

    public function down(): void
    {
        // This is a data-fixing migration, no down needed
    }
};
