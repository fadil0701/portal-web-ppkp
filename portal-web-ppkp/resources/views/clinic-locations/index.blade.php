@extends('layouts.app')

@section('title', '16 Lokasi Klinik - Pusat Pelayanan Kesehatan Pegawai')
@section('description', 'Temukan 16 lokasi klinik Pusat Pelayanan Kesehatan Pegawai di berbagai wilayah Jakarta dan sekitarnya.')

@section('content')
<!-- Hero Section -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-4">16 Lokasi Klinik</h1>
            <p class="text-xl mb-6">Pusat Pelayanan Kesehatan Pegawai</p>
            <p class="text-lg">Temukan klinik terdekat untuk pelayanan kesehatan pegawai</p>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <form action="{{ route('clinic-locations.search') }}" method="GET" class="bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Cari Klinik Terdekat</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kota</label>
                        <select name="city" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-hospital-green focus:border-transparent">
                            <option value="">Pilih Kota</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kecamatan</label>
                        <input type="text" name="district" value="{{ request('district') }}" placeholder="Masukkan kecamatan" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-hospital-green focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama klinik atau alamat" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-hospital-green focus:border-transparent">
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button type="submit" class="bg-hospital-green text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-600 transition duration-300">
                        <i class="fas fa-search mr-2"></i>Cari Klinik
                    </button>
                    <button type="button" onclick="findNearestClinic()" class="border-2 border-hospital-green text-hospital-green px-8 py-3 rounded-lg font-semibold hover:bg-hospital-green hover:text-white transition duration-300">
                        <i class="fas fa-location-arrow mr-2"></i>Klinik Terdekat
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Locations Grid -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Daftar Lokasi Klinik</h2>
            <p class="text-gray-600">16 lokasi klinik siap melayani kesehatan pegawai</p>
        </div>
        
        @if($locations->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($locations as $location)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $location->name }}</h3>
                                <p class="text-sm text-gray-600 mb-2">
                                    <i class="fas fa-map-marker-alt mr-2 text-hospital-green"></i>
                                    {{ $location->district }}, {{ $location->city }}
                                </p>
                                @if(isset($location->distance))
                                    <p class="text-sm text-blue-600 font-medium">
                                        <i class="fas fa-route mr-1"></i>
                                        {{ number_format($location->distance, 1) }} km
                                    </p>
                                @endif
                            </div>
                            <div class="bg-hospital-green text-white p-2 rounded-lg">
                                <i class="fas fa-hospital text-xl"></i>
                            </div>
                        </div>
                        
                        <p class="text-gray-700 text-sm mb-4">{{ Str::limit($location->description, 100) }}</p>
                        
                        @if($location->phone)
                        <div class="flex items-center text-sm text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2 text-hospital-green"></i>
                            {{ $location->phone }}
                        </div>
                        @endif
                        
                        @if($location->operating_hours)
                        <div class="flex items-center text-sm text-gray-600 mb-4">
                            <i class="fas fa-clock mr-2 text-hospital-green"></i>
                            @if(isset($location->operating_hours['weekdays']))
                                {{ $location->operating_hours['weekdays'] }}
                            @else
                                Senin - Jumat: 08.00 - 16.00
                            @endif
                        </div>
                        @endif
                        
                        <div class="flex space-x-2">
                            <a href="{{ route('clinic-locations.show', $location) }}" class="flex-1 bg-hospital-green text-white text-center py-2 px-4 rounded-lg hover:bg-green-600 transition duration-300 text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Detail
                            </a>
                            @if($location->latitude && $location->longitude)
                            <a href="https://www.google.com/maps?q={{ $location->latitude }},{{ $location->longitude }}" target="_blank" class="bg-gray-600 text-white py-2 px-4 rounded-lg hover:bg-gray-700 transition duration-300 text-sm font-medium">
                                <i class="fas fa-directions mr-1"></i>Rute
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak ada klinik ditemukan</h3>
                <p class="text-gray-500">Coba ubah kriteria pencarian Anda</p>
            </div>
        @endif
    </div>
</section>

<!-- Map Section -->
<section class="bg-gray-100 py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Peta Lokasi Klinik</h2>
            <p class="text-gray-600">Lihat semua lokasi klinik di peta interaktif</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div id="map" class="w-full h-96 rounded-lg bg-gray-200 flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-map text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Peta interaktif akan ditampilkan di sini</p>
                    <p class="text-sm text-gray-500">Fitur ini memerlukan integrasi dengan Google Maps API</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Informasi Kontak</h2>
            <p class="text-gray-600">Hubungi kami untuk informasi lebih lanjut</p>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Kantor Pusat</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-hospital-green mr-3"></i>
                                <span class="text-gray-700">Jl. Pegawai Sehat No. 1, Jakarta Pusat, DKI Jakarta</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone text-hospital-green mr-3"></i>
                                <span class="text-gray-700">(021) 12345678</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-mobile-alt text-hospital-green mr-3"></i>
                                <span class="text-gray-700">+6281234567890</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-hospital-green mr-3"></i>
                                <span class="text-gray-700">info@pusatkesehatanpegawai.go.id</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Jam Operasional</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-700">Senin - Jumat:</span>
                                <span class="text-gray-700">08.00 - 16.00 WIB</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Sabtu:</span>
                                <span class="text-gray-700">08.00 - 12.00 WIB</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Minggu:</span>
                                <span class="text-gray-700">Tutup</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function findNearestClinic() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                
                // Redirect to nearest clinic with coordinates
                window.location.href = `{{ route('clinic-locations.nearest') }}?latitude=${latitude}&longitude=${longitude}`;
            }, function(error) {
                alert('Tidak dapat mengakses lokasi. Pastikan GPS aktif dan izinkan akses lokasi.');
            });
        } else {
            alert('Browser tidak mendukung geolocation.');
        }
    }
</script>
@endpush
