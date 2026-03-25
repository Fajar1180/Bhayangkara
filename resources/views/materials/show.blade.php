<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📖 Detail Materi - {{ $material->title }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('materials.edit', $material) }}" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                    ✏️ Edit
                </a>
                <form action="{{ route('materials.destroy', $material) }}" method="POST" class="inline"
                    onsubmit="return confirm('Yakin hapus materi ini?');">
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
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 text-green-800">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow p-8 mb-6">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $material->title }}</h1>
                    <div class="flex gap-4 text-sm text-gray-600">
                        <p>📁 {{ $material->category->name ?? 'Tanpa Kategori' }}</p>
                        <p>👤 {{ $material->creator->name }}</p>
                        <p>📅 {{ $material->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-8 p-6 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold text-gray-800 mb-3">📝 Deskripsi</h3>
                    <p class="text-gray-700 leading-relaxed">
                        {{ $material->description ?? 'Tidak ada deskripsi' }}
                    </p>
                </div>

                <!-- Content Section -->
                <div class="mb-8">
                    @if($material->file_path)
                        <h3 class="font-semibold text-gray-800 mb-3">📎 Berkas</h3>
                        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <p class="text-sm text-gray-600 mb-3">File tersedia untuk diunduh:</p>
                            <a href="{{ asset('storage/' . $material->file_path) }}"
                               download
                               class="inline-block px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold">
                                📥 Unduh Berkas
                            </a>
                            <p class="text-xs text-gray-500 mt-2">
                                File: {{ basename($material->file_path) }}
                            </p>
                        </div>
                    @endif

                    @if($material->link)
                        <h3 class="font-semibold text-gray-800 mb-3">🔗 Tautan Eksternal</h3>
                        <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                            <p class="text-sm text-gray-600 mb-3">Akses materi melalui tautan:</p>
                            <a href="{{ $material->link }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-block px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-semibold">
                                🌐 Buka Tautan
                            </a>
                            <p class="text-xs text-gray-500 mt-2 break-all">
                                {{ Str::limit($material->link, 60) }}
                            </p>
                        </div>
                    @endif

                    @if(!$material->file_path && !$material->link)
                        <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                            <p class="text-yellow-800 text-sm">
                                ⚠️ Materi ini hanya memiliki deskripsi tanpa berkas atau tautan.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Metadata -->
                <div class="pt-6 border-t">
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                        <div>
                            <p class="font-semibold text-gray-700">Dibuat Oleh</p>
                            <p>{{ $material->creator->name }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700">Tanggal Pembaruan</p>
                            <p>{{ $material->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('materials.index') }}" class="text-blue-600 hover:underline">
                    ← Kembali ke Daftar Materi
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
