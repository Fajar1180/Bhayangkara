<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📅 Detail Kegiatan: {{ $event->title }}
            </h2>
            <a href="{{ route('events.index') }}" class="text-blue-600 hover:underline">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                        <!-- Event Header Card -->
            <div class="bg-white rounded-lg shadow p-8 mb-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $event->title }}</h1>

                        <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                            <div>
                                <p class="text-sm text-gray-600">📅 Tanggal</p>
                                <p class="font-semibold text-lg">{{ $event->date->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">⏰ Waktu</p>
                                <p class="font-semibold text-lg">{{ $event->start_time }} - {{ $event->end_time }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">📍 Lokasi</p>
                                <p class="font-semibold text-lg">{{ $event->location }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">👤 Pembina</p>
                                <p class="font-semibold text-lg">{{ $event->pembina->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">🏷️ Status</p>
                                <p class="font-semibold px-3 py-1 rounded-full inline-block text-sm
                                    @if($event->status === 'published')
                                        bg-green-100 text-green-800
                                    @elseif($event->status === 'draft')
                                        bg-yellow-100 text-yellow-800
                                    @else
                                        bg-gray-100 text-gray-800
                                    @endif">
                                    {{ $event->statusLabel }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @if(auth()->user()->isPembina() || auth()->user()->isAdmin())
                        <div class="flex gap-2">
                            <a href="{{ route('events.edit', $event) }}" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin hapus kegiatan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                @if($event->description)
                    <div class="border-t pt-6">
                        <h3 class="font-semibold text-lg mb-2">📝 Deskripsi</h3>
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $event->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Attendance & Score Management -->
            @if($event->status !== 'draft' && (auth()->user()->isPembina() || auth()->user()->isAdmin()))
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-purple-50 border-2 border-purple-200 rounded-lg p-6 text-center">
                        <h3 class="text-xl font-semibold text-purple-900 mb-3">📋 Input Absensi</h3>
                        <p class="text-purple-700 mb-4">
                            Masukkan data kehadiran anggota untuk kegiatan ini
                        </p>
                        <a href="{{ route('attendances.input-by-event', $event) }}"
                            class="inline-block px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-semibold">
                            📝 Input Absensi Sekarang
                        </a>
                    </div>

                    <div class="bg-orange-50 border-2 border-orange-200 rounded-lg p-6 text-center">
                        <h3 class="text-xl font-semibold text-orange-900 mb-3">⭐ Input Penilaian</h3>
                        <p class="text-orange-700 mb-4">
                            Masukkan penilaian untuk anggota berdasarkan kegiatan ini
                        </p>
                        <a href="{{ route('scores.input-by-event', $event) }}"
                            class="inline-block px-6 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 font-semibold">
                            ⭐ Input Penilaian Sekarang
                        </a>
                    </div>
                </div>
            @endif

            <!-- Tabs for Attendance & Scores -->
            <div class="bg-white rounded-lg shadow">
                <div class="border-b flex gap-4 p-6">
                    <button class="tab-btn active px-4 py-2 border-b-2 border-blue-600 text-blue-600 font-semibold"
                        onclick="switchTab('attendance')">
                        📋 Absensi ({{ $event->attendances->count() }})
                    </button>
                    <button class="tab-btn px-4 py-2 border-b-2 border-transparent text-gray-600 font-semibold hover:text-blue-600"
                        onclick="switchTab('scores')">
                        ⭐ Penilaian ({{ $event->scores->count() }})
                    </button>
                </div>

                <!-- Attendance Tab -->
                <div id="attendance-tab" class="tab-content p-6">
                    @if($event->attendances->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-semibold">Nama Anggota</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">Status</th>
                                        <th class="px-4 py-2 text-left text-sm font-semibold">Catatan</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">Input Oleh</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($event->attendances as $attendance)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3">
                                                {{ $attendance->member->user->name }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                                    @if($attendance->status === 'hadir')
                                                        bg-green-100 text-green-800
                                                    @elseif($attendance->status === 'izin')
                                                        bg-yellow-100 text-yellow-800
                                                    @elseif($attendance->status === 'sakit')
                                                        bg-blue-100 text-blue-800
                                                    @else
                                                        bg-red-100 text-red-800
                                                    @endif">
                                                    {{ $attendance->statusLabel }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-700">
                                                {{ $attendance->notes ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-center text-sm text-gray-500">
                                                {{ $attendance->createdBy->name }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            📭 Belum ada data absensi untuk kegiatan ini
                        </div>
                    @endif
                </div>

                <!-- Scores Tab -->
                <div id="scores-tab" class="tab-content hidden p-6">
                    @if($event->scores->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full" style="min-width: 700px;">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-semibold">Nama Anggota</th>
                                        <th class="px-4 py-2 text-center text-sm font-sM semibold">🎯 Disiplin</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">🔥 Keaktifan</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">🤝 Kerjasama</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">📊 Rata-rata</th>
                                        <th class="px-4 py-2 text-left text-sm font-semibold">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($event->scores as $score)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3 font-medium">
                                                {{ $score->member->user->name }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-sm font-semibold">
                                                    {{ $score->discipline }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-800 text-sm font-semibold">
                                                    {{ $score->activeness }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm font-semibold">
                                                    {{ $score->cooperation }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-center font-bold text-lg">
                                                {{ $score->average }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-700">
                                                {{ Str::limit($score->notes ?? '-', 30) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            📭 Belum ada data penilaian untuk kegiatan ini
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });

            // Remove active state from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('border-blue-600', 'text-blue-600');
                btn.classList.add('border-transparent', 'text-gray-600');
            });

            // Show selected tab
            document.getElementById(tabName + '-tab').classList.remove('hidden');

            // Add active state to clicked button
            event.target.classList.add('border-blue-600', 'text-blue-600');
            event.target.classList.remove('border-transparent', 'text-gray-600');
        }
    </script>
</x-app-layout>
