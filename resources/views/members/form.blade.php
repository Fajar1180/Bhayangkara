@php
    $isEdit = isset($member) && $member;
    $member = $member ?? new \App\Models\Member();
@endphp

<form action="{{ $isEdit ? route('members.update', $member) : route('members.store') }}"
    method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if($isEdit)
        @method('PATCH')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Pilih Role (Create Only) -->
        @if(!$isEdit)
        <div class="form-group">
            <label class="form-label required">Pilih Role</label>
            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                <option value="">-- Pilih Role --</option>
                <option value="anggota" {{ old('role') === 'anggota' ? 'selected' : '' }}>
                    👤 Anggota
                </option>
                <option value="pembina" {{ old('role') === 'pembina' ? 'selected' : '' }}>
                    👨‍🏫 Pembina/Supervisor
                </option>
            </select>
            @error('role')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>
        @endif

        <!-- Nama Lengkap -->
        <div class="form-group">
            <label class="form-label required">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $member?->user?->name ?? '') }}" required
                class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label class="form-label required">Email</label>
            <input type="email" name="email" value="{{ old('email', $member?->user?->email ?? '') }}"
                {{ $isEdit ? 'readonly' : 'required' }}
                class="form-control @error('email') is-invalid @enderror"
                style="{{ $isEdit ? 'background-color: var(--color-bg-tertiary);' : '' }}">
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
            @if($isEdit)
                <div class="form-help">Email tidak dapat diubah</div>
            @endif
        </div>

        <!-- NIA/NIS -->
        <div class="form-group">
            <label class="form-label">NIA/NIS</label>
            <input type="text" name="nia_nis" value="{{ old('nia_nis', $member?->nia_nis ?? '') }}"
                class="form-control @error('nia_nis') is-invalid @enderror">
            @error('nia_nis')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Tempat Lahir -->
        <div class="form-group">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" name="birth_place" value="{{ old('birth_place', $member?->birth_place ?? '') }}"
                class="form-control @error('birth_place') is-invalid @enderror">
            @error('birth_place')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Tanggal Lahir -->
        <div class="form-group">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="birth_date" value="{{ old('birth_date', $member?->birth_date?->format('Y-m-d') ?? '') }}"
                class="form-control @error('birth_date') is-invalid @enderror">
            @error('birth_date')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- No HP -->
        <div class="form-group">
            <label class="form-label">No HP</label>
            <input type="tel" name="phone" value="{{ old('phone', $member?->phone ?? '') }}"
                class="form-control @error('phone') is-invalid @enderror">
            @error('phone')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Tanggal Bergabung -->
        <div class="form-group">
            <label class="form-label">Tanggal Bergabung</label>
            <input type="date" name="joined_date" value="{{ old('joined_date', $member?->joined_date?->format('Y-m-d') ?? '') }}"
                class="form-control @error('joined_date') is-invalid @enderror">
            @error('joined_date')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Status (Edit Only) -->
        @if($isEdit)
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                <option value="active" {{ old('status', $member?->status) === 'active' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="inactive" {{ old('status', $member?->status) === 'inactive' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
                <option value="alumni" {{ old('status', $member?->status) === 'alumni' ? 'selected' : '' }}>
                    Alumni
                </option>
            </select>
            @error('status')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>
        @endif
    </div>

    <!-- Alamat -->
    <div class="form-group">
        <label class="form-label">Alamat</label>
        <textarea name="address" rows="3" class="form-textarea @error('address') is-invalid @enderror">{{ old('address', $member?->address ?? '') }}</textarea>
        @error('address')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <!-- Foto -->
    <div class="form-group">
        <label class="form-label">Foto Profil</label>
        @if($isEdit && $member?->photo_path)
            <div class="mb-4">
                <p class="form-help">Foto Saat Ini:</p>
                <img src="{{ asset('storage/' . $member->photo_path) }}" alt="Foto" class="w-32 h-32 rounded object-cover border border-gray-300">
            </div>
        @endif
        <input type="file" name="photo_path" accept="image/*" class="form-control @error('photo_path') is-invalid @enderror">
        <div class="form-help">Format: JPG, PNG (Max: 2MB)</div>
        @error('photo_path')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <!-- Action Buttons -->
    <div class="card-footer">
        <a href="{{ route('members.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-lg"></i> Batal
        </a>
        <button type="submit" class="btn btn-accent">
            <i class="bi bi-check-lg"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambah User' }}
        </button>
    </div>
</form>
