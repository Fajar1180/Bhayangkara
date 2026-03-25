<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            👁️ Detail Penilaian
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-8">
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-gray-600 text-sm">📅 Kegiatan</p>
                        <p class="font-semibold">{{ $score->event->title }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">👤 Anggota</p>
                        <p class="font-semibold">{{ $score->member->user->name }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <p class="text-blue-600 text-sm font-semibold">🎯 Disiplin</p>
                        <p class="text-3xl font-bold text-blue-700">{{ $score->discipline }}</p>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-lg">
                        <p class="text-orange-600 text-sm font-semibold">🔥 Keaktifan</p>
                        <p class="text-3xl font-bold text-orange-700">{{ $score->activeness }}</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-green-600 text-sm font-semibold">🤝 Kerjasama</p>
                        <p class="text-3xl font-bold text-green-700">{{ $score->cooperation }}</p>
                    </div>
                </div>

                <div class="bg-purple-50 p-6 rounded-lg text-center mb-6">
                    <p class="text-purple-600 font-semibold">📊 Rata-rata</p>
                    <p class="text-4xl font-bold text-purple-700">{{ $score->average }}</p>
                </div>

                @if($score->notes)
                    <div class="mb-6">
                        <p class="text-gray-600 text-sm">📝 Catatan</p>
                        <p class="font-semibold">{{ $score->notes }}</p>
                    </div>
                @endif

                <div class="flex gap-2 pt-6 border-t">
                    <a href="{{ route('scores.edit', $score) }}" class="px-6 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                        ✏️ Edit
                    </a>
                    <a href="{{ route('scores.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                        ← Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
