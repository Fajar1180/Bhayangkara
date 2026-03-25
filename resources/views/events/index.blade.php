<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="page-header-title">
                    <i class="bi bi-calendar-event"></i> Daftar Kegiatan
                </h1>
                <p class="page-header-subtitle">Kelola semua kegiatan Saka Bhayangkara</p>
            </div>
            @if(auth()->user()->isPembina() || auth()->user()->isAdmin())
                <a href="{{ route('events.create') }}" class="btn btn-accent">
                    <i class="bi bi-plus-lg"></i> Buat Kegiatan
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                    <h3 class="text-red-800 font-semibold mb-2">Terjadi Kesalahan:</h3>
                    <ul class="text-red-700 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 text-green-800">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <!-- Filter & Search -->
            <div class="card mb-6">
                <form method="GET" class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" name="search" placeholder="Cari judul kegiatan..."
                            class="form-control w-full"
                            value="{{ request('search') }}">
                    </div>
                    <div class="w-full sm:w-48">
                        <select name="status" class="form-select w-full">
                            <option value="">Semua Status</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                            <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </form>
            </div>

            <!-- Events Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @forelse($events as $event)
                    <div class="border-b hover:bg-gray-50 transition">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ $event->title }}
                                    </h3>
                                    <p class="text-gray-600 text-sm mt-1">
                                        📍 {{ $event->location }} | 📅 {{ $event->date->format('d M Y') }}
                                        | ⏰ {{ $event->start_time }} - {{ $event->end_time }}
                                    </p>
                                    <p class="text-gray-500 text-sm mt-2">
                                        Pembina: <strong>{{ $event->pembina->name }}</strong>
                                    </p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    @if($event->status === 'published')
                                        bg-green-100 text-green-800
                                    @elseif($event->status === 'draft')
                                        bg-yellow-100 text-yellow-800
                                    @else
                                        bg-gray-100 text-gray-800
                                    @endif">
                                    {{ $event->statusLabel }}
                                </span>
                            </div>

                            @if($event->description)
                                <p class="text-gray-700 mt-3 mb-4">{{ Str::limit($event->description, 150) }}</p>
                            @endif

                            <!-- Action Buttons -->
                            <div class="flex gap-2 flex-wrap mt-4 pt-4 border-t">
                                <a href="{{ route('events.show', $event) }}" class="px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 text-sm">
                                    👁️ Lihat Detail
                                </a>

                                @if($event->status !== 'draft' && (auth()->user()->isPembina() || auth()->user()->isAdmin()))
                                    <a href="{{ route('attendances.input-by-event', $event) }}" class="px-3 py-1 bg-purple-100 text-purple-700 rounded hover:bg-purple-200 text-sm">
                                        📝 Input Absensi
                                    </a>
                                    <a href="{{ route('scores.input-by-event', $event) }}" class="px-3 py-1 bg-orange-100 text-orange-700 rounded hover:bg-orange-200 text-sm">
                                        ⭐ Input Nilai
                                    </a>
                                @endif

                                @if(auth()->user()->isPembina() || auth()->user()->isAdmin())
                                    <a href="{{ route('events.edit', $event) }}" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200 text-sm">
                                        ✏️ Edit
                                    </a>
                                    <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin hapus kegiatan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 text-sm">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        📭 Belum ada kegiatan yang sesuai dengan filter.
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($events->hasPages())
                <div class="mt-6">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
