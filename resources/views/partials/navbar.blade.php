<!-- Top Navigation Bar -->
<nav class="navbar sticky top-0 z-40">
    <div class="max-w-full mx-auto flex justify-between items-center">
        <!-- Logo & Brand -->
        <div class="navbar-brand">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; overflow: hidden; background: white;">
                <img src="{{ asset('images/logo.png') }}" alt="Saka Bhayangkara Logo" style="width: 100%; height: 100%; object-fit: contain;">
            </div>
            <div>
                <div style="font-size: 1.125rem; font-weight: 700; color: #0B1F3B; margin: 0;">SIAKAD</div>
                <div style="font-size: 0.75rem; color: #6B7280;">Saka Bhayangkara</div>
            </div>
        </div>

        <!-- Right Section -->
        <div class="flex items-center gap-4">
            @auth
                <!-- Role Badge -->
                <div style="padding: 0.35rem 0.75rem; background-color: #FEF3C7; border-radius: 9999px; display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; font-weight: 600;">
                    <i class="bi bi-badge-fill" style="color: #F4B400;"></i>
                    <span>
                        @if(auth()->user()->isAdmin())
                            Admin
                        @elseif(auth()->user()->isPembina())
                            Pembina
                        @else
                            Anggota
                        @endif
                    </span>
                </div>

                <!-- Profile Dropdown -->
                <div class="relative group">
                    <button class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100 transition-colors" style="color: #0B1F3B;">
                        <i class="bi bi-person-circle text-2xl"></i>
                        <span class="hidden sm:inline font-medium">{{ auth()->user()->name }}</span>
                        <i class="bi bi-chevron-down text-sm group-hover:rotate-180 transition-transform"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 first:rounded-t-lg flex items-center gap-2">
                            <i class="bi bi-person"></i> Edit Profil
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 last:rounded-b-lg flex items-center gap-2">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Mobile Menu Toggle -->
                <button type="button" @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded-lg hover:bg-gray-100" style="color: #0B1F3B;">
                    <i class="bi bi-list text-2xl"></i>
                </button>
            @endauth
        </div>
    </div>
</nav>
