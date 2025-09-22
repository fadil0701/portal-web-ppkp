@extends('layouts.admin')

@section('title', 'Detail Lokasi Klinik')
@section('page-title', 'Detail Lokasi Klinik')
@section('page-description', 'Lihat detail data lokasi klinik')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Detail Lokasi Klinik</h3>
            <div class="flex space-x-2">
                <a href="{{ route('admin.clinic-locations.edit', $clinicLocation) }}" 
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.clinic-locations.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Gambar dan Info Dasar -->
            <div class="lg:col-span-1">
                <div class="text-center">
                    @if($clinicLocation->image)
                        <img src="{{ asset('storage/' . $clinicLocation->image) }}" alt="{{ $clinicLocation->name }}" 
                             class="h-48 w-48 rounded-lg object-cover mx-auto mb-4">
                    @else
                        <div class="h-48 w-48 bg-gray-200 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-map-marker-alt text-6xl text-gray-400"></i>
                        </div>
                    @endif
                    
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $clinicLocation->name }}</h2>
                    <p class="text-lg text-gray-600 mb-4">{{ $clinicLocation->city }}, {{ $clinicLocation->district }}</p>
                    
                    <div class="flex flex-col space-y-2">
                        @if($clinicLocation->is_active)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i>Tidak Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Detail Informasi -->
            <div class="lg:col-span-2">
                <div class="space-y-6">
                    <!-- Alamat Lengkap -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Alamat Lengkap</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-900">{{ $clinicLocation->full_address }}</p>
                            @if($clinicLocation->postal_code)
                                <p class="text-gray-600 mt-1">Kode Pos: {{ $clinicLocation->postal_code }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Informasi Kontak -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kontak</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <i class="fas fa-phone text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Telepon</p>
                                    <p class="text-gray-900 font-medium">{{ $clinicLocation->phone }}</p>
                                </div>
                            </div>
                            
                            @if($clinicLocation->email)
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Email</p>
                                    <p class="text-gray-900 font-medium">{{ $clinicLocation->email }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Informasi Manager -->
                    @if($clinicLocation->manager_name)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Manager</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <i class="fas fa-user text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Nama Manager</p>
                                    <p class="text-gray-900 font-medium">{{ $clinicLocation->manager_name }}</p>
                                </div>
                            </div>
                            
                            @if($clinicLocation->manager_phone)
                            <div class="flex items-center">
                                <i class="fas fa-phone text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Telepon Manager</p>
                                    <p class="text-gray-900 font-medium">{{ $clinicLocation->manager_phone }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Koordinat GPS -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Koordinat GPS</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Latitude</p>
                                <p class="text-gray-900 font-medium">{{ $clinicLocation->latitude }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Longitude</p>
                                <p class="text-gray-900 font-medium">{{ $clinicLocation->longitude }}</p>
                            </div>
                        </div>
                        <div class="mt-2">
                            <a href="https://www.google.com/maps?q={{ $clinicLocation->latitude }},{{ $clinicLocation->longitude }}" 
                               target="_blank" 
                               class="inline-flex items-center text-blue-600 hover:text-blue-800">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Buka di Google Maps
                            </a>
                        </div>
                    </div>

                    <!-- Jam Operasional -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Jam Operasional</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                                <div class="flex justify-between items-center">
                                    <span class="font-medium text-gray-700">{{ $day }}</span>
                                    <span class="text-gray-600">
                                        @if(isset($clinicLocation->operating_hours[$day]['start']) && isset($clinicLocation->operating_hours[$day]['end']))
                                            {{ $clinicLocation->operating_hours[$day]['start'] }} - {{ $clinicLocation->operating_hours[$day]['end'] }}
                                        @else
                                            <span class="text-gray-400">Tutup</span>
                                        @endif
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Layanan -->
                    @if($clinicLocation->services && count($clinicLocation->services) > 0)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Layanan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($clinicLocation->services as $service)
                            <div class="flex items-center bg-green-50 rounded-lg p-3">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span class="text-green-800">{{ $service }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Deskripsi -->
                    @if($clinicLocation->description)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-900 whitespace-pre-line">{{ $clinicLocation->description }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Informasi Sistem -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Sistem</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Kota</p>
                                <p class="text-gray-900 font-medium">{{ $clinicLocation->city }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Kecamatan</p>
                                <p class="text-gray-900 font-medium">{{ $clinicLocation->district }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Urutan Tampil</p>
                                <p class="text-gray-900">{{ $clinicLocation->sort_order }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Dibuat</p>
                                <p class="text-gray-900">{{ $clinicLocation->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Diperbarui</p>
                                <p class="text-gray-900">{{ $clinicLocation->updated_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
