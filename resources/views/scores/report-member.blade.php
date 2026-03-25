<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 Laporan Penilaian - {{ $member->user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Average Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-blue-50 rounded-lg shadow p-6 border-l-4 border-blue-600">
                    <p class="text-blue-800 font-semibold text-sm">🎯 Rata-rata Disiplin</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $average['discipline'] ?? 0 }}</p>
                </div>
                <div class="bg-orange-50 rounded-lg shadow p-6 border-l-4 border-orange-600">
                    <p class="text-orange-800 font-semibold text-sm">🔥 Rata-rata Keaktifan</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $average['activeness'] ?? 0 }}</p>
                </div>
                <div class="bg-green-50 rounded-lg shadow p-6 border-l-4 border-green-600">
                    <p class="text-green-800 font-semibold text-sm">🤝 Rata-rata Kerjasama</p>
                    <p class="text-3xl font-bold text-green-600">{{ $average['cooperation'] ?? 0 }}</p>
                </div>
                <div class="bg-purple-50 rounded-lg shadow p-6 border-l-4 border-purple-600">
                    <p class="text-purple-800 font-semibold text-sm">📈 Rata-rata Total</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $average['total'] ?? 0 }}</p>
                </div>
            </div>

            <!-- Scores Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full" style="min-width: 900px;">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">#</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Kegiatan</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">🎯 Disiplin</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">🔥 Keaktifan</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">🤝 Kerjasama</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">📊 Rata-rata</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($scores as $score)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-medium">{{ $score->event->title }}</td>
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
                                <td class="px-6 py-4 text-center font-bold">
                                    <span class="px-3 py-1 rounded-full
                                        @if($score->average >= 85) bg-green-100 text-green-800
                                        @elseif($score->average >= 75) bg-yellow-100 text-yellow-800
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
                                    Tidak ada data penilaian
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
