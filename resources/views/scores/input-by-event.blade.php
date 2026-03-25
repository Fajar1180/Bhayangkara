<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ⭐ Input Penilaian: {{ $event->title }}
            </h2>
            <a href="{{ route('events.show', $event) }}" class="text-blue-600 hover:underline">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Event Info -->
            <div class="bg-purple-50 border border-purple-200 rounded-lg p-6 mb-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal</p>
                        <p class="font-semibold">{{ $event->date->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Waktu</p>
                        <p class="font-semibold">{{ $event->start_time }} - {{ $event->end_time }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Lokasi</p>
                        <p class="font-semibold">{{ $event->location }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Pembina</p>
                        <p class="font-semibold">{{ $event->pembina->name }}</p>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                    <h3 class="text-red-800 font-semibold mb-2">Validasi Gagal:</h3>
                    <ul class="text-red-700 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 text-green-800">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <!-- Score Form -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <form method="POST" action="{{ route('scores.store-by-event', $event) }}" id="scoreForm">
                    @csrf

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full" style="min-width: 900px;">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 w-8">No</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Nama Anggota</th>
                                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">
                                        🎯 Disiplin<br><span class="text-xs font-normal">(0-100)</span>
                                    </th>
                                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">
                                        🔥 Keaktifan<br><span class="text-xs font-normal">(0-100)</span>
                                    </th>
                                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">
                                        🤝 Kerjasama<br><span class="text-xs font-normal">(0-100)</span>
                                    </th>
                                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">
                                        📊 Rata-rata
                                    </th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($members as $index => $member)
                                    @php
                                        $score = $event->scores()->where('member_id', $member->id)->first();
                                    @endphp
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            {{ $member->user->name }}
                                            <br>
                                            <span class="text-xs text-gray-500">{{ $member->user->email }}</span>
                                        </td>

                                        <!-- Discipline -->
                                        <td class="px-4 py-3">
                                            <input type="number" name="scores[{{ $member->id }}][discipline]"
                                                class="w-full px-2 py-1 border border-gray-300 rounded text-sm text-center"
                                                min="0" max="100" step="1"
                                                value="{{ $score?->discipline ?? old("scores.$member->id.discipline") }}"
                                                onchange="updateAverage(this)">
                                        </td>

                                        <!-- Activeness -->
                                        <td class="px-4 py-3">
                                            <input type="number" name="scores[{{ $member->id }}][activeness]"
                                                class="w-full px-2 py-1 border border-gray-300 rounded text-sm text-center"
                                                min="0" max="100" step="1"
                                                value="{{ $score?->activeness ?? old("scores.$member->id.activeness") }}"
                                                onchange="updateAverage(this)">
                                        </td>

                                        <!-- Cooperation -->
                                        <td class="px-4 py-3">
                                            <input type="number" name="scores[{{ $member->id }}][cooperation]"
                                                class="w-full px-2 py-1 border border-gray-300 rounded text-sm text-center"
                                                min="0" max="100" step="1"
                                                value="{{ $score?->cooperation ?? old("scores.$member->id.cooperation") }}"
                                                onchange="updateAverage(this)">
                                        </td>

                                        <!-- Average -->
                                        <td class="px-4 py-3 text-center text-sm font-semibold text-gray-900">
                                            <span class="average-value">-</span>
                                        </td>

                                        <!-- Notes -->
                                        <td class="px-4 py-3">
                                            <input type="text" name="scores[{{ $member->id }}][notes]"
                                                class="w-full px-2 py-1 border border-gray-300 rounded text-sm"
                                                placeholder="Catatan (opsional)"
                                                value="{{ $score?->notes ?? old("scores.$member->id.notes") }}">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                            📭 Belum ada anggota terdaftar
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary -->
                    <div class="bg-gray-50 p-6 border-t">
                        <p class="text-sm text-gray-600 mb-4">
                            Total Anggota: <strong>{{ $members->count() }}</strong>
                        </p>
                        <div class="flex gap-3">
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
                                ✅ Simpan Penilaian
                            </button>
                            <a href="{{ route('events.show', $event) }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-semibold">
                                ❌ Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Guidelines -->
            <div class="mt-6 bg-blue-50 rounded-lg p-4">
                <p class="text-sm font-semibold text-blue-900 mb-3">📌 Panduan Penilaian:</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-blue-800">
                    <div>
                        <strong>🎯 Disiplin</strong><br>
                        Ketaatan terhadap peraturan dan jadwal
                    </div>
                    <div>
                        <strong>🔥 Keaktifan</strong><br>
                        Partisipasi dalam kegiatan dan diskusi
                    </div>
                    <div>
                        <strong>🤝 Kerjasama</strong><br>
                        Kemampuan bekerja dalam tim
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateAverage(inputElement) {
            // Find the row containing this input
            const row = inputElement.closest('tr');

            // Get all three score inputs
            const discipline = parseFloat(row.querySelector('input[name*="[discipline]"]').value) || 0;
            const activeness = parseFloat(row.querySelector('input[name*="[activeness]"]').value) || 0;
            const cooperation = parseFloat(row.querySelector('input[name*="[cooperation]"]').value) || 0;

            // Calculate average
            const average = ((discipline + activeness + cooperation) / 3).toFixed(1);

            // Update display
            row.querySelector('.average-value').textContent = average;
        }

        // Initialize on page load
        document.querySelectorAll('input[type="number"]').forEach(input => {
            updateAverage(input);
        });
    </script>
</x-app-layout>
