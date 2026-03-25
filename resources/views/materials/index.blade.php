<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📚 Daftar Materi
            </h2>
            @if(auth()->user()->isPembina() || auth()->user()->isAdmin())
                <a href="{{ route('materials.create') }}" class="btn btn-primary">
                    + Unggah Materi
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                    <h3 class="text-red-800 font-semibold mb-2">Terjadi Kesalahan:</h3>
                    <ul class="text-red-700 list-disc list-inside">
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

            <!-- Filter by Category -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <form method="GET" class="flex gap-4 flex-wrap">
                    <input type="text" name="search" placeholder="Cari judul materi..."
                        class="flex-1 min-w-[200px] px-4 py-2 border border-gray-300 rounded-lg"
                        value="{{ request('search') }}">

                    <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        🔍 Cari
                    </button>
                </form>
            </div>

            <!-- Materials Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($materials as $material)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                        <!-- Header -->
                        <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-4">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-semibold text-lg">{{ $material->title }}</h3>
                                @if($material->type === 'file')
                                    <span class="text-sm bg-white bg-opacity-30 px-2 py-1 rounded">📄 File</span>
                                @elseif($material->type === 'link')
                                    <span class="text-sm bg-white bg-opacity-30 px-2 py-1 rounded">🔗 Link</span>
                                @else
                                    <span class="text-sm bg-white bg-opacity-30 px-2 py-1 rounded">📝 Teks</span>
                                @endif
                            </div>
                            <span class="text-xs bg-white bg-opacity-30 px-2 py-1 rounded inline-block">
                                {{ $material->category->name }}
                            </span>
                        </div>

                        <!-- Content -->
                        <div class="p-4">
                            @if($material->description)
                                <p class="text-gray-700 text-sm mb-3">
                                    {{ Str::limit($material->description, 100) }}
                                </p>
                            @endif

                            <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
                                <span>👤 {{ $material->creator->name }}</span>
                                <span>•</span>
                                <span>{{ $material->created_at->format('d M Y') }}</span>
                            </div>

                            <!-- Meta info -->
                            @if($material->type === 'link' && $material->link)
                                <div class="bg-gray-50 p-2 rounded text-xs text-gray-600 mb-3 truncate">
                                    🔗 {{ $material->link }}
                                </div>
                            @endif

                            <!-- Actions -->
                            <div class="flex gap-2 flex-wrap">
                                <a href="{{ route('materials.show', $material) }}" class="flex-1 px-3 py-2 bg-blue-100 text-blue-700 rounded text-sm hover:bg-blue-200 text-center font-semibold">
                                    👁️ Lihat
                                </a>

                                @if($material->type === 'file' && $material->file_path)
                                    <a href="{{ route('materials.download', $material) }}" class="flex-1 px-3 py-2 bg-green-100 text-green-700 rounded text-sm hover:bg-green-200 text-center font-semibold">
                                        ⬇️ Unduh
                                    </a>
                                @elseif($material->type === 'link' && $material->link)
                                    <a href="{{ $material->link }}" target="_blank" class="flex-1 px-3 py-2 bg-green-100 text-green-700 rounded text-sm hover:bg-green-200 text-center font-semibold">
                                        🔗 Buka
                                    </a>
                                @endif

                                @if(auth()->user()->isPembina() || auth()->user()->isAdmin())
                                    @if($material->created_by === auth()->id() || auth()->user()->isAdmin())
                                        <a href="{{ route('materials.edit', $material) }}" class="px-3 py-2 bg-yellow-100 text-yellow-700 rounded text-sm hover:bg-yellow-200">
                                            ✏️
                                        </a>
                                        <form action="{{ route('materials.destroy', $material) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Yakin hapus materi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-2 bg-red-100 text-red-700 rounded text-sm hover:bg-red-200">
                                                🗑️
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-gray-50 rounded-lg p-12 text-center text-gray-500">
                        <p class="text-lg">📭 Belum ada materi yang sesuai dengan filter</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($materials->hasPages())
                <div class="mt-8">
                    {{ $materials->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
