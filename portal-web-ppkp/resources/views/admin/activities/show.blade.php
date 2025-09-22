@extends('layouts.admin')

@section('title', 'Detail Kegiatan')
@section('page-title', 'Detail Kegiatan')
@section('page-description', 'Lihat detail data kegiatan')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Detail Kegiatan</h3>
            <div class="flex space-x-2">
                <a href="{{ route('admin.activities.edit', $activity) }}" 
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.activities.index') }}" 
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
                    @if($activity->image)
                        <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}" 
                             class="h-48 w-48 rounded-lg object-cover mx-auto mb-4">
                    @else
                        <div class="h-48 w-48 bg-gray-200 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-calendar-alt text-6xl text-gray-400"></i>
                        </div>
                    @endif
                    
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $activity->title }}</h2>
                    <p class="text-lg text-gray-600 mb-4">{{ $activity->category }}</p>
                    
                    <div class="flex flex-col space-y-2">
                        @if($activity->is_active)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i>Tidak Aktif
                            </span>
                        @endif
                        
                        @if($activity->is_featured)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-star mr-1"></i>Kegiatan Unggulan
                            </span>
                        @endif
                        
                        @if($activity->is_registration_open)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-user-plus mr-1"></i>Pendaftaran Dibuka
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                <i class="fas fa-user-times mr-1"></i>Pendaftaran Ditutup
                            </span>
                        @endif
                        
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            @if($activity->is_upcoming) bg-blue-100 text-blue-800
                            @elseif($activity->is_ongoing) bg-green-100 text-green-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $activity->status }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Detail Informasi -->
            <div class="lg:col-span-2">
                <div class="space-y-6">
                    <!-- Informasi Waktu -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Waktu</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <i class="fas fa-calendar text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Tanggal Mulai</p>
                                    <p class="text-gray-900 font-medium">{{ $activity->formatted_start_date }}</p>
                                </div>
                            </div>
                            
                            @if($activity->end_date)
                            <div class="flex items-center">
                                <i class="fas fa-calendar-check text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Tanggal Selesai</p>
                                    <p class="text-gray-900 font-medium">{{ $activity->formatted_end_date }}</p>
                                </div>
                            </div>
                            @endif
                            
                            @if($activity->start_time)
                            <div class="flex items-center">
                                <i class="fas fa-clock text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Waktu Mulai</p>
                                    <p class="text-gray-900 font-medium">{{ $activity->formatted_start_time }}</p>
                                </div>
                            </div>
                            @endif
                            
                            @if($activity->end_time)
                            <div class="flex items-center">
                                <i class="fas fa-clock text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Waktu Selesai</p>
                                    <p class="text-gray-900 font-medium">{{ $activity->formatted_end_time }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Informasi Lokasi -->
                    @if($activity->location)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Lokasi</h3>
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-500">Lokasi</p>
                                <p class="text-gray-900 font-medium">{{ $activity->location }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Informasi Peserta -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Peserta</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if($activity->max_participants)
                            <div>
                                <p class="text-sm text-gray-500">Maksimal Peserta</p>
                                <p class="text-gray-900 font-medium">{{ $activity->max_participants }} orang</p>
                            </div>
                            @endif
                            
                            @if($activity->fee)
                            <div>
                                <p class="text-sm text-gray-500">Biaya</p>
                                <p class="text-gray-900 font-medium">Rp {{ number_format($activity->fee, 0, ',', '.') }}</p>
                            </div>
                            @else
                            <div>
                                <p class="text-sm text-gray-500">Biaya</p>
                                <p class="text-green-600 font-medium">Gratis</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Deskripsi Singkat -->
                    @if($activity->short_description)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi Singkat</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-900">{{ $activity->short_description }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Deskripsi Lengkap -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi Lengkap</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-900 whitespace-pre-line">{{ $activity->description }}</p>
                        </div>
                    </div>

                    <!-- Persyaratan -->
                    @if($activity->requirements && count($activity->requirements) > 0)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Persyaratan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($activity->requirements as $requirement)
                            <div class="flex items-center bg-blue-50 rounded-lg p-3">
                                <i class="fas fa-check-circle text-blue-500 mr-3"></i>
                                <span class="text-blue-800">{{ $requirement }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Manfaat -->
                    @if($activity->benefits && count($activity->benefits) > 0)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Manfaat</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($activity->benefits as $benefit)
                            <div class="flex items-center bg-green-50 rounded-lg p-3">
                                <i class="fas fa-star text-green-500 mr-3"></i>
                                <span class="text-green-800">{{ $benefit }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Informasi Kontak -->
                    @if($activity->contact_person || $activity->contact_phone || $activity->contact_email)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kontak</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if($activity->contact_person)
                            <div class="flex items-center">
                                <i class="fas fa-user text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Nama Kontak</p>
                                    <p class="text-gray-900 font-medium">{{ $activity->contact_person }}</p>
                                </div>
                            </div>
                            @endif
                            
                            @if($activity->contact_phone)
                            <div class="flex items-center">
                                <i class="fas fa-phone text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Telepon</p>
                                    <p class="text-gray-900 font-medium">{{ $activity->contact_phone }}</p>
                                </div>
                            </div>
                            @endif
                            
                            @if($activity->contact_email)
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-gray-400 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Email</p>
                                    <p class="text-gray-900 font-medium">{{ $activity->contact_email }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Informasi Sistem -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Sistem</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Kategori</p>
                                <p class="text-gray-900 font-medium">{{ $activity->category }}</p>
                            </div>
                            
                            @if($activity->organizer)
                            <div>
                                <p class="text-sm text-gray-500">Penyelenggara</p>
                                <p class="text-gray-900 font-medium">{{ $activity->organizer }}</p>
                            </div>
                            @endif
                            
                            <div>
                                <p class="text-sm text-gray-500">Urutan Tampil</p>
                                <p class="text-gray-900">{{ $activity->sort_order }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-500">Dibuat</p>
                                <p class="text-gray-900">{{ $activity->created_at->format('d M Y H:i') }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-500">Diperbarui</p>
                                <p class="text-gray-900">{{ $activity->updated_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
