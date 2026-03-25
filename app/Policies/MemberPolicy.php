<?php

namespace App\Policies;

use App\Models\Member;
use App\Models\User;

class MemberPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->active && in_array($user->role?->slug, ['admin', 'pembina', 'anggota']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Member $member): bool
    {
        // Anggota hanya bisa lihat profile sendiri
        if ($user->isAnggota()) {
            return $user->member?->id === $member->id;
        }

        // Admin & Pembina bisa lihat semua
        return $user->isAdmin() || $user->isPembina();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Member $member): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Member $member): bool
    {
        return $user->isAdmin();
    }
}
