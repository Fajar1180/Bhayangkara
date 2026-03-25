<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Dashboard Header with Back Button -->
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="font-bold text-4xl leading-tight flex items-center gap-3 mb-2" style="color: #FFFFFF;">
                        <i class="bi bi-speedometer2 text-4xl"></i>
                        Dashboard Saka Bhayangkara
                    </h1>
                    <p class="text-gray-200">👋 Selamat datang, <span class="font-semibold" style="color: #F4B400;">{{ auth()->user()->name }}</span></p>
                </div>
                <a href="javascript:window.location.reload();" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold transition-all transform hover:scale-105 flex-shrink-0" style="background-color: #F4B400; color: #0B1F3B;" onmouseover="this.style.backgroundColor='#FFc033'" onmouseout="this.style.backgroundColor='#F4B400'">
                    <i class="bi bi-arrow-clockwise text-lg"></i>
                    <span>Refresh</span>
                </a>
            </div>
            @if(auth()->user()->isAdmin())
                <!-- Admin Dashboard -->
                <div class="space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <x-card icon="bi bi-people-fill" title="Total Anggota" subtitle="Anggota aktif sistem">
                        {{ $total_members ?? 0 }}
                    </x-card>
                    <x-card icon="bi bi-calendar-event" title="Kegiatan Aktif" subtitle="Kegiatan berlangsung">
                        {{ $total_events ?? 0 }}
                    </x-card>
                    <x-card icon="bi bi-check-circle" title="Kegiatan Selesai" subtitle="Kegiatan terarsipkan">
                        {{ $total_events_finished ?? 0 }}
                    </x-card>
                    <x-card icon="bi bi-book-fill" title="Total Materi" subtitle="Materi pembelajaran">
                        {{ $total_materials ?? 0 }}
                    </x-card>
                    </div>

                    <!-- Recent Events Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2">
                            <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border-t-4 border-blue-900 p-6" style="border-top-color: #0B1F3B;">
                            <h3 class="text-lg font-bold mb-4 flex items-center gap-2" style="color: #0B1F3B;">
                                <i class="bi bi-calendar-check"></i> Kegiatan Terbaru
                            </h3>
                            @forelse($recent_events ?? [] as $event)
                                <a href="{{ route('events.show', $event) }}" class="flex justify-between items-center py-4 px-3 rounded-lg hover:bg-gray-50 transition-colors border-b last:border-b-0 group">
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800 group-hover:translate-x-1 transition-transform">{{ $event->title }}</p>
                                        <p class="text-sm text-gray-500 flex items-center gap-2 mt-1">
                                            <i class="bi bi-calendar"></i> {{ $event->date->format('d M Y') }}
                                            <i class="bi bi-geo-alt"></i> {{ $event->location }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <x-badge :type="$event->status === 'published' ? 'published' : ($event->status === 'draft' ? 'draft' : 'finished')" icon="bi bi-tag-fill">
                                            {{ $event->status_label ?? ucfirst($event->status) }}
                                        </x-badge>
                                        <i class="bi bi-chevron-right text-gray-400 group-hover:translate-x-1 transition-transform"></i>
                                    </div>
                                </a>
                            @empty
                                <p class="text-center py-8 text-gray-500">
                                    <i class="bi bi-inbox text-4xl opacity-30"></i>
                                    <p class="mt-2">Belum ada kegiatan</p>
                                </p>
                            @endforelse
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="space-y-4">
                            <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border-t-4 border-yellow-500 p-6" style="border-top-color: #F4B400;">
                            <h3 class="font-bold mb-4 flex items-center gap-2" style="color: #0B1F3B;">
                                <i class="bi bi-lightning"></i> Akses Cepat
                            </h3>
                            <div class="space-y-2">
                                <a href="{{ route('members.index') }}" class="flex items-center gap-2 p-3 rounded-lg hover:bg-gray-100 transition-colors text-gray-700">
                                    <i class="bi bi-people-fill text-lg" style="color: #0B1F3B;"></i>
                                    <span class="font-medium">Kelola Anggota</span>
                                </a>
                                <a href="{{ route('events.index') }}" class="flex items-center gap-2 p-3 rounded-lg hover:bg-gray-100 transition-colors text-gray-700">
                                    <i class="bi bi-calendar-event text-lg" style="color: #0B1F3B;"></i>
                                    <span class="font-medium">Buat Kegiatan</span>
                                </a>
                                <a href="{{ route('materials.index') }}" class="flex items-center gap-2 p-3 rounded-lg hover:bg-gray-100 transition-colors text-gray-700">
                                    <i class="bi bi-book-fill text-lg" style="color: #0B1F3B;"></i>
                                    <span class="font-medium">Upload Materi</span>
                                </a>
                                <a href="{{ route('scores.index') }}" class="flex items-center gap-2 p-3 rounded-lg hover:bg-gray-100 transition-colors text-gray-700">
                                    <i class="bi bi-star-fill text-lg" style="color: #0B1F3B;"></i>
                                    <span class="font-medium">Lihat Nilai</span>
                                </a>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br rounded-lg shadow-lg p-6 text-white backdrop-blur-sm" style="background: linear-gradient(135deg, rgba(11, 31, 59, 0.95) 0%, rgba(31, 58, 107, 0.95) 100%);">
                            <h4 class="font-bold mb-2 flex items-center gap-2">
                                <i class="bi bi-info-circle"></i> Tips
                            </h4>
                            <p class="text-sm leading-relaxed">Gunakan sidebar untuk navigasi penuh atau akses cepat di atas untuk fungsi utama.</p>
                        </div>
                    </div>
                    </div>

                @elseif(auth()->user()->isPembina())
                    <!-- Pembina Dashboard -->
                    <div class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <x-card icon="bi bi-calendar-event" title="Kegiatan Saya" subtitle="Kegiatan yang dibimbing">
                            {{ count($my_events ?? []) }}
                        </x-card>
                        <x-card icon="bi bi-people-fill" title="Total Anggota" subtitle="Anggota pembinaan">
                            {{ $total_members ?? 0 }}
                        </x-card>
                        <x-card icon="bi bi-book-fill" title="Materi Saya" subtitle="Materi pembelajaran">
                            {{ count($recent_materials ?? []) }}
                        </x-card>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border-t-4 border-blue-900 p-6" style="border-top-color: #0B1F3B;">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2" style="color: #0B1F3B;">
                            <i class="bi bi-calendar-check"></i> Kegiatan Saya
                        </h3>
                        @forelse($my_events ?? [] as $event)
                            <a href="{{ route('events.show', $event) }}" class="flex justify-between items-center py-3 px-2 rounded hover:bg-gray-50 transition-colors border-b last:border-b-0 group">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 group-hover:translate-x-1 transition-transform">{{ $event->title }}</p>
                                    <p class="text-sm text-gray-500 flex items-center gap-1 mt-1"><i class="bi bi-calendar"></i> {{ $event->date->format('d M Y') }}</p>
                                </div>
                                <x-badge :type="$event->status === 'published' ? 'published' : ($event->status === 'draft' ? 'draft' : 'finished')" icon="bi bi-tag-fill">
                                    {{ $event->status_label ?? ucfirst($event->status) }}
                                </x-badge>
                            </a>
                        @empty
                            <p class="text-center py-6 text-gray-500">
                                <i class="bi bi-inbox text-3xl opacity-30"></i>
                                <p class="mt-2">Belum ada kegiatan</p>
                            </p>
                        @endforelse
                            </div>

                            <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border-t-4 border-blue-900 p-6" style="border-top-color: #0B1F3B;">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2" style="color: #0B1F3B;">
                            <i class="bi bi-book"></i> Materi Terbaru
                        </h3>
                        @forelse($recent_materials ?? [] as $material)
                            <a href="{{ route('materials.show', $material) }}" class="flex justify-between items-center py-3 px-2 rounded hover:bg-gray-50 transition-colors border-b last:border-b-0 group">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 group-hover:translate-x-1 transition-transform">{{ $material->title }}</p>
                                    <p class="text-sm text-gray-500"><i class="bi bi-folder"></i> {{ $material->category->name ?? 'Tanpa Kategori' }}</p>
                                </div>
                                <i class="bi bi-chevron-right text-gray-400 group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        @empty
                            <p class="text-center py-6 text-gray-500">
                                <i class="bi bi-inbox text-3xl opacity-30"></i>
                                <p class="mt-2">Belum ada materi</p>
                            </p>
                        @endforelse
                            </div>
                        </div>
                    </div>

                @else
                    <!-- Anggota Dashboard -->
                    <div class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <x-card icon="bi bi-check-circle" title="Kehadiran" subtitle="Tercatat">
                                {{ count($my_attendances ?? []) }}
                            </x-card>
                            <x-card icon="bi bi-star" title="Nilai Diterima" subtitle="Selesai dinilai">
                                {{ count($my_scores ?? []) }}
                            </x-card>
                            <x-card icon="bi bi-calendar-range" title="Kegiatan Mendatang" subtitle="Akan datang">
                                {{ count($upcoming_events ?? []) }}
                            </x-card>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border-t-4 border-blue-900 p-6" style="border-top-color: #0B1F3B;">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2" style="color: #0B1F3B;">
                            <i class="bi bi-check-circle"></i>
                            <a href="{{ route('attendances.report-member', auth()->user()->member) }}" class="hover:opacity-70">
                                Kehadiran Saya
                            </a>
                        </h3>
                        @forelse($my_attendances ?? [] as $attendance)
                            <a href="{{ route('attendances.report-member', auth()->user()->member) }}" class="flex justify-between items-center py-3 px-2 rounded hover:bg-gray-50 transition-colors border-b last:border-b-0 group">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 group-hover:translate-x-1 transition-transform">{{ $attendance->event->title }}</p>
                                    <p class="text-sm text-gray-500"><i class="bi bi-calendar"></i> {{ $attendance->event->date->format('d M Y') }}</p>
                                </div>
                                <x-badge :type="$attendance->status === 'hadir' ? 'active' : ($attendance->status === 'izin' ? 'gray' : ($attendance->status === 'sakit' ? 'yellow' : 'red'))" icon="bi bi-tag-fill">
                                    {{ $attendance->status_label ?? ucfirst($attendance->status) }}
                                </x-badge>
                            </a>
                        @empty
                            <p class="text-center py-6 text-gray-500">
                                <i class="bi bi-inbox text-3xl opacity-30"></i>
                                <p class="mt-2">Belum ada data kehadiran</p>
                            </p>
                        @endforelse
                            </div>

                            <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border-t-4 border-blue-900 p-6" style="border-top-color: #0B1F3B;">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2" style="color: #0B1F3B;">
                            <i class="bi bi-star"></i>
                            <a href="{{ route('scores.report-member', auth()->user()->member) }}" class="hover:opacity-70">
                                Nilai Saya
                            </a>
                        </h3>
                        @forelse($my_scores ?? [] as $score)
                            <a href="{{ route('scores.report-member', auth()->user()->member) }}" class="flex justify-between items-center py-3 px-2 rounded hover:bg-gray-50 transition-colors border-b last:border-b-0 group">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 group-hover:translate-x-1 transition-transform">{{ $score->event->title }}</p>
                                    <p class="text-sm text-gray-500">Rata-rata: <span class="font-semibold" style="color: #F4B400;">{{ number_format($score->average, 1) }}</span></p>
                                </div>
                                <div class="text-2xl font-bold" style="color: #0B1F3B;">{{ round($score->average) }}</div>
                            </a>
                        @empty
                            <p class="text-center py-6 text-gray-500">
                                <i class="bi bi-inbox text-3xl opacity-30"></i>
                                <p class="mt-2">Belum ada nilai</p>
                            </p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-gradient-to-br rounded-lg shadow-lg p-6 text-white backdrop-blur-sm mt-6" style="background: linear-gradient(135deg, rgba(11, 31, 59, 0.95) 0%, rgba(31, 58, 107, 0.95) 100%);">
                    <h3 class="font-bold mb-4 flex items-center gap-2">
                        <i class="bi bi-book"></i> Materi Pembelajaran
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($available_materials ?? [] as $material)
                            <a href="{{ route('materials.show', $material) }}" class="bg-white/10 hover:bg-white/20 transition-all rounded-lg p-4 border border-white/20 backdrop-blur-sm">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <p class="font-medium">{{ $material->title }}</p>
                                        <p class="text-sm text-white/80 mt-1"><i class="bi bi-folder"></i> {{ $material->category->name ?? 'Tanpa Kategori' }}</p>
                                    </div>
                                    <i class="bi bi-chevron-right text-white/50"></i>
                                </div>
                            </a>
                        @empty
                            <p class="col-span-full text-center py-4 text-white/70">Belum ada materi tersedia</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
