<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📋 Laporan Absensi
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
                            <p class="text-gray-600">🕐 Jam</p>
                            <p class="font-semibold">{{ $selectedEvent->start_time ?? '-' }} - {{ $selectedEvent->end_time ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">📍 Lokasi</p>
                            <p class="font-semibold">{{ $selectedEvent->location ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Attendance Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    @php
                        $statusCounts = [
                            'Hadir' => $attendances['Hadir']?->count() ?? 0,
                            'Izin' => $attendances['Izin']?->count() ?? 0,
                            'Sakit' => $attendances['Sakit']?->count() ?? 0,
                            'Alpa' => $attendances['Alpa']?->count() ?? 0,
                        ];
                        $totalAttendance = array_sum($statusCounts);
                    @endphp

                    <div class="bg-green-50 rounded-lg shadow p-6 border-l-4 border-green-600">
                        <p class="text-green-800 font-semibold text-sm">✅ Hadir</p>
                        <p class="text-3xl font-bold text-green-600">{{ $statusCounts['Hadir'] }}</p>
                        <p class="text-xs text-green-700 mt-1">
                            {{ round(($statusCounts['Hadir'] / $totalAttendance) * 100, 1) }}% dari total
                        </p>
                    </div>

                    <div class="bg-yellow-50 rounded-lg shadow p-6 border-l-4 border-yellow-600">
                        <p class="text-yellow-800 font-semibold text-sm">⏸️ Izin</p>
                        <p class="text-3xl font-bold text-yellow-600">{{ $statusCounts['Izin'] }}</p>
                        <p class="text-xs text-yellow-700 mt-1">
                            {{ round(($statusCounts['Izin'] / $totalAttendance) * 100, 1) }}% dari total
                        </p>
                    </div>

                    <div class="bg-blue-50 rounded-lg shadow p-6 border-l-4 border-blue-600">
                        <p class="text-blue-800 font-semibold text-sm">🏥 Sakit</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $statusCounts['Sakit'] }}</p>
                        <p class="text-xs text-blue-700 mt-1">
                            {{ round(($statusCounts['Sakit'] / $totalAttendance) * 100, 1) }}% dari total
                        </p>
                    </div>

                    <div class="bg-red-50 rounded-lg shadow p-6 border-l-4 border-red-600">
                        <p class="text-red-800 font-semibold text-sm">❌ Alpa</p>
                        <p class="text-3xl font-bold text-red-600">{{ $statusCounts['Alpa'] }}</p>
                        <p class="text-xs text-red-700 mt-1">
                            {{ round(($statusCounts['Alpa'] / $totalAttendance) * 100, 1) }}% dari total
                        </p>
                    </div>
                </div>

                <!-- Attendance Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">#</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Anggota</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Status</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @php $no = 1; @endphp
                            @forelse($attendances as $status => $records)
                                @forelse($records as $record)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">{{ $no++ }}</td>
                                        <td class="px-6 py-4 font-medium">{{ $record->member->user->name }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                                @if($status === 'Hadir') bg-green-100 text-green-800
                                                @elseif($status === 'Izin') bg-yellow-100 text-yellow-800
                                                @elseif($status === 'Sakit') bg-blue-100 text-blue-800
                                                @else bg-red-100 text-red-800
                                                @endif">
                                                {{ $status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $record->notes ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                            Tidak ada data untuk {{ $status }}
                                        </td>
                                    </tr>
                                @endforelse
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                        Tidak ada data absensi untuk kegiatan ini
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Export Options -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">📥 Opsi Export</h4>
                    <div class="flex gap-2 flex-wrap">
                        <a href="{{ route('reports.attendance-export', ['event_id' => $selectedEvent->id, 'format' => 'pdf']) }}"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">
                            📄 Export PDF
                        </a>
                        <a href="{{ route('reports.attendance-export', ['event_id' => $selectedEvent->id, 'format' => 'excel']) }}"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-semibold">
                            📊 Export Excel
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <div class="text-6xl mb-4">📭</div>
                    <h3 class="text-lg font-semibold text-gray-800">Pilih kegiatan untuk melihat laporan absensi</h3>
                    <p class="text-gray-600 mt-2">Gunakan dropdown di atas untuk memilih kegiatan dan lihat detail absensi anggota.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
