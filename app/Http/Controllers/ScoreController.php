<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Score;
use App\Models\Member;
use App\Models\AuditLog;
use App\Http\Requests\StoreScoreRequest;
use App\Http\Requests\UpdateScoreRequest;
use Illuminate\Support\Facades\Auth;

class ScoreController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $scores = Score::with('event', 'member', 'createdBy')
            ->when(request('event_id'), function($query) {
                $query->where('event_id', request('event_id'));
            })
            ->when(request('member_id'), function($query) {
                $query->where('member_id', request('member_id'));
            })
            ->when(!$user->isAdmin(), function($query) use ($user) {
                if ($user->isPembina()) {
                    $query->whereHas('event', fn($q) => $q->where('pembina_id', $user->id));
                }
            })
            ->latest()
            ->paginate(20);

        $events = Event::where('status', 'published')->get();
        $members = Member::where('status', 'active')->get();

        return view('scores.index', compact('scores', 'events', 'members'));
    }

    public function inputByEvent(Event $event)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $event->pembina_id !== $user->id)) {
            abort(403);
        }

        $members = Member::where('status', 'active')->get();
        $existingScores = Score::where('event_id', $event->id)
            ->pluck('id', 'member_id')
            ->toArray();

        return view('scores.input-by-event', compact('event', 'members', 'existingScores'));
    }

    public function storeByEvent(Event $event)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $event->pembina_id !== $user->id)) {
            abort(403);
        }

        $data = request()->validate([
            'scores' => 'required|array',
            'scores.*.member_id' => 'required|exists:members,id',
            'scores.*.discipline' => 'required|integer|min:0|max:100',
            'scores.*.activeness' => 'required|integer|min:0|max:100',
            'scores.*.cooperation' => 'required|integer|min:0|max:100',
            'scores.*.notes' => 'nullable|string',
        ]);

        foreach ($data['scores'] as $scoreData) {
            $record = Score::updateOrCreate(
                [
                    'event_id' => $event->id,
                    'member_id' => $scoreData['member_id'],
                ],
                [
                    'discipline' => $scoreData['discipline'],
                    'activeness' => $scoreData['activeness'],
                    'cooperation' => $scoreData['cooperation'],
                    'notes' => $scoreData['notes'] ?? null,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]
            );

            AuditLog::log('updated', 'Score', $record->id, null, $scoreData, 'Input nilai kegiatan: ' . $event->title);
        }

        return redirect()->route('events.show', $event)->with('success', 'Nilai berhasil disimpan.');
    }

    public function show(Score $score)
    {
        $user = Auth::user();

        // Anggota hanya bisa lihat nilai sendiri
        if ($user->isAnggota() && $score->member_id !== $user->member->id) {
            abort(403);
        }

        return view('scores.show', compact('score'));
    }

    public function edit(Score $score)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $score->event->pembina_id !== $user->id)) {
            abort(403);
        }

        return view('scores.edit', compact('score'));
    }

    public function update(UpdateScoreRequest $request, Score $score)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $score->event->pembina_id !== $user->id)) {
            abort(403);
        }

        $oldValues = $score->toArray();

        $score->update([
            'discipline' => $request->discipline,
            'activeness' => $request->activeness,
            'cooperation' => $request->cooperation,
            'notes' => $request->notes,
            'updated_by' => $user->id,
        ]);

        AuditLog::log('updated', 'Score', $score->id, $oldValues, $score->toArray(), 'Perbarui data nilai');

        return redirect()->route('scores.show', $score)->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function reportByMember(Member $member)
    {
        $user = Auth::user();

        // Anggota hanya bisa lihat laporan sendiri
        if ($user->isAnggota() && $member->id !== $user->member->id) {
            abort(403);
        }

        $scores = $member->scores()
            ->with('event')
            ->orderBy('created_at', 'desc')
            ->get();

        $average = [
            'discipline' => round($scores->avg('discipline'), 2),
            'activeness' => round($scores->avg('activeness'), 2),
            'cooperation' => round($scores->avg('cooperation'), 2),
        ];
        $average['total'] = round(($average['discipline'] + $average['activeness'] + $average['cooperation']) / 3, 2);

        return view('scores.report-member', compact('member', 'scores', 'average'));
    }
}
