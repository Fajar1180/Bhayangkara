<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Event;
use App\Models\Attendance;
use App\Models\Score;
use App\Models\Material;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $data = [
                'total_members' => Member::where('status', 'active')->count(),
                'total_events' => Event::where('status', 'published')->count(),
                'total_events_finished' => Event::where('status', 'finished')->count(),
                'total_materials' => Material::count(),
                'recent_events' => Event::latest()->take(5)->get(),
                'recent_attendances' => Attendance::with('member', 'event')->latest()->take(10)->get(),
            ];
        } elseif ($user->isPembina()) {
            $data = [
                'my_events' => Event::where('pembina_id', $user->id)->latest()->take(5)->get(),
                'recent_attendances' => Attendance::whereHas('event', fn($q) => $q->where('pembina_id', $user->id))
                    ->latest()->take(10)->get(),
                'total_members' => Member::where('status', 'active')->count(),
                'recent_materials' => Material::where('created_by', $user->id)->latest()->take(5)->get(),
            ];
        } else { // Anggota
            $member = $user->member;
            $data = [
                'my_attendances' => Attendance::where('member_id', $member->id)->with('event')->latest()->take(10)->get(),
                'my_scores' => Score::where('member_id', $member->id)->with('event')->latest()->take(10)->get(),
                'upcoming_events' => Event::where('status', 'published')
                    ->where('date', '>=', now()->toDateString())
                    ->latest()->take(5)->get(),
                'available_materials' => Material::latest()->take(5)->get(),
            ];
        }

        return view('dashboard', $data);
    }
}
