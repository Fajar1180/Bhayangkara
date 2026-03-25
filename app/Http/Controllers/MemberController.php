<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use App\Models\Role;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with('user')
            ->when(request('search'), function($query) {
                $search = request('search');
                $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"))
                    ->orWhere('nia_nis', 'like', "%{$search}%");
            })
            ->when(request('status'), function($query) {
                $query->where('status', request('status'));
            })
            ->paginate(15);

        $statuses = ['active' => 'Aktif', 'inactive' => 'Nonaktif', 'alumni' => 'Alumni'];

        return view('members.index', compact('members', 'statuses'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(StoreMemberRequest $request)
    {
        // Tentukan role berdasarkan input user atau default anggota
        $roleSlug = $request->input('role', 'anggota');
        $role = Role::where('slug', $roleSlug)->firstOrFail();

        // Create user
        $user = User::create([
            'role_id' => $role->id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('12345678'), // Default password
            'active' => true,
        ]);

        // Create member
        $member = Member::create([
            'user_id' => $user->id,
            'nia_nis' => $request->nia_nis,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'phone' => $request->phone,
            'joined_date' => $request->joined_date,
            'status' => 'active',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo_path')) {
            $path = $request->file('photo_path')->store('members', 'public');
            $member->update(['photo_path' => $path]);
        }

        return redirect()->route('members.show', $member)->with('success', 'User berhasil ditambahkan sebagai ' . ($roleSlug === 'pembina' ? 'Pembina' : 'Anggota') . '.');
    }

    public function show(Member $member)
    {
        $attendances = $member->attendances()->with('event')->latest()->paginate(10);
        $scores = $member->scores()->with('event')->latest()->paginate(10);

        return view('members.show', compact('member', 'attendances', 'scores'));
    }

    public function edit(Member $member)
    {
        $statuses = ['active' => 'Aktif', 'inactive' => 'Nonaktif', 'alumni' => 'Alumni'];
        return view('members.edit', compact('member', 'statuses'));
    }

    public function update(UpdateMemberRequest $request, Member $member)
    {
        // Update user
        $member->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Update member
        $member->update([
            'nia_nis' => $request->nia_nis,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'phone' => $request->phone,
            'joined_date' => $request->joined_date,
            'status' => $request->status,
        ]);

        // Handle photo upload
        if ($request->hasFile('photo_path')) {
            $path = $request->file('photo_path')->store('members', 'public');
            $member->update(['photo_path' => $path]);
        }

        return redirect()->route('members.show', $member)->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $user = $member->user;
        $member->delete();
        $user->delete();

        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus.');
    }

    public function resetPassword(Member $member)
    {
        $member->user->update(['password' => Hash::make('12345678')]);

        return back()->with('success', 'Password anggota berhasil direset ke 12345678.');
    }

    public function toggleStatus(Member $member)
    {
        $newStatus = $member->status === 'active' ? 'inactive' : 'active';
        $member->update(['status' => $newStatus]);
        $member->user->update(['active' => $newStatus === 'active']);

        return back()->with('success', 'Status anggota berhasil diubah.');
    }
}
