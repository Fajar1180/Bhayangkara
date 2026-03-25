<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Saka Bhayangkara - SIAKAD PKT</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: 'Poppins', sans-serif; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInRight { from { opacity: 0; transform: translateX(60px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-15px); } }
        @keyframes pulse-glow { 0%, 100% { box-shadow: 0 0 20px rgba(30, 58, 138, 0.4), 0 0 40px rgba(220, 38, 38, 0.2); } 50% { box-shadow: 0 0 30px rgba(30, 58, 138, 0.6), 0 0 60px rgba(220, 38, 38, 0.3); } }

        .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
        .animate-slideInRight { animation: slideInRight 1s ease-out forwards; }
        .animate-float { animation: float 3.5s ease-in-out infinite; }
        .animate-pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }

        .hero-gradient { background: linear-gradient(135deg, #1E3A8A 0%, #DC2626 50%, #FFFFFF 100%); }

        .btn-primary { background: linear-gradient(135deg, #1E3A8A, #DC2626); position: relative; overflow: hidden; }
        .btn-primary::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: rgba(255,255,255,0.2); transition: left 0.5s ease; }
        .btn-primary:hover::before { left: 100%; }

        .card-hover:hover { transform: translateY(-10px); box-shadow: 0 20px 50px rgba(30, 58, 138, 0.3); }
        .card-hover { transition: all 0.3s ease; }

        .nav-link::after { content: ''; position: absolute; bottom: -5px; left: 0; width: 0; height: 2px; background: #F59E0B; transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
        .nav-link { position: relative; }

        [style*="--delay-1"] { animation-delay: 0.1s; }
        [style*="--delay-2"] { animation-delay: 0.2s; }
        [style*="--delay-3"] { animation-delay: 0.3s; }
        [style*="--delay-4"] { animation-delay: 0.4s; }
        [style*="--delay-5"] { animation-delay: 0.5s; }
    </style>
</head>
<body class="bg-gray-50 overflow-x-hidden">
    <!-- Navbar -->
    <nav class="fixed top-0 w-full bg-white/95 backdrop-blur-lg z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-blue-700">Saka Bhayangkara</h1>
                        <p class="text-xs text-gray-500">Sistem Informasi Karang Taruna</p>
                    </div>
                </div>

                @if (Route::has('login'))
                    <div class="flex gap-3 items-center">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="nav-link text-sm font-semibold text-blue-700 hover:text-red-600 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="nav-link text-sm font-semibold text-blue-700 hover:text-red-600 transition">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-primary text-white px-6 py-2 rounded-lg text-sm font-semibold relative overflow-hidden transition">
                                    Daftar Gratis
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient pt-32 pb-24 md:pt-40 md:pb-32 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-white">
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 animate-fadeInUp">
                        Sistem Informasi  <br>
                        <span class="text-yellow-300">Karang Taruna Saka</span>
                    </h2>
                    <p class="text-lg md:text-xl mb-8 opacity-95 animate-fadeInUp" style="animation-delay: 0.2s;">
                        Kelola kegiatan, absensi, penilaian, dan materi pembelajaran Saka Bhayangkara dengan mudah, cepat, dan terukur.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 animate-fadeInUp" style="animation-delay: 0.3s;">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn-primary text-white px-8 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition">
                                    Buka Dashboard
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="btn-primary text-white px-8 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition">
                                    Mulai Sekarang
                                </a>
                                <a href="{{ route('login') }}" class="bg-white/20 hover:bg-white/30 text-white px-8 py-3 rounded-lg font-semibold text-center border-2 border-white transition">
                                    Masuk Akun
                                </a>
                            @else
                            @endauth
                        @endif
                    </div>
                </div>

                <!-- Right Illustration -->
                <div class="hidden md:flex justify-center items-center animate-slideInRight" style="animation-delay: 0.4s;">
                    <div class="relative w-full max-w-sm h-96">
                        <div class="absolute inset-0 bg-white/10 rounded-full blur-3xl"></div>

                        <!-- Main Shield -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-40 h-48 bg-gradient-to-b from-blue-400 to-blue-600 rounded-b-3xl shadow-2xl animate-float flex items-center justify-center text-6xl">
                                🛡️
                            </div>
                        </div>

                        <!-- Floating Icons -->
                        <div class="absolute top-5 -right-5 bg-yellow-300 rounded-full p-4 shadow-xl animate-float" style="animation-delay: 0.8s;">
                            <p class="text-3xl">📅</p>
                        </div>
                        <div class="absolute bottom-20 -left-8 bg-white rounded-full p-4 shadow-xl animate-float" style="animation-delay: 1s;">
                            <p class="text-3xl">📊</p>
                        </div>
                        <div class="absolute top-1/3 right-0 bg-red-300 rounded-full p-3 shadow-lg animate-float" style="animation-delay: 0.6s;">
                            <p class="text-2xl">✓</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-24 md:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12">
            <div class="text-center mb-16 animate-fadeInUp">
                <h3 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Fitur Lengkap</h3>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-700 to-red-600 mx-auto"></div>
                <p class="text-gray-600 text-lg mt-6 max-w-2xl mx-auto">Semua yang Anda butuhkan untuk mengelola Karang Taruna Saka Bhayangkara</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="card-hover bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-xl shadow-md" style="animation: fadeInUp 0.8s ease-out forwards; animation-delay: 0.2s;">
                    <div class="w-16 h-16 bg-blue-700 rounded-lg flex items-center justify-center text-white text-3xl mb-4">👥</div>
                    <h4 class="text-xl font-bold text-blue-700 mb-3">Manajemen Anggota</h4>
                    <p class="text-gray-700">Kelola data anggota dengan status keaktifan, profil, dan riwayat kegiatan.</p>
                </div>

                <!-- Feature 2 -->
                <div class="card-hover bg-gradient-to-br from-red-50 to-red-100 p-8 rounded-xl shadow-md" style="animation: fadeInUp 0.8s ease-out forwards; animation-delay: 0.3s;">
                    <div class="w-16 h-16 bg-red-600 rounded-lg flex items-center justify-center text-white text-3xl mb-4">📅</div>
                    <h4 class="text-xl font-bold text-red-600 mb-3">Kegiatan & Event</h4>
                    <p class="text-gray-700">Buat dan kelola kegiatan Karang Taruna dengan detail lengkap dan terkontrol.</p>
                </div>

                <!-- Feature 3 -->
                <div class="card-hover bg-gradient-to-br from-yellow-50 to-yellow-100 p-8 rounded-xl shadow-md" style="animation: fadeInUp 0.8s ease-out forwards; animation-delay: 0.4s;">
                    <div class="w-16 h-16 bg-yellow-500 rounded-lg flex items-center justify-center text-white text-3xl mb-4">📋</div>
                    <h4 class="text-xl font-bold text-yellow-700 mb-3">Absensi & Penilaian</h4>
                    <p class="text-gray-700">Catat absensi dan nilai peserta secara real-time untuk setiap kegiatan.</p>
                </div>

                <!-- Feature 4 -->
                <div class="card-hover bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-xl shadow-md" style="animation: fadeInUp 0.8s ease-out forwards; animation-delay: 0.5s;">
                    <div class="w-16 h-16 bg-green-600 rounded-lg flex items-center justify-center text-white text-3xl mb-4">📚</div>
                    <h4 class="text-xl font-bold text-green-600 mb-3">Materi Pembelajaran</h4>
                    <p class="text-gray-700">Bagikan dan kelola materi pembelajaran, file, dan resource untuk anggota.</p>
                </div>

                <!-- Feature 5 -->
                <div class="card-hover bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-xl shadow-md" style="animation: fadeInUp 0.8s ease-out forwards; animation-delay: 0.6s;">
                    <div class="w-16 h-16 bg-purple-600 rounded-lg flex items-center justify-center text-white text-3xl mb-4">📈</div>
                    <h4 class="text-xl font-bold text-purple-600 mb-3">Laporan & Analitik</h4>
                    <p class="text-gray-700">Lihat laporan komprehensif dan analisis performa Karang Taruna secara real-time.</p>
                </div>

                <!-- Feature 6 -->
                <div class="card-hover bg-gradient-to-br from-pink-50 to-pink-100 p-8 rounded-xl shadow-md" style="animation: fadeInUp 0.8s ease-out forwards; animation-delay: 0.7s;">
                    <div class="w-16 h-16 bg-pink-600 rounded-lg flex items-center justify-center text-white text-3xl mb-4">🔒</div>
                    <h4 class="text-xl font-bold text-pink-600 mb-3">Keamanan Data</h4>
                    <p class="text-gray-700">Sistem keamanan tingkat tinggi dengan enkripsi dan kontrol akses berbasis peran.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 md:py-32 bg-gradient-to-r from-blue-700 via-red-600 to-blue-700 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 md:px-8 lg:px-12 relative z-10 text-center" style="animation: fadeInUp 0.8s ease-out forwards;">
            <h3 class="text-4xl md:text-5xl font-bold text-white mb-6">Siap Bergabung?</h3>
            <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">Daftarkan diri Anda sekarang dan mulai mengelola Karang Taruna Saka Bhayangkara dengan lebih efisien dan profesional.</p>

            @if (Route::has('register'))
                @guest
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('register') }}" class="btn-primary text-white px-10 py-4 rounded-lg font-bold text-lg hover:shadow-2xl transition">
                            Daftar Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="bg-white text-blue-700 px-10 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition">
                            Sudah Punya Akun?
                        </a>
                    </div>
                @else
                    <a href="{{ url('/dashboard') }}" class="btn-primary text-white px-10 py-4 rounded-lg font-bold text-lg hover:shadow-2xl transition inline-block">
                        Buka Dashboard Sekarang
                    </a>
                @endguest
            @endif
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">🛡️ Saka Bhayangkara</h4>
                    <p class="text-sm">Sistem Informasi Karang Taruna terpadu untuk mengelola anggota, kegiatan, dan penilaian dengan efisien.</p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4">Fitur Utama</h4>
                    <ul class="text-sm space-y-2">
                        <li><a href="#" class="hover:text-white transition">📝 Manajemen Anggota</a></li>
                        <li><a href="#" class="hover:text-white transition">📅 Kegiatan & Event</a></li>
                        <li><a href="#" class="hover:text-white transition">📊 Laporan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4">Informasi</h4>
                    <p class="text-sm mb-2">Email: <a href="mailto:info@saka-bhayangkara.id" class="hover:text-white transition">info@saka-bhayangkara.id</a></p>
                    <p class="text-sm">Versi: 1.0.0 | Laravel 12</p>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-8 text-center text-sm">
                <p>&copy; 2026 Saka Bhayangkara SIAKAD. Hak Cipta Terlindungi. Dikembangkan untuk Karang Taruna Agen Wanita Polri.</p>
            </div>
        </div>
    </footer>

</body>
</html>
