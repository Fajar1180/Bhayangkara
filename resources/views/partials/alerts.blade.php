<!-- Flash Messages & Validation Errors -->
<div class="space-y-4">
    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success animate-slideDown">
            <span class="icon"><i class="bi bi-check-circle-fill"></i></span>
            <div class="flex-1">
                <div class="alert-heading">Berhasil</div>
                <div>{{ session('success') }}</div>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    <!-- Error Alert -->
    @if(session('error'))
        <div class="alert alert-danger animate-slideDown">
            <span class="icon"><i class="bi bi-exclamation-circle-fill"></i></span>
            <div class="flex-1">
                <div class="alert-heading">Terjadi Kesalahan</div>
                <div>{{ session('error') }}</div>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    <!-- Warning Alert -->
    @if(session('warning'))
        <div class="alert alert-warning animate-slideDown">
            <span class="icon"><i class="bi bi-exclamation-triangle-fill"></i></span>
            <div class="flex-1">
                <div class="alert-heading">Peringatan</div>
                <div>{{ session('warning') }}</div>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    <!-- Info Alert -->
    @if(session('info'))
        <div class="alert alert-info animate-slideDown">
            <span class="icon"><i class="bi bi-info-circle-fill"></i></span>
            <div class="flex-1">
                <div class="alert-heading">Informasi</div>
                <div>{{ session('info') }}</div>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="alert alert-danger animate-slideDown">
            <span class="icon"><i class="bi bi-exclamation-triangle-fill"></i></span>
            <div class="flex-1">
                <div class="alert-heading">Validasi Gagal</div>
                <ul style="margin: var(--space-2) 0 0 0; padding-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif
</div>
