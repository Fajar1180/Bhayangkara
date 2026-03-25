<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            👁️ Detail Absensi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-8">
                <div class="Grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <p class="text-gray-600 text-sm">📅 Kegiatan</p>
                        <p class="font-semibold">{{ $attendance->event->title }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">👤 Anggota</p>
                        <p class="font-semibold">{{ $attendance->member->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">📊 Status</p>
                        <p class="font-semibold">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                @if($attendance->status === 'hadir') bg-green-100 text-green-800
                                @elseif($attendance->status === 'izin') bg-yellow-100 text-yellow-800
                                @elseif($attendance->status === 'sakit') bg-blue-100 text-blue-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ str_replace('_', ' ', ucfirst($attendance->status)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">📝 Catatan</p>
                        <p class="font-semibold">{{ $attendance->notes ?? '-' }}</p>
                    </div>
                </div>

                <div class="flex gap-2 pt-6 border-t">
                    <a href="{{ route('attendances.edit', $attendance) }}" class="px-6 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                        ✏️ Edit
                    </a>
                    <a href="{{ route('attendances.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                        ← Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
