<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ⭐ Laporan Penilaian
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-8 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pilih Kegiatan</h3>
                <form method="GET" class="flex gap-4">
                    <select name="event_id" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Kegiatan --</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ $selectedEvent?->id === $event->id ? 'selected' : '' }}>
                                {{ $event->title }} ({{ $event->date->format('d M Y') }})
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                        Tampilkan
                    </button>
                </form>
            </div>

            @if($selectedEvent)
                <!-- Event Info -->
                <div class="bg-white rounded-lg shadow p-8 mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $selectedEvent->title }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600">📅 Tanggal</p>
                            <p class="font-semibold">{{ $selectedEvent->date->format('d MMMM Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">👨‍🏫 Pembina</p>
                            <p class="font-semibold">{{ $selectedEvent->pembina->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">📍 Lokasi</p>
                            <p class="font-semibold">{{ $selectedEvent->location ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                @php
                    $totalScores = count($scores);
                    $avgDiscipline = $totalScores > 0 ? round(collect($scores)->avg('discipline'), 2) : 0;
                    $avgActiveness = $totalScores > 0 ? round(collect($scores)->avg('activeness'), 2) : 0;
                    $avgCooperation = $totalScores > 0 ? round(collect($scores)->avg('cooperation'), 2) : 0;
                    $avgTotal = $totalScores > 0 ? round(($avgDiscipline + $avgActiveness + $avgCooperation) / 3, 2) : 0;
                @endphp

                <!-- Score Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-blue-50 rounded-lg shadow p-6 border-l-4 border-blue-600">
                        <p class="text-blue-800 font-semibold text-sm">🎯 Rata-rata Disiplin</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $avgDiscipline }}</p>
                        <p class="text-xs text-blue-700 mt-1">dari {{ $totalScores }} peserta</p>
                    </div>

                    <div class="bg-orange-50 rounded-lg shadow p-6 border-l-4 border-orange-600">
                        <p class="text-orange-800 font-semibold text-sm">🔥 Rata-rata Keaktifan</p>
                        <p class="text-3xl font-bold text-orange-600">{{ $avgActiveness }}</p>
                        <p class="text-xs text-orange-700 mt-1">dari {{ $totalScores }} peserta</p>
                    </div>

                    <div class="bg-green-50 rounded-lg shadow p-6 border-l-4 border-green-600">
                        <p class="text-green-800 font-semibold text-sm">🤝 Rata-rata Kerjasama</p>
                        <p class="text-3xl font-bold text-green-600">{{ $avgCooperation }}</p>
                        <p class="text-xs text-green-700 mt-1">dari {{ $totalScores }} peserta</p>
                    </div>

                    <div class="bg-purple-50 rounded-lg shadow p-6 border-l-4 border-purple-600">
                        <p class="text-purple-800 font-semibold text-sm">📈 Rata-rata Total</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $avgTotal }}</p>
                        <p class="text-xs text-purple-700 mt-1">
                            @if($avgTotal >= 85)
                                ⭐⭐⭐ Sangat Baik
                            @elseif($avgTotal >= 75)
                                ⭐⭐ Baik
                            @else
                                ⭐ Cukup
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Scores Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="w-full" style="min-width: 900px;">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">#</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Anggota</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">🎯 Disiplin</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">🔥 Keaktifan</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">🤝 Kerjasama</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">📊 Rata-rata</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($scores as $score)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $score->member->user->name }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 font-semibold">
                                            {{ $score->discipline }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-800 font-semibold">
                                            {{ $score->activeness }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 font-semibold">
                                            {{ $score->cooperation }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center font-bold text-lg">
                                        <span class="px-3 py-1 rounded-full
                                            @php
                                                $avg = $score->average;
                                            @endphp
                                            @if($avg >= 85) bg-green-100 text-green-800
                                            @elseif($avg >= 75) bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ $score->average }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ Str::limit($score->notes ?? '-', 30) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                        Tidak ada data penilaian untuk kegiatan ini
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Export Options -->
                <div class="bg-white rounded-lg shadow p-6 mt-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">📥 Opsi Export</h4>
                    <div class="flex gap-2 flex-wrap">
                        <a href="{{ route('reports.score-export', ['event_id' => $selectedEvent->id, 'format' => 'pdf']) }}"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">
                            📄 Export PDF
                        </a>
                        <a href="{{ route('reports.score-export', ['event_id' => $selectedEvent->id, 'format' => 'excel']) }}"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-semibold">
                            📊 Export Excel
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <div class="text-6xl mb-4">📭</div>
                    <h3 class="text-lg font-semibold text-gray-800">Pilih kegiatan untuk melihat laporan penilaian</h3>
                    <p class="text-gray-600 mt-2">Gunakan dropdown di atas untuk memilih kegiatan dan lihat detail penilaian anggota.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
