<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                👤 Detail Anggota: {{ $member->user->name }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('members.edit', $member) }}" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                    ✏️ Edit
                </a>
                <form action="{{ route('members.destroy', $member) }}" method="POST" class="inline"
                    onsubmit="return confirm('Yakin hapus anggota ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        🗑️ Hapus
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 text-green-800">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <!-- Profile Card -->
            <div class="bg-white rounded-lg shadow p-8 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                    <!-- Foto -->
                    <div class="text-center">
                        @if($member->photo_path)
                            <img src="{{ asset('storage/' . $member->photo_path) }}" alt="Foto"
                                class="w-48 h-48 rounded-lg object-cover mx-auto mb-4 shadow">
                        @else
                            <div class="w-48 h-48 rounded-lg bg-gray-200 mx-auto mb-4 flex items-center justify-center text-gray-400">
                                📷
                            </div>
                        @endif
                        <p class="text-sm text-gray-500">Foto Profil</p>
                    </div>

                    <!-- Info Dasar -->
                    <div class="md:col-span-2">
                        <div class="mb-6">
                            <h3 class="text-3xl font-bold text-gray-900">{{ $member->user->name }}</h3>
                            <p class="text-gray-600 mt-1">📧 {{ $member->user->email }}</p>
                            <p class="text-gray-600">
                                @if($member->user->active)
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm font-semibold">
                                        ✅ Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-sm font-semibold">
                                        ❌ Nonaktif
                                    </span>
                                @endif
                            </p>
                        </div>

                        <!-- Details Grid -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <p class="text-sm text-gray-600">🆔 NIA/NIS</p>
                                <p class="font-semibold">{{ $member->nia_nis ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">📍 Tempat Lahir</p>
                                <p class="font-semibold">{{ $member->birth_place ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">📅 Tanggal Lahir</p>
                                <p class="font-semibold">{{ $member->birth_date?->format('d M Y') ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">📱 No HP</p>
                                <p class="font-semibold">{{ $member->phone ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">📆 Bergabung</p>
                                <p class="font-semibold">{{ $member->joined_date?->format('d M Y') ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">🏷️ Status</p>
                                <p class="font-semibold capitalize">{{ $member->status }}</p>
                            </div>
                        </div>

                        @if($member->address)
                            <div>
                                <p class="text-sm text-gray-600">🏠 Alamat</p>
                                <p class="font-semibold">{{ $member->address }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 pt-6 border-t flex gap-2 flex-wrap">
                    <form method="POST" action="{{ route('members.reset-password', $member) }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded hover:bg-orange-700 text-sm"
                            onclick="return confirm('Reset password ke 12345678?');">
                            🔑 Reset Password
                        </button>
                    </form>
                    <form method="POST" action="{{ route('members.toggle-status', $member) }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                            {{ $member->status === 'active' ? '❌ Nonaktifkan' : '✅ Aktifkan' }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Tabs for Attendance & Scores -->
            <div class="bg-white rounded-lg shadow">
                <div class="border-b flex gap-4 p-6">
                    <button class="tab-btn active px-4 py-2 border-b-2 border-blue-600 text-blue-600 font-semibold"
                        onclick="switchTab('attendance')">
                        📋 Absensi ({{ $attendances->total() }})
                    </button>
                    <button class="tab-btn px-4 py-2 border-b-2 border-transparent text-gray-600 font-semibold hover:text-blue-600"
                        onclick="switchTab('scores')">
                        ⭐ Penilaian ({{ $scores->total() }})
                    </button>
                </div>

                <!-- Attendance Tab -->
                <div id="attendance-tab" class="tab-content p-6">
                    @if($attendances->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-semibold">Kegiatan</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">Tanggal</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">Status</th>
                                        <th class="px-4 py-2 text-left text-sm font-semibold">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendances as $attendance)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3 font-medium">
                                                {{ $attendance->event->title }}
                                            </td>
                                            <td class="px-4 py-3 text-center text-sm">
                                                {{ $attendance->event->date->format('d M Y') }}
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
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $attendances->links() }}
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            📭 Belum ada data absensi
                        </div>
                    @endif
                </div>

                <!-- Scores Tab -->
                <div id="scores-tab" class="tab-content hidden p-6">
                    @if($scores->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full" style="min-width: 700px;">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-semibold">Kegiatan</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">🎯 Disiplin</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">🔥 Keaktifan</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">🤝 Kerjasama</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold">📊 Rata-rata</th>
                                        <th class="px-4 py-2 text-left text-sm font-semibold">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($scores as $score)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3 font-medium">
                                                {{ $score->event->title }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 font-semibold">
                                                    {{ $score->discipline }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-800 font-semibold">
                                                    {{ $score->activeness }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 font-semibold">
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
                        <div class="mt-4">
                            {{ $scores->links() }}
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            📭 Belum ada data penilaian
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
