<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 Laporan Data Anggota
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-8 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pilih Anggota</h3>
                <form method="GET" class="flex gap-4">
                    <select name="member_id" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ $selectedMember?->id === $member->id ? 'selected' : '' }}>
                                {{ $member->user->name }} ({{ $member->nia_nis ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                        Tampilkan
                    </button>
                </form>
            </div>

            @if($selectedMember)
                <!-- Member Profile -->
                <div class="bg-white rounded-lg shadow p-8 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Left: Photo & Basic Info -->
                        <div class="text-center">
                            @if($selectedMember->photo_path)
                                <img src="{{ asset('storage/' . $selectedMember->photo_path) }}" alt="Foto"
                                    class="w-48 h-48 rounded-lg object-cover mx-auto mb-4 shadow">
                            @else
                                <div class="w-48 h-48 rounded-lg bg-gray-200 mx-auto mb-4 flex items-center justify-center text-gray-400">
                                    📷
                                </div>
                            @endif
                            <h3 class="text-2xl font-bold text-gray-900">{{ $selectedMember->user->name }}</h3>
                            <p class="text-gray-600 text-sm mt-1">{{ $selectedMember->user->email }}</p>
                        </div>

                        <!-- Right: Detail Info -->
                        <div class="md:col-span-2">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600">🆔 NIA/NIS</p>
                                    <p class="font-semibold">{{ $selectedMember->nia_nis ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">📍 Tempat Lahir</p>
                                    <p class="font-semibold">{{ $selectedMember->birth_place ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">📅 Tanggal Lahir</p>
                                    <p class="font-semibold">{{ $selectedMember->birth_date?->format('d M Y') ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">📱 No HP</p>
                                    <p class="font-semibold">{{ $selectedMember->phone ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">📆 Bergabung</p>
                                    <p class="font-semibold">{{ $selectedMember->joined_date?->format('d M Y') ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">🏷️ Status</p>
                                    <p class="font-semibold capitalize">
                                        @if($selectedMember->status === 'active')
                                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm font-semibold">
                                                ✅ Aktif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-sm font-semibold">
                                                ❌ {{ ucfirst($selectedMember->status) }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @if($selectedMember->address)
                                <div class="mt-4">
                                    <p class="text-sm text-gray-600">🏠 Alamat</p>
                                    <p class="font-semibold">{{ $selectedMember->address }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Attendance Summary -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">📋 Ringkasan Absensi</h4>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                                <span class="font-medium text-green-800">✅ Hadir</span>
                                <span class="text-2xl font-bold text-green-600">{{ $attendanceSummary['hadir'] ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
                                <span class="font-medium text-yellow-800">⏸️ Izin</span>
                                <span class="text-2xl font-bold text-yellow-600">{{ $attendanceSummary['izin'] ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                                <span class="font-medium text-blue-800">🏥 Sakit</span>
                                <span class="text-2xl font-bold text-blue-600">{{ $attendanceSummary['sakit'] ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                                <span class="font-medium text-red-800">❌ Alpa</span>
                                <span class="text-2xl font-bold text-red-600">{{ $attendanceSummary['alpa'] ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-gray-100 rounded-lg border-2 border-gray-300">
                                <span class="font-bold text-gray-800">📊 Total</span>
                                <span class="text-2xl font-bold text-gray-800">{{ $attendanceSummary['total'] ?? 0 }}</span>
                            </div>
                        </div>
                        @if($attendanceSummary['total'] > 0)
                            <div class="mt-4 pt-4 border-t text-sm text-gray-600">
                                <p>Persentase kehadiran: <span class="font-bold text-green-600">
                                    {{ round(($attendanceSummary['hadir'] / $attendanceSummary['total']) * 100, 1) }}%
                                </span></p>
                                <p>Tingkat ketidakhadiran: <span class="font-bold text-red-600">
                                    {{ round((($attendanceSummary['alpa'] + $attendanceSummary['sakit']) / $attendanceSummary['total']) * 100, 1) }}%
                                </span></p>
                            </div>
                        @endif
                    </div>

                    <!-- Score Average -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">⭐ Rata-rata Penilaian</h4>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                                <span class="font-medium text-blue-800">🎯 Disiplin</span>
                                <div class="text-right">
                                    <span class="text-2xl font-bold text-blue-600">{{ $scoreAverage['discipline'] ?? 0 }}</span>
                                    <div class="w-24 h-2 bg-gray-200 rounded-full mt-1">
                                        <div class="h-full bg-blue-600 rounded-full" style="width: {{ (($scoreAverage['discipline'] ?? 0) / 100) * 100 }}%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-orange-50 rounded-lg">
                                <span class="font-medium text-orange-800">🔥 Keaktifan</span>
                                <div class="text-right">
                                    <span class="text-2xl font-bold text-orange-600">{{ $scoreAverage['activeness'] ?? 0 }}</span>
                                    <div class="w-24 h-2 bg-gray-200 rounded-full mt-1">
                                        <div class="h-full bg-orange-600 rounded-full" style="width: {{ (($scoreAverage['activeness'] ?? 0) / 100) * 100 }}%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                                <span class="font-medium text-green-800">🤝 Kerjasama</span>
                                <div class="text-right">
                                    <span class="text-2xl font-bold text-green-600">{{ $scoreAverage['cooperation'] ?? 0 }}</span>
                                    <div class="w-24 h-2 bg-gray-200 rounded-full mt-1">
                                        <div class="h-full bg-green-600 rounded-full" style="width: {{ (($scoreAverage['cooperation'] ?? 0) / 100) * 100 }}%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg border-2 border-purple-300">
                                <span class="font-bold text-purple-800">📈 Rata-rata</span>
                                <span class="text-2xl font-bold text-purple-600">{{ $scoreAverage['total'] ?? 0 }}</span>
                            </div>
                        </div>
                        @if(($scoreAverage['total'] ?? 0) > 0)
                            <div class="mt-4 pt-4 border-t text-sm text-gray-600">
                                <p>Predikat:
                                    <span class="font-bold
                                        @if($scoreAverage['total'] >= 85) text-green-600
                                        @elseif($scoreAverage['total'] >= 75) text-yellow-600
                                        @else text-red-600
                                        @endif
                                    ">
                                        @if($scoreAverage['total'] >= 85)
                                            ⭐⭐⭐ Sangat Baik
                                        @elseif($scoreAverage['total'] >= 75)
                                            ⭐⭐ Baik
                                        @else
                                            ⭐ Cukup
                                        @endif
                                    </span>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Export Options -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">📥 Opsi Export</h4>
                    <div class="flex gap-2 flex-wrap">
                        <a href="{{ route('reports.member-export', ['member_id' => $selectedMember->id, 'format' => 'pdf']) }}"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">
                            📄 Export PDF
                        </a>
                        <a href="{{ route('reports.member-export', ['member_id' => $selectedMember->id, 'format' => 'excel']) }}"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-semibold">
                            📊 Export Excel
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <div class="text-6xl mb-4">📭</div>
                    <h3 class="text-lg font-semibold text-gray-800">Pilih anggota untuk melihat laporan</h3>
                    <p class="text-gray-600 mt-2">Gunakan dropdown di atas untuk memilih anggota dan tampilkan laporan detailnya.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
