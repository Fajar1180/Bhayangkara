<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $events = Event::with('pembina')
            ->when(!$user->isAdmin(), function($query) use ($user) {
                if ($user->isPembina()) {
                    $query->where('pembina_id', $user->id);
                }
            })
            ->when(request('search'), function($query) {
                $query->where('title', 'like', '%' . request('search') . '%');
            })
            ->when(request('status'), function($query) {
                $query->where('status', request('status'));
            })
            ->latest()
            ->paginate(15);

        $statuses = ['draft' => 'Draft', 'published' => 'Dipublikasikan', 'finished' => 'Selesai'];

        return view('events.index', compact('events', 'statuses'));
    }

    public function create()
    {
        // Only pembina and admin can create
        if (!Auth::user()->isPembina() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $statuses = ['draft' => 'Draft', 'published' => 'Dipublikasikan', 'finished' => 'Selesai'];
        return view('events.create', compact('statuses'));
    }

    public function store(StoreEventRequest $request)
    {
        if (!Auth::user()->isPembina() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $pembina_id = Auth::user()->isPembina() ? Auth::user()->id : Auth::user()->id;

        Event::create([
            'title' => $request->title,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location' => $request->location,
            'description' => $request->description,
            'pembina_id' => $pembina_id,
            'status' => $request->status,
        ]);

        return redirect()->route('events.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function show(Event $event)
    {
        // Check if user can view this event
        $user = Auth::user();
        if (!$user->isAdmin() && $user->isPembina() && $event->pembina_id !== $user->id) {
            abort(403);
        }

        $attendances = $event->attendances()
            ->with('member')
            ->paginate(20);

        $scores = $event->scores()
            ->with('member')
            ->paginate(20);

        return view('events.show', compact('event', 'attendances', 'scores'));
    }

    public function edit(Event $event)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $event->pembina_id !== $user->id)) {
            abort(403);
        }

        $statuses = ['draft' => 'Draft', 'published' => 'Dipublikasikan', 'finished' => 'Selesai'];
        return view('events.edit', compact('event', 'statuses'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $event->pembina_id !== $user->id)) {
            abort(403);
        }

        $event->update([
            'title' => $request->title,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location' => $request->location,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('events.show', $event)->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && ($user->isPembina() && $event->pembina_id !== $user->id)) {
            abort(403);
        }

        $event->delete();
        return redirect()->route('events.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
