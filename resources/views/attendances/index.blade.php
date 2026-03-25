<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-header-title">
                <i class="bi bi-clipboard-check"></i> Daftar Absensi
            </h1>
            <p class="page-header-subtitle">Kelola data presensi anggota dalam setiap kegiatan</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-8">
                <div class="mb-6">
                    <a href="{{ route('events.index') }}" class="text-blue-600 hover:underline">
                        ← Kembali ke Kegiatan
                    </a>
                </div>

                @if($attendances->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-semibold">Kegiatan</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold">Anggota</th>
                                    <th class="px-6 py-3 text-center text-sm font-semibold">Status</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold">Catatan</th>
                                    <th class="px-6 py-3 text-center text-sm font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($attendances as $attendance)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium">{{ $attendance->event->title }}</td>
                                        <td class="px-6 py-4">{{ $attendance->member->user->name }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                                @if($attendance->status === 'hadir') bg-green-100 text-green-800
                                                @elseif($attendance->status === 'izin') bg-yellow-100 text-yellow-800
                                                @elseif($attendance->status === 'sakit') bg-blue-100 text-blue-800
                                                @else bg-red-100 text-red-800
                                                @endif">
                                                {{ $statuses[$attendance->status] ?? ucfirst($attendance->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $attendance->notes ?? '-' }}</td>
                                        <td class="px-6 py-4 text-center text-sm">
                                            <a href="{{ route('attendances.edit', $attendance) }}" class="text-blue-600 hover:underline">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        📭 Tidak ada data absensi
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
