<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Member;
use App\Models\Attendance;
use App\Models\Score;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function attendanceReport()
    {
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isPembina()) {
            abort(403);
        }

        $events = Event::when(!$user->isAdmin(), function($query) use ($user) {
                if ($user->isPembina()) {
                    $query->where('pembina_id', $user->id);
                }
            })
            ->get();

        $selectedEvent = null;
        $attendances = [];

        if (request('event_id')) {
            $selectedEvent = Event::find(request('event_id'));

            if (!$user->isAdmin() && $user->isPembina() && $selectedEvent->pembina_id !== $user->id) {
                abort(403);
            }

            $attendances = Attendance::where('event_id', $selectedEvent->id)
                ->with('member')
                ->get()
                ->groupBy(function($item) {
                    return match($item->status) {
                        'hadir' => 'Hadir',
                        'izin' => 'Izin',
                        'sakit' => 'Sakit',
                        'alpa' => 'Alpa',
                    };
                });
        }

        return view('reports.attendance', compact('events', 'selectedEvent', 'attendances'));
    }

    public function scoreReport()
    {
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isPembina()) {
            abort(403);
        }

        $events = Event::when(!$user->isAdmin(), function($query) use ($user) {
                if ($user->isPembina()) {
                    $query->where('pembina_id', $user->id);
                }
            })
            ->get();

        $selectedEvent = null;
        $scores = [];

        if (request('event_id')) {
            $selectedEvent = Event::find(request('event_id'));

            if (!$user->isAdmin() && $user->isPembina() && $selectedEvent->pembina_id !== $user->id) {
                abort(403);
            }

            $scores = Score::where('event_id', $selectedEvent->id)
                ->with('member')
                ->get();
        }

        return view('reports.score', compact('events', 'selectedEvent', 'scores'));
    }

    public function memberReport()
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403);
        }

        $members = Member::where('status', 'active')
            ->with('user')
            ->get();

        $selectedMember = null;
        $attendanceSummary = null;
        $scoreAverage = null;

        if (request('member_id')) {
            $selectedMember = Member::find(request('member_id'));

            $attendances = Attendance::where('member_id', $selectedMember->id)->get();
            $attendanceSummary = [
                'hadir' => $attendances->where('status', 'hadir')->count(),
                'izin' => $attendances->where('status', 'izin')->count(),
                'sakit' => $attendances->where('status', 'sakit')->count(),
                'alpa' => $attendances->where('status', 'alpa')->count(),
                'total' => $attendances->count(),
            ];

            $scores = Score::where('member_id', $selectedMember->id)->get();
            $scoreAverage = [
                'discipline' => round($scores->avg('discipline'), 2),
                'activeness' => round($scores->avg('activeness'), 2),
                'cooperation' => round($scores->avg('cooperation'), 2),
            ];
            $scoreAverage['total'] = round(
                ($scoreAverage['discipline'] + $scoreAverage['activeness'] + $scoreAverage['cooperation']) / 3,
                2
            );
        }

        return view('reports.member', compact('members', 'selectedMember', 'attendanceSummary', 'scoreAverage'));
    }
}
