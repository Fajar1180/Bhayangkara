<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 Laporan Absensi - {{ $member->user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-green-50 rounded-lg shadow p-6 border-l-4 border-green-600">
                    <p class="text-green-800 font-semibold text-sm">✅ Hadir</p>
                    <p class="text-3xl font-bold text-green-600">{{ $summary['hadir'] ?? 0 }}</p>
                </div>
                <div class="bg-yellow-50 rounded-lg shadow p-6 border-l-4 border-yellow-600">
                    <p class="text-yellow-800 font-semibold text-sm">⏸️ Izin</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $summary['izin'] ?? 0 }}</p>
                </div>
                <div class="bg-blue-50 rounded-lg shadow p-6 border-l-4 border-blue-600">
                    <p class="text-blue-800 font-semibold text-sm">🏥 Sakit</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $summary['sakit'] ?? 0 }}</p>
                </div>
                <div class="bg-red-50 rounded-lg shadow p-6 border-l-4 border-red-600">
                    <p class="text-red-800 font-semibold text-sm">❌ Alpa</p>
                    <p class="text-3xl font-bold text-red-600">{{ $summary['alpa'] ?? 0 }}</p>
                </div>
                <div class="bg-purple-50 rounded-lg shadow p-6 border-l-4 border-purple-600">
                    <p class="text-purple-800 font-semibold text-sm">📋 Total</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $summary['total'] ?? 0 }}</p>
                </div>
            </div>

            <!-- Attendance Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">#</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Kegiatan</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Tanggal</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($attendances as $attendance)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">{{ $attendance->event->title }}</td>
                                <td class="px-6 py-4 text-center text-sm">{{ $attendance->event->date->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                        @if($attendance->status === 'hadir') bg-green-100 text-green-800
                                        @elseif($attendance->status === 'izin') bg-yellow-100 text-yellow-800
                                        @elseif($attendance->status === 'sakit') bg-blue-100 text-blue-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ str_replace('_', ' ', ucfirst($attendance->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $attendance->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada data absensi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
