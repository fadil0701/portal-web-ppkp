@extends('layouts.app')

@section('title', $clinicLocation->name . ' - Pusat Pelayanan Kesehatan Pegawai')
@section('description', 'Detail lokasi klinik ' . $clinicLocation->name . ' di ' . $clinicLocation->city)

@section('content')
<!-- Breadcrumb -->
<section class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-hospital-green">
                        <i class="fas fa-home mr-1"></i>Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('clinic-locations.index') }}" class="text-gray-700 hover:text-hospital-green">
                            Lokasi Klinik
                        </a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="text-gray-500">{{ $clinicLocation->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</section>

<!-- Clinic Header -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="bg-hospital-green text-white p-4 rounded-lg mr-6">
                            <i class="fas fa-hospital text-3xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $clinicLocation->name }}</h1>
                            <p class="text-gray-600">
                                <i class="fas fa-map-marker-alt mr-2 text-hospital-green"></i>
                                {{ $clinicLocation->full_address }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0">
                        @if($clinicLocation->latitude && $clinicLocation->longitude)
                        <a href="https://www.google.com/maps?q={{ $clinicLocation->latitude }},{{ $clinicLocation->longitude }}" target="_blank" class="bg-hospital-green text-white px-6 py-3 rounded-lg hover:bg-green-600 transition duration-300 font-semibold">
                            <i class="fas fa-directions mr-2"></i>Lihat di Maps
                        </a>
                        @endif
                    </div>
                </div>
                
                @if($clinicLocation->description)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $clinicLocation->description }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Clinic Details -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Contact Information -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-phone text-hospital-green mr-3"></i>Informasi Kontak
                </h3>
                
                <div class="space-y-4">
                    @if($clinicLocation->phone)
                    <div class="flex items-center">
                        <i class="fas fa-phone text-hospital-green mr-4 w-6"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Telepon</p>
                            <p class="text-gray-600">{{ $clinicLocation->phone }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($clinicLocation->email)
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-hospital-green mr-4 w-6"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Email</p>
                            <p class="text-gray-600">{{ $clinicLocation->email }}</p>
                        </div>
                    </div>
                    @endif
                    
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-hospital-green mr-4 w-6 mt-1"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Alamat Lengkap</p>
                            <p class="text-gray-600">{{ $clinicLocation->address }}</p>
                            <p class="text-gray-600">{{ $clinicLocation->district }}, {{ $clinicLocation->city }}</p>
                            @if($clinicLocation->postal_code)
                            <p class="text-gray-600">{{ $clinicLocation->postal_code }}</p>
                            @endif
                        </div>
                    </div>
                    
                    @if($clinicLocation->manager_name)
                    <div class="flex items-center">
                        <i class="fas fa-user-tie text-hospital-green mr-4 w-6"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Manager Klinik</p>
                            <p class="text-gray-600">{{ $clinicLocation->manager_name }}</p>
                            @if($clinicLocation->manager_phone)
                            <p class="text-gray-600">{{ $clinicLocation->manager_phone }}</p>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Operating Hours & Services -->
            <div class="space-y-8">
                <!-- Operating Hours -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-clock text-hospital-green mr-3"></i>Jam Operasional
                    </h3>
                    
                    @if($clinicLocation->operating_hours)
                        <div class="space-y-3">
                            @foreach($clinicLocation->operating_hours as $day => $hours)
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="font-semibold text-gray-800 capitalize">{{ $day }}</span>
                                <span class="text-gray-600">
                                    @if($hours['start'] && $hours['end'])
                                        {{ $hours['start'] }} - {{ $hours['end'] }}
                                    @else
                                        <span class="text-gray-400">Tutup</span>
                                    @endif
                                </span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="space-y-3">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="font-semibold text-gray-800">Senin - Jumat</span>
                                <span class="text-gray-600">08.00 - 16.00 WIB</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="font-semibold text-gray-800">Sabtu</span>
                                <span class="text-gray-600">08.00 - 12.00 WIB</span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="font-semibold text-gray-800">Minggu</span>
                                <span class="text-gray-600">Tutup</span>
                            </div>
                        </div>
                    @endif
                </div>
                
                <!-- Services -->
                @if($clinicLocation->services && count($clinicLocation->services) > 0)
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-stethoscope text-hospital-green mr-3"></i>Layanan Tersedia
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($clinicLocation->services as $service)
                            @if($service)
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-hospital-green mr-3"></i>
                                <span class="text-gray-700">{{ $service }}</span>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
@if($clinicLocation->latitude && $clinicLocation->longitude)
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Lokasi di Peta</h3>
            <p class="text-gray-600">Lihat lokasi klinik di peta interaktif</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div id="map" class="w-full h-96 rounded-lg bg-gray-200 flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-map text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Peta interaktif akan ditampilkan di sini</p>
                    <p class="text-sm text-gray-500">Koordinat: {{ $clinicLocation->latitude }}, {{ $clinicLocation->longitude }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Action Buttons -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">Butuh Bantuan?</h3>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:{{ $clinicLocation->phone ?? '(021) 12345678' }}" class="bg-hospital-green text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-600 transition duration-300">
                    <i class="fas fa-phone mr-2"></i>Hubungi Klinik
                </a>
                <a href="{{ route('clinic-locations.index') }}" class="border-2 border-hospital-green text-hospital-green px-8 py-3 rounded-lg font-semibold hover:bg-hospital-green hover:text-white transition duration-300">
                    <i class="fas fa-list mr-2"></i>Lihat Semua Klinik
                </a>
                <a href="{{ route('doctors.index') }}" class="border-2 border-hospital-blue text-hospital-blue px-8 py-3 rounded-lg font-semibold hover:bg-hospital-blue hover:text-white transition duration-300">
                    <i class="fas fa-user-md mr-2"></i>Cari Dokter
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
