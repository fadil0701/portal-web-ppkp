<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pusat Pelayanan Kesehatan Pegawai')</title>
    <meta name="description" content="@yield('description', 'Pusat Pelayanan Kesehatan Pegawai - Pelayanan Kesehatan Terbaik untuk Pegawai Negeri dan Swasta')">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .hospital-green {
            background-color: #10b981;
        }
        .hospital-blue {
            background-color: #3b82f6;
        }
        .text-hospital-green {
            color: #10b981;
        }
        .text-hospital-blue {
            color: #3b82f6;
        }
        .border-hospital-green {
            border-color: #10b981;
        }
        .hover\:bg-hospital-green:hover {
            background-color: #059669;
        }
        .hover\:bg-hospital-blue:hover {
            background-color: #2563eb;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white-600 shadow-lg">
        <!-- Top Bar -->
        <div class="bg-hospital-green text-dark py-2">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center text-sm">
                    <div class="flex items-center space-x-6">
                        <span><i class="fas fa-phone mr-2"></i>(021) 12345678</span>
                        <span><i class="fas fa-mobile-alt mr-2"></i>+6281234567890</span>
                        <span><i class="fas fa-envelope mr-2"></i>info@pusatkesehatanpegawai.go.id</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="#" class="hover:text-gray-200"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="hover:text-gray-200"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="hover:text-gray-200"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Navigation -->
        <nav class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="bg-hospital-green text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-hospital text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Pusat Pelayanan Kesehatan Pegawai</h1>
                        <p class="text-sm text-gray-600">Provisi DKI Jakarta</p>
                    </div>
                </div>
                
                <!-- Navigation Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-hospital-green font-medium">Home</a>
                    
                    <!-- About Dropdown -->
                    <div class="relative group">
                        <a href="{{ route('about.index') }}" class="text-gray-700 hover:text-hospital-green font-medium flex items-center">
                            Tentang Kami
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </a>
                        <div class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                            <div class="py-2">
                                <a href="{{ route('about.profil') }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-hospital-green">
                                    <i class="fas fa-building mr-3 text-hospital-green"></i>Profil PPKP
                                </a>
                                <a href="{{ route('about.struktur') }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-hospital-green">
                                    <i class="fas fa-sitemap mr-3 text-hospital-green"></i>Struktur Organisasi
                                </a>
                                <a href="{{ route('about.visimisi') }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-hospital-green">
                                    <i class="fas fa-bullseye mr-3 text-hospital-green"></i>Visi & Misi
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <a href="#services" class="text-gray-700 hover:text-hospital-green font-medium">Pelayanan</a>
                    <a href="{{ route('doctors.index') }}" class="text-gray-700 hover:text-hospital-green font-medium">Dokter</a>
                    <a href="{{ route('clinic-locations.index') }}" class="text-gray-700 hover:text-hospital-green font-medium">Lokasi Klinik</a>
                    <a href="#contact" class="text-gray-700 hover:text-hospital-green font-medium">Kontak</a>
                    <a href="/admin/login" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-600 font-medium">
                        <i class="fas fa-cog mr-2"></i>Login
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-700" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4">
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-hospital-green font-medium py-2">Home</a>
                    
                    <!-- About Mobile Menu -->
                    <div class="space-y-1">
                        <div class="text-gray-700 font-medium py-2 flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>Tentang Kami
                        </div>
                        <div class="ml-4 space-y-1">
                            <a href="{{ route('about.profil') }}" class="block text-gray-600 hover:text-hospital-green py-1">
                                <i class="fas fa-building mr-2"></i>Profil PPKP
                            </a>
                            <a href="{{ route('about.struktur') }}" class="block text-gray-600 hover:text-hospital-green py-1">
                                <i class="fas fa-sitemap mr-2"></i>Struktur Organisasi
                            </a>
                            <a href="{{ route('about.visimisi') }}" class="block text-gray-600 hover:text-hospital-green py-1">
                                <i class="fas fa-bullseye mr-2"></i>Visi & Misi
                            </a>
                        </div>
                    </div>
                    
                    <a href="#services" class="text-gray-700 hover:text-hospital-green font-medium py-2">Pelayanan</a>
                    <a href="{{ route('doctors.index') }}" class="text-gray-700 hover:text-hospital-green font-medium py-2">Dokter</a>
                    <a href="{{ route('clinic-locations.index') }}" class="text-gray-700 hover:text-hospital-green font-medium py-2">Lokasi Klinik</a>
                    <a href="#contact" class="text-gray-700 hover:text-hospital-green font-medium py-2">Kontak</a>
                    <a href="/admin" class="bg-hospital-blue text-white px-4 py-2 rounded-lg hover:bg-blue-600 font-medium text-center">
                        <i class="fas fa-cog mr-2"></i>Admin
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Hospital Info -->
                <div>
                    <div class="flex items-center mb-4">
                        <div class="bg-hospital-green text-white p-2 rounded-lg mr-3">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <h3 class="text-xl font-bold">PPKP DKI Jakarta</h3>
                    </div>
                    <p class="text-gray-300 mb-4">PPKP DKI Jakarta menyediakan pelayanan kesehatan terbaik untuk masyarakat Jakarta.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-facebook text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-instagram text-xl"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Link Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">Home</a></li>
                        <li><a href="#about" class="text-gray-300 hover:text-white">Tentang Kami</a></li>
                        <li><a href="#services" class="text-gray-300 hover:text-white">Pelayanan</a></li>
                        <li><a href="{{ route('doctors.index') }}" class="text-gray-300 hover:text-white">Dokter</a></li>
                        <li><a href="#contact" class="text-gray-300 hover:text-white">Kontak</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Layanan</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">Rawat Jalan</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Rawat Inap</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">IGD 24 Jam</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Medical Check Up</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Laboratorium</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <div class="space-y-2">
                        <p class="text-gray-300"><i class="fas fa-map-marker-alt mr-2"></i>Jl. Pegawai Sehat No. 1, Jakarta Pusat, DKI Jakarta</p>
                        <p class="text-gray-300"><i class="fas fa-phone mr-2"></i>(021) 12345678</p>
                        <p class="text-gray-300"><i class="fas fa-mobile-alt mr-2"></i>+6281234567890</p>
                        <p class="text-gray-300"><i class="fas fa-envelope mr-2"></i>info@pusatkesehatanpegawai.go.id</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-300">&copy; {{ date('Y') }} Pusat Pelayanan Kesehatan Pegawai. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        }
    </script>
    
    @stack('scripts')
</body>
</html>
