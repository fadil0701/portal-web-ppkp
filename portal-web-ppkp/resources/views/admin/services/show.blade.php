@extends('layouts.admin')

@section('title', 'Detail Layanan')
@section('page-title', 'Detail Layanan')
@section('page-description', 'Lihat detail data layanan')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Detail Layanan</h3>
            <div class="flex space-x-2">
                <a href="{{ route('admin.services.edit', $service) }}" 
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.services.index') }}" 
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
                    @if($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" 
                             class="h-48 w-48 rounded-lg object-cover mx-auto mb-4">
                    @else
                        <div class="h-48 w-48 bg-gray-200 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-stethoscope text-6xl text-gray-400"></i>
                        </div>
                    @endif
                    
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $service->name }}</h2>
                    <p class="text-lg text-gray-600 mb-4">{{ $service->category }}</p>
                    
                    <div class="flex flex-col space-y-2">
                        @if($service->is_active)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i>Tidak Aktif
                            </span>
                        @endif
                        
                        @if($service->is_featured)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-star mr-1"></i>Layanan Unggulan
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Detail Informasi -->
            <div class="lg:col-span-2">
                <div class="space-y-6">
                    <!-- Informasi Harga -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Harga</h3>
                        <div class="flex items-center">
                            <i class="fas fa-money-bill-wave text-gray-400 mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-500">Harga Layanan</p>
                                <p class="text-2xl font-bold text-gray-900">
                                    @if($service->price)
                                        Rp {{ number_format($service->price, 0, ',', '.') }}
                                    @else
                                        <span class="text-green-600">Gratis</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi Singkat -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi Singkat</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-900">{{ $service->short_description }}</p>
                        </div>
                    </div>

                    <!-- Deskripsi Lengkap -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi Lengkap</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-900 whitespace-pre-line">{{ $service->description }}</p>
                        </div>
                    </div>

                    <!-- Fitur Layanan -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Fitur Layanan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @if($service->features && count($service->features) > 0)
                                @foreach($service->features as $feature)
                                <div class="flex items-center bg-green-50 rounded-lg p-3">
                                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                    <span class="text-green-800">{{ $feature }}</span>
                                </div>
                                @endforeach
                            @else
                                <p class="text-gray-500 col-span-2">Tidak ada fitur yang ditambahkan</p>
                            @endif
                        </div>
                    </div>

                    <!-- Icon -->
                    @if($service->icon)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Icon</h3>
                        <div class="flex items-center">
                            <i class="{{ $service->icon }} text-4xl text-gray-600 mr-4"></i>
                            <code class="bg-gray-100 px-3 py-2 rounded text-sm">{{ $service->icon }}</code>
                        </div>
                    </div>
                    @endif

                    <!-- Informasi Sistem -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Sistem</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Kategori</p>
                                <p class="text-gray-900 font-medium">{{ $service->category }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Urutan Tampil</p>
                                <p class="text-gray-900 font-medium">{{ $service->sort_order }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Dibuat</p>
                                <p class="text-gray-900">{{ $service->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Diperbarui</p>
                                <p class="text-gray-900">{{ $service->updated_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
