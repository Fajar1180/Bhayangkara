<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ✏️ Edit Materi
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

                <form method="POST" action="{{ route('materials.update', $material) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Judul -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Materi *</label>
                        <input type="text" name="title" value="{{ old('title', $material->title) }}" required
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500
                            @error('title') border-red-500 @else border-gray-300 @enderror">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                        <select name="category_id" required
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500
                            @error('category_id') border-red-500 @else border-gray-300 @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $material->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="description" rows="4"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500
                            @error('description') border-red-500 @else border-gray-300 @enderror">{{ old('description', $material->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Berkas/File -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">📎 Berkas (PDF, DOC, dsb)</label>
                        @if($material->file_path)
                            <div class="mb-3 p-3 bg-blue-50 rounded-lg border border-blue-200">
                                <p class="text-sm text-blue-800 font-semibold">Berkas Saat Ini:</p>
                                <p class="text-sm text-blue-700">{{ basename($material->file_path) }}</p>
                                <label class="text-sm text-blue-600 cursor-pointer mt-2 inline-block">
                                    <input type="checkbox" name="remove_file" class="mr-1"> Hapus berkas ini
                                </label>
                            </div>
                        @endif
                        <input type="file" name="file_path"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500
                            @error('file_path') border-red-500 @else border-gray-300 @enderror">
                        <p class="text-xs text-gray-500 mt-1">Max: 10MB. Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX</p>
                        <p class="text-xs text-gray-500">Kosongkan jika tidak ingin mengganti berkas</p>
                        @error('file_path')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tautan Eksternal -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">🔗 Tautan Eksternal (URL)</label>
                        <input type="url" name="link" value="{{ old('link', $material->link) }}"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500
                            @error('link') border-red-500 @else border-gray-300 @enderror"
                            placeholder="https://example.com">
                        <p class="text-xs text-gray-500 mt-1">Contoh: https://youtube.com/... atau https://drive.google.com/...</p>
                        @error('link')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-2 pt-6 border-t">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold">
                            💾 Simpan Perubahan
                        </button>
                        <a href="{{ route('materials.show', $material) }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 font-semibold">
                            ❌ Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
