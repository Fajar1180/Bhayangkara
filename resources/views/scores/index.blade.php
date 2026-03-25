<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-header-title">
                <i class="bi bi-star-fill"></i> Daftar Penilaian
            </h1>
            <p class="page-header-subtitle">Kelola penilaian kompetisi anggota</p>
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

                @if($scores->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full" style="min-width: 900px;">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-semibold">Kegiatan</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold">Anggota</th>
                                    <th class="px-6 py-3 text-center text-sm font-semibold">🎯 Disiplin</th>
                                    <th class="px-6 py-3 text-center text-sm font-semibold">🔥 Keaktifan</th>
                                    <th class="px-6 py-3 text-center text-sm font-semibold">🤝 Kerjasama</th>
                                    <th class="px-6 py-3 text-center text-sm font-semibold">📊 Rata-rata</th>
                                    <th class="px-6 py-3 text-center text-sm font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($scores as $score)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium">{{ $score->event->title }}</td>
                                        <td class="px-6 py-4">{{ $score->member->user->name }}</td>
                                        <td class="px-6 py-4 text-center"><span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800">{{ $score->discipline }}</span></td>
                                        <td class="px-6 py-4 text-center"><span class="px-3 py-1 rounded-full bg-orange-100 text-orange-800">{{ $score->activeness }}</span></td>
                                        <td class="px-6 py-4 text-center"><span class="px-3 py-1 rounded-full bg-green-100 text-green-800">{{ $score->cooperation }}</span></td>
                                        <td class="px-6 py-4 text-center font-bold">{{ $score->average }}</td>
                                        <td class="px-6 py-4 text-center text-sm">
                                            <a href="{{ route('scores.edit', $score) }}" class="text-blue-600 hover:underline">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        📭 Tidak ada data penilaian
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
