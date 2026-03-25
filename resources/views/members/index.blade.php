<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="page-header-title">
                    <i class="bi bi-people-fill"></i> Manajemen Anggota
                </h1>
                <p class="page-header-subtitle">Kelola data dan status semua anggota Saka Bhayangkara</p>
            </div>
            <a href="{{ route('members.create') }}" class="btn btn-accent">
                <i class="bi bi-plus-lg"></i> Tambah Anggota
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <!-- Search & Filter -->
        <div class="card mb-6">
            <form method="GET" class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" placeholder="Cari nama atau email..."
                           class="form-control w-full"
                           value="{{ request('search') }}">
                </div>
                <div class="w-full sm:w-48">
                    <select name="status" class="form-select w-full">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Cari
                </button>
            </form>
        </div>

        <!-- Members Table -->
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 25%;"><i class="bi bi-person"></i> Nama</th>
                            <th style="width: 25%;"><i class="bi bi-envelope"></i> Email</th>
                            <th style="width: 15%;"><i class="bi bi-hash"></i> NIA/NIS</th>
                            <th style="width: 15%;"><i class="bi bi-toggle2-on"></i> Status</th>
                            <th style="width: 20%;" class="text-center"><i class="bi bi-gear"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                            <tr>
                                <td class="font-medium">{{ $member->user->name }}</td>
                                <td class="text-sm" style="color: var(--color-text-secondary);">{{ $member->user->email }}</td>
                                <td class="font-mono">{{ $member->nia_nis ?? '-' }}</td>
                                <td>
                                    @if($member->status === 'active')
                                        <span class="badge badge-success">
                                            <i class="bi bi-check-circle"></i> Aktif
                                        </span>
                                    @else
                                        <span class="badge" style="background-color: #FEE2E2; color: #EF4444;">
                                            <i class="bi bi-x-circle"></i> Tidak Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('members.show', $member) }}" class="btn btn-sm btn-primary" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-accent" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('members.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8">
                                    <i class="bi bi-inbox text-4xl opacity-30 block mb-2"></i>
                                    <p style="color: var(--color-text-secondary);">Tidak ada data anggota</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($members->hasPages())
            <div class="mt-6">
                {{ $members->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
