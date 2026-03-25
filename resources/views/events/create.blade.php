<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($event) ? '✏️ Edit Kegiatan' : '➕ Buat Kegiatan Baru' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-8">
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

                <form method="POST" action="{{ isset($event) ? route('events.update', $event) : route('events.store') }}">
                    @csrf
                    @if(isset($event))
                        @method('PATCH')
                    @endif

                    <!-- Judul -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            📌 Judul Kegiatan *
                        </label>
                        <input type="text" name="title" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                            placeholder="Contoh: Latihan Kepemimpinan Dasar"
                            value="{{ old('title', $event->title ?? '') }}" required>
                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            📅 Tanggal Kegiatan *
                        </label>
                        <input type="date" name="date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                            value="{{ old('date', isset($event) ? $event->date->format('Y-m-d') : '') }}" required>
                        @error('date')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Waktu Mulai & Selesai -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">
                                ⏰ Waktu Mulai *
                            </label>
                            <input type="time" name="start_time" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                value="{{ old('start_time', $event->start_time ?? '') }}" required>
                            @error('start_time')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">
                                ⏰ Waktu Selesai *
                            </label>
                            <input type="time" name="end_time" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                value="{{ old('end_time', $event->end_time ?? '') }}" required>
                            @error('end_time')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Lokasi -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            📍 Lokasi Kegiatan *
                        </label>
                        <input type="text" name="location" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                            placeholder="Contoh: Aula Pangkalan"
                            value="{{ old('location', $event->location ?? '') }}" required>
                        @error('location')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            📝 Deskripsi Kegiatan
                        </label>
                        <textarea name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                            placeholder="Deskripsi & materi kegiatan...">{{ old('description', $event->description ?? '') }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            🏷️ Status Kegiatan *
                        </label>
                        <div class="flex gap-6">
                            <label class="flex items-center">
                                <input type="radio" name="status" value="draft"
                                    {{ old('status', $event->status ?? 'draft') === 'draft' ? 'checked' : '' }} class="mr-2">
                                <span>Draft (Belum dipublikasikan)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="status" value="published"
                                    {{ old('status', $event->status ?? '') === 'published' ? 'checked' : '' }} class="mr-2">
                                <span>Dipublikasikan (Anggota bisa lihat)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="status" value="finished"
                                    {{ old('status', $event->status ?? '') === 'finished' ? 'checked' : '' }} class="mr-2">
                                <span>Selesai</span>
                            </label>
                        </div>
                        @error('status')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-6 border-t">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                            {{ isset($event) ? '💾 Simpan Perubahan' : '✅ Buat Kegiatan' }}
                        </button>
                        <a href="{{ route('events.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-semibold">
                            ❌ Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
