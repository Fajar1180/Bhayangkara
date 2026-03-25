<!-- Sidebar Navigation - Saka Bhayangkara Theme -->
<aside class="w-64 min-h-screen shadow-lg" style="background: linear-gradient(135deg, #0B1F3B 0%, #1F3A6B 100%); position: relative;">
    <!-- Close Button for Mobile -->
    <button @click="open = false" class="md:hidden absolute top-4 right-4 text-white p-2 rounded-lg hover:bg-white hover:bg-opacity-10">
        <i class="bi bi-x-lg text-xl"></i>
    </button>

    <!-- Logo Section -->
    <div class="p-6 border-b border-yellow-500 border-opacity-20">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
            <div class="w-12 h-12 rounded-lg bg-yellow-400 bg-opacity-10 flex items-center justify-center group-hover:bg-opacity-20 transition-all">
                <x-application-logo class="h-8 w-auto" style="fill: #F4B400;" />
            </div>
            <div>
                <p class="font-bold text-white text-lg">SIAKAD</p>
                <p class="text-xs" style="color: #F4B400;">Saka Bhayangkara</p>
            </div>
        </a>
    </div>

    <!-- Main Navigation -->
    <nav class="mt-8 px-4 space-y-2">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 {{ request()->routeIs('dashboard') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('dashboard') ? 'border-color: #F4B400;' : '' }}">
            <i class="bi bi-speedometer2 text-lg" style="{{ request()->routeIs('dashboard') ? 'color: #F4B400;' : '' }}"></i>
            <span class="font-medium">Dashboard</span>
        </a>

        <!-- Admin Menu -->
        @if(auth()->user()->isAdmin())
            <div class="mt-6">
                <p class="px-4 text-xs font-bold uppercase tracking-wider" style="color: #F4B400; opacity: 0.7;">Manajemen</p>

                <a href="{{ route('members.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 mt-2 {{ request()->routeIs('members.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('members.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-people-fill text-lg" style="{{ request()->routeIs('members.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Anggota</span>
                </a>

                <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 {{ request()->routeIs('events.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('events.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-calendar-event text-lg" style="{{ request()->routeIs('events.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Kegiatan</span>
                </a>

                <a href="{{ route('attendances.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 {{ request()->routeIs('attendances.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('attendances.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-clipboard-check text-lg" style="{{ request()->routeIs('attendances.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Presensi</span>
                </a>

                <a href="{{ route('scores.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 {{ request()->routeIs('scores.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('scores.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-star-fill text-lg" style="{{ request()->routeIs('scores.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Penilaian</span>
                </a>

                <a href="{{ route('materials.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 {{ request()->routeIs('materials.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('materials.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-book-fill text-lg" style="{{ request()->routeIs('materials.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Materi</span>
                </a>
            </div>

            <!-- Reports Section -->
            <div class="mt-6">
                <p class="px-4 text-xs font-bold uppercase tracking-wider" style="color: #F4B400; opacity: 0.7;">Laporan</p>

                <a href="{{ route('reports.member') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 mt-2 {{ request()->routeIs('reports.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('reports.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-file-earmark-pdf text-lg" style="{{ request()->routeIs('reports.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Laporan Anggota</span>
                </a>
            </div>
        @endif

        <!-- Pembina Menu -->
        @if(auth()->user()->isPembina() && !auth()->user()->isAdmin())
            <div class="mt-6">
                <p class="px-4 text-xs font-bold uppercase tracking-wider" style="color: #F4B400; opacity: 0.7;">Aktivitas</p>

                <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 mt-2 {{ request()->routeIs('events.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('events.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-calendar-event text-lg" style="{{ request()->routeIs('events.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Kegiatan</span>
                </a>

                <a href="{{ route('attendances.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 {{ request()->routeIs('attendances.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('attendances.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-clipboard-check text-lg" style="{{ request()->routeIs('attendances.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Presensi</span>
                </a>

                <a href="{{ route('scores.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 {{ request()->routeIs('scores.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('scores.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-star-fill text-lg" style="{{ request()->routeIs('scores.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Penilaian</span>
                </a>

                <a href="{{ route('materials.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 {{ request()->routeIs('materials.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('materials.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-book-fill text-lg" style="{{ request()->routeIs('materials.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Materi</span>
                </a>
            </div>
        @endif

        <!-- Anggota Menu -->
        @if(auth()->user()->isAnggota() && !auth()->user()->isPembina() && !auth()->user()->isAdmin())
            <div class="mt-6">
                <p class="px-4 text-xs font-bold uppercase tracking-wider" style="color: #F4B400; opacity: 0.7;">Akademis</p>

                <a href="{{ route('materials.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 mt-2 {{ request()->routeIs('materials.*') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('materials.*') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-book-fill text-lg" style="{{ request()->routeIs('materials.*') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Materi</span>
                </a>

                <a href="{{ route('attendances.report-member', auth()->user()->member) }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 {{ request()->routeIs('attendances.report-member') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('attendances.report-member') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-check-circle text-lg" style="{{ request()->routeIs('attendances.report-member') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Kehadiran Saya</span>
                </a>

                <a href="{{ route('scores.report-member', auth()->user()->member) }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all text-white hover:bg-white hover:bg-opacity-10 {{ request()->routeIs('scores.report-member') ? 'bg-yellow-400 bg-opacity-20 border-l-4' : 'border-l-4 border-transparent' }}" style="{{ request()->routeIs('scores.report-member') ? 'border-color: #F4B400;' : '' }}">
                    <i class="bi bi-graph-up text-lg" style="{{ request()->routeIs('scores.report-member') ? 'color: #F4B400;' : '' }}"></i>
                    <span class="font-medium">Nilai Saya</span>
                </a>
            </div>
        @endif
    </nav>

    <!-- User Profile Section - Bottom -->
    <div class="absolute bottom-0 w-full border-t border-yellow-500 border-opacity-20">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-4 text-white hover:bg-white hover:bg-opacity-10 transition-all">
            <i class="bi bi-person-circle text-xl"></i>
            <span class="font-medium">{{ Auth::user()->name }}</span>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="border-t border-yellow-500 border-opacity-20">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-4 text-white hover:bg-white hover:bg-opacity-10 transition-all">
                <i class="bi bi-box-arrow-right text-xl"></i>
                <span class="font-medium">Keluar</span>
            </button>
        </form>
    </div>
</aside>
