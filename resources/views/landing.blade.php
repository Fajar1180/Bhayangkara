<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Saka Bhayangkara - SIAKAD PKT</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'police-blue': '#1E3A8A',
                        'police-red': '#DC2626',
                        'scout-gold': '#F59E0B',
                    },
                    animation: {
                        'bounce-slow': 'bounce 2s infinite',
                        'float': 'float 3s ease-in-out infinite',
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Poppins', sans-serif; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(60px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(-2deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }
        @keyframes glow {
            0%, 100% { box-shadow: 0 0 20px rgba(30, 58, 138, 0.4), 0 0 40px rgba(220, 38, 38, 0.2); }
            50% { box-shadow: 0 0 30px rgba(30, 58, 138, 0.6), 0 0 60px rgba(220, 38, 38, 0.3); }
        }
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
        .animate-slideInRight { animation: slideInRight 1s ease-out forwards; }
        .animate-float { animation: float 4s ease-in-out infinite; }
        .animate-glow { animation: glow 2s ease-in-out infinite; }

        .hero-gradient {
            background: linear-gradient(135deg, #1E3A8A 0%, #DC2626 50%, #FFFFFF 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-pattern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .shield-icon {
            width: 120px;
            height: 140px;
            background: linear-gradient(135deg, #1E3A8A, #DC2626);
            border-radius: 10px 10px 30px 30px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 60px;
            font-weight: bold;
            box-shadow: 0 10px 40px rgba(30, 58, 138, 0.5);
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(30, 58, 138, 0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, #1E3A8A, #DC2626);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.2);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .nav-link {
            position: relative;
            display: inline-block;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #F59E0B;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        [style*="--delay-1"] { animation-delay: 0.1s; }
        [style*="--delay-2"] { animation-delay: 0.2s; }
        [style*="--delay-3"] { animation-delay: 0.3s; }
        [style*="--delay-4"] { animation-delay: 0.4s; }
    </style>
</head>
<body class="bg-gray-50 overflow-x-hidden">
    <!-- Navbar -->
    <nav class="fixed top-0 w-full bg-white/95 backdrop-blur-lg z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-police-blue">Saka Bhayangkara</h1>
                        <p class="text-xs text-gray-600">SIAKAD PKT</p>
                    </div>
                </div>

                @if (Route::has('login'))
                    <div class="flex gap-3 items-center">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="nav-link text-sm font-semibold text-police-blue hover:text-police-red transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="nav-link text-sm font-semibold text-police-blue hover:text-police-red transition">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-primary text-white px-6 py-2 rounded-lg text-sm font-semibold relative overflow-hidden transition">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient hero-pattern mt-20 pt-20 pb-16 md:pt-32 md:pb-24 relative">
        <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-white z-10">
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 animate-fadeInUp" style="--delay-1: 0.1s; animation-delay: 0.1s;">
                        Sistem Informasi <br>
                        <span class="text-scout-gold">Karang Taruna</span>
                    </h2>
                    <p class="text-lg md:text-xl mb-8 opacity-90 animate-fadeInUp" style="animation-delay: 0.2s;">
                        Kelola kegiatan, absensi, penilaian, dan materi pembelajaran Saka Bhayangkara dengan mudah dan efisien.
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
                                    Masuk
                                </a>
                            @else
                            @endauth
                        @endif
                    </div>
                </div>

                <!-- Right Illustration -->
                <div class="hidden md:flex justify-center items-center animate-slideInRight" style="animation-delay: 0.4s;">
                    <div class="relative w-full max-w-sm">
                        <!-- Decorative Circle -->
                        <div class="absolute inset-0 bg-white/10 rounded-full blur-3xl"></div>

                        <!-- Shield -->
                        <div class="shield-icon animate-float" style="margin: 0 auto; animation-delay: 0.5s;">
                            🛡️
                        </div>

                        <!-- Floating badges -->
                        <div class="absolute top-10 -right-10 bg-white rounded-full p-4 shadow-xl animate-float" style="animation-delay: 0.8s;">
                            <p class="text-2xl">📊</p>
                        </div>
                        <div class="absolute bottom-20 -left-10 bg-scout-gold/20 rounded-full p-4 shadow-xl animate-float" style="animation-delay: 1s;">
                            <p class="text-2xl">📋</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 md:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12">
            <div class="text-center mb-16 animate-fadeInUp">
                <h3 class="text-3xl md:text-4xl font-bold text-police-blue mb-4">Fitur Unggulan</h3>
                <div class="w-20 h-1 bg-gradient-to-r from-police-blue to-police-red mx-auto mb-6"></div>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">Kelola semua aspek Karang Taruna Saka Bhayangkara dalam satu platform terpadu</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature Card 1 -->
                <div class="card-hover bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-xl shadow-md transition duration-300 animate-fadeInUp" style="animation-delay: 0.2s;">
                    <div class="w-16 h-16 bg-police-blue rounded-lg flex items-center justify-center text-white text-3xl mb-4">📝</div>
                    <h4 class="text-xl font-bold text-police-blue mb-3">Manajemen Anggota</h4>
                    <p class="text-gray-700">Kelola data anggota, profil, dan status keaktifan dengan mudah dan terorganisir.</p>
                </div>

                <!-- Feature Card 2 -->
                <div class="card-hover bg-gradient-to-br from-red-50 to-red-100 p-8 rounded-xl shadow-md transition duration-300 animate-fadeInUp" style="animation-delay: 0.3s;">
                    <div class="w-16 h-16 bg-police-red rounded-lg flex items-center justify-center text-white text-3xl mb-4">📅</div>
                    <h4 class="text-xl font-bold text-police-red mb-3">Kegiatan & Event</h4>
                    <p class="text-gray-700">Buat, kelola, dan pantau semua kegiatan Karang Taruna dengan sistem terpadu.</p>
                </div>

                <!-- Feature Card 3 -->
                <div class="card-hover bg-gradient-to-br from-amber-50 to-amber-100 p-8 rounded-xl shadow-md transition duration-300 animate-fadeInUp" style="animation-delay: 0.4s;">
                    <div class="w-16 h-16 bg-scout-gold rounded-lg flex items-center justify-center text-white text-3xl mb-4">📊</div>
                    <h4 class="text-xl font-bold text-amber-700 mb-3">Absensi & Penilaian</h4>
                    <p class="text-gray-700">Catat absensi dan nilai anggota secara real-time untuk setiap kegiatan.</p>
                </div>

                <!-- Feature Card 4 -->
                <div class="card-hover bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-xl shadow-md transition duration-300 animate-fadeInUp" style="animation-delay: 0.5s;">
                    <div class="w-16 h-16 bg-purple-600 rounded-lg flex items-center justify-center text-white text-3xl mb-4">📚</div>
                    <h4 class="text-xl font-bold text-purple-700 mb-3">Materi Pembelajaran</h4>
                    <p class="text-gray-700">Bagikan dan kelola materi pembelajaran, file, dan resource pembelajaran anggota.</p>
                </div>

                <!-- Feature Card 5 -->
                <div class="card-hover bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-xl shadow-md transition duration-300 animate-fadeInUp" style="animation-delay: 0.6s;">
                    <div class="w-16 h-16 bg-green-600 rounded-lg flex items-center justify-center text-white text-3xl mb-4">📈</div>
                    <h4 class="text-xl font-bold text-green-700 mb-3">Laporan & Analitik</h4>
                    <p class="text-gray-700">Buat laporan komprehensif dan analisis performa Karang Taruna secara real-time.</p>
                </div>

                <!-- Feature Card 6 -->
                <div class="card-hover bg-gradient-to-br from-pink-50 to-pink-100 p-8 rounded-xl shadow-md transition duration-300 animate-fadeInUp" style="animation-delay: 0.7s;">
                    <div class="w-16 h-16 bg-pink-600 rounded-lg flex items-center justify-center text-white text-3xl mb-4">🔐</div>
                    <h4 class="text-xl font-bold text-pink-700 mb-3">Keamanan Data</h4>
                    <p class="text-gray-700">Sistem keamanan tingkat tinggi dengan enkripsi dan kontrol akses berbasis peran.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 md:py-32 bg-gradient-to-r from-police-blue via-police-red to-police-blue relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 md:px-8 lg:px-12 relative z-10 text-center animate-fadeInUp">
            <h3 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">
                Siap Bergabung?
            </h3>
            <p class="text-lg md:text-xl text-white/90 mb-10 max-w-2xl mx-auto">
                Daftarkan diri Anda sekarang dan mulai kelola Karang Taruna Saka Bhayangkara dengan lebih efisien.
            </p>

            @if (Route::has('register'))
                @guest
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('register') }}" class="btn-primary text-white px-10 py-4 rounded-lg font-bold text-lg hover:shadow-2xl transition">
                            Daftar Gratis
                        </a>
                        <a href="{{ route('login') }}" class="bg-white text-police-blue px-10 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition">
                            Sudah Punya Akun? Masuk
                        </a>
                    </div>
                @else
                    <a href="{{ url('/dashboard') }}" class="btn-primary text-white px-10 py-4 rounded-lg font-bold text-lg hover:shadow-2xl transition inline-block">
                        Buka Dashboard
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
                    <h4 class="text-white font-bold mb-4">Saka Bhayangkara</h4>
                    <p class="text-sm">Sistem Informasi Karang Taruna terpadu untuk mengelola anggota, kegiatan, dan penilaian.</p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4">Fitur</h4>
                    <ul class="text-sm space-y-2">
                        <li><a href="#" class="hover:text-white transition">Manajemen Anggota</a></li>
                        <li><a href="#" class="hover:text-white transition">Kegiatan & Event</a></li>
                        <li><a href="#" class="hover:text-white transition">Laporan & Analitik</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4">Kontak</h4>
                    <p class="text-sm">Email: info@saka-bhayangkara.id</p>
                    <p class="text-sm">Telepon: +62 21 XXXX XXXX</p>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-8 text-center text-sm">
                <p>&copy; 2026 Saka Bhayangkara SIAKAD. Hak Cipta Terlindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scroll and animations
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fadeInUp');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.card-hover').forEach(el => observer.observe(el));
    </script>
</body>
</html>
