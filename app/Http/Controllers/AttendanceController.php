<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\AuditLog;
use App\Http\Requests\StoreAttendanceRequest;
use App\Http\Requests\UpdateAttendanceRequest;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $attendances = Attendance::with('event', 'member', 'createdBy')
            ->when(request('event_id'), function($query) {
                $query->where('event_id', request('event_id'));
            })
            ->when(request('member_id'), function($query) {
                $query->where('member_id', request('member_id'));
            })
            ->when(request('status'), function($query) {
                $query->where('status', request('status'));
            })
            ->when(!$user->isAdmin(), function($query) use ($user) {
                if ($user->isPembina()) {
                    $query->whereHas('event', fn($q) => $q->where('pembina_id', $user->id));
                }
            })
            ->latest()
            ->paginate(20);

        $statuses = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'];
        $events = Event::where('status', 'published')->get();
        $members = Member::where('status', 'active')->get();

        return view('attendances.index', compact('attendances', 'statuses', 'events', 'members'));
    }

    public function inputByEvent(Event $event)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $event->pembina_id !== $user->id)) {
            abort(403);
        }

        $members = Member::where('status', 'active')->get();
        $existingAttendances = Attendance::where('event_id', $event->id)
            ->pluck('status', 'member_id')
            ->toArray();

        $statuses = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'];

        return view('attendances.input-by-event', compact('event', 'members', 'existingAttendances', 'statuses'));
    }

    public function storeByEvent(Event $event)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $event->pembina_id !== $user->id)) {
            abort(403);
        }

        $data = request()->validate([
            'attendances' => 'required|array',
            'attendances.*.member_id' => 'required|exists:members,id',
            'attendances.*.status' => 'required|in:hadir,izin,sakit,alpa',
            'attendances.*.notes' => 'nullable|string',
        ]);

        foreach ($data['attendances'] as $attendance) {
            $record = Attendance::updateOrCreate(
                [
                    'event_id' => $event->id,
                    'member_id' => $attendance['member_id'],
                ],
                [
                    'status' => $attendance['status'],
                    'notes' => $attendance['notes'] ?? null,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]
            );

            AuditLog::log('updated', 'Attendance', $record->id, null, $attendance, 'Input absensi kegiatan: ' . $event->title);
        }

        return redirect()->route('events.show', $event)->with('success', 'Absensi berhasil disimpan.');
    }

    public function show(Attendance $attendance)
    {
        $user = Auth::user();

        // Anggota hanya bisa lihat absensi sendiri
        if ($user->isAnggota() && $attendance->member_id !== $user->member->id) {
            abort(403);
        }

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $attendance->event->pembina_id !== $user->id)) {
            abort(403);
        }

        $statuses = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'];
        return view('attendances.edit', compact('attendance', 'statuses'));
    }

    public function update(UpdateAttendanceRequest $request, Attendance $attendance)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $attendance->event->pembina_id !== $user->id)) {
            abort(403);
        }

        $oldValues = $attendance->toArray();

        $attendance->update([
            'status' => $request->status,
            'notes' => $request->notes,
            'updated_by' => $user->id,
        ]);

        AuditLog::log('updated', 'Attendance', $attendance->id, $oldValues, $attendance->toArray(), 'Perbarui data absensi');

        return redirect()->route('attendances.show', $attendance)->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function reportByMember(Member $member)
    {
        $user = Auth::user();

        // Anggota hanya bisa lihat laporan sendiri
        if ($user->isAnggota() && $member->id !== $user->member->id) {
            abort(403);
        }

        $attendances = $member->attendances()
            ->with('event')
            ->orderBy('created_at', 'desc')
            ->get();

        $summary = [
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'alpa' => $attendances->where('status', 'alpa')->count(),
        ];

        return view('attendances.report-member', compact('member', 'attendances', 'summary'));
    }
}
