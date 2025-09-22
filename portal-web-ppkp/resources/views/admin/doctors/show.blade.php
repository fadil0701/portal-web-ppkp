@extends('layouts.admin')

@section('title', 'Detail Dokter')
@section('page-title', 'Detail Dokter')
@section('page-description', 'Lihat detail data dokter')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Detail Dokter</h3>
            <div class="flex space-x-2">
                <a href="{{ route('admin.doctors.edit', $doctor) }}" 
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.doctors.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Foto dan Info Dasar -->
            <div class="lg:col-span-1">
                <div class="text-center">
                    @if($doctor->photo)
                        <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}" 
                             class="h-48 w-48 rounded-full object-cover mx-auto mb-4">
                    @else
                        <div class="h-48 w-48 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user text-6xl text-gray-400"></i>
                        </div>
                    @endif
                    
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $doctor->name }}</h2>
                    <p class="text-lg text-gray-600 mb-4">{{ $doctor->specialization }}</p>
                    
                    @if($doctor->is_active)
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

            <!-- Detail Informasi -->
            <div class="lg:col-span-2">
                <div class="space-y-6">
                    <!-- Informasi Kontak -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kontak</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Email</p>
                                    <p class="text-gray-900">{{ $doctor->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Telepon</p>
                                    <p class="text-gray-900">{{ $doctor->phone }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pengalaman -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pengalaman</h3>
                        <div class="flex items-center">
                            <i class="fas fa-briefcase text-gray-400 mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-500">Tahun Pengalaman</p>
                                <p class="text-gray-900">{{ $doctor->experience }} tahun</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pendidikan -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pendidikan</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-900 whitespace-pre-line">{{ $doctor->education }}</p>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-900 whitespace-pre-line">{{ $doctor->description }}</p>
                        </div>
                    </div>

                    <!-- Jadwal Praktik -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Jadwal Praktik</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                                <div class="flex items-center">
                                    @if(in_array($day, $doctor->schedule ?? []))
                                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                        <span class="text-green-700 font-medium">{{ $day }}</span>
                                    @else
                                        <i class="fas fa-times-circle text-gray-300 mr-2"></i>
                                        <span class="text-gray-400">{{ $day }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Informasi Sistem -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Sistem</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Urutan Tampil</p>
                                <p class="text-gray-900">{{ $doctor->sort_order }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Dibuat</p>
                                <p class="text-gray-900">{{ $doctor->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Diperbarui</p>
                                <p class="text-gray-900">{{ $doctor->updated_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
