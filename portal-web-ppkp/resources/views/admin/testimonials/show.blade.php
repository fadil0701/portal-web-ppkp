@extends('layouts.admin')

@section('title', 'Detail Testimoni')
@section('page-title', 'Detail Testimoni')
@section('page-description', 'Lihat detail data testimoni')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Detail Testimoni</h3>
            <div class="flex space-x-2">
                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" 
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.testimonials.index') }}" 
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
                    @if($testimonial->photo)
                        <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="{{ $testimonial->patient_name }}" 
                             class="h-48 w-48 rounded-full object-cover mx-auto mb-4">
                    @else
                        <div class="h-48 w-48 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user text-6xl text-gray-400"></i>
                        </div>
                    @endif
                    
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $testimonial->patient_name }}</h2>
                    <p class="text-lg text-gray-600 mb-4">{{ $testimonial->patient_type }}</p>
                    
                    <!-- Rating -->
                    <div class="flex items-center justify-center mb-4">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $testimonial->rating)
                                <i class="fas fa-star text-yellow-400 text-2xl"></i>
                            @else
                                <i class="far fa-star text-gray-300 text-2xl"></i>
                            @endif
                        @endfor
                        <span class="ml-2 text-lg font-medium text-gray-700">({{ $testimonial->rating }}/5)</span>
                    </div>
                    
                    <div class="flex flex-col space-y-2">
                        @if($testimonial->is_active)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i>Tidak Aktif
                            </span>
                        @endif
                        
                        @if($testimonial->is_featured)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-star mr-1"></i>Testimoni Unggulan
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Detail Informasi -->
            <div class="lg:col-span-2">
                <div class="space-y-6">
                    <!-- Layanan yang Digunakan -->
                    @if($testimonial->service_used)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Layanan yang Digunakan</h3>
                        <div class="flex items-center">
                            <i class="fas fa-stethoscope text-gray-400 mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-500">Layanan</p>
                                <p class="text-gray-900 font-medium">{{ $testimonial->service_used }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Testimoni -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Testimoni</h3>
                        <div class="bg-gray-50 rounded-lg p-6">
                            <blockquote class="text-lg text-gray-900 italic">
                                "{{ $testimonial->testimonial }}"
                            </blockquote>
                        </div>
                    </div>

                    <!-- Informasi Sistem -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Sistem</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Tipe Pasien</p>
                                <p class="text-gray-900 font-medium">{{ $testimonial->patient_type }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Rating</p>
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $testimonial->rating)
                                            <i class="fas fa-star text-yellow-400"></i>
                                        @else
                                            <i class="far fa-star text-gray-300"></i>
                                        @endif
                                    @endfor
                                    <span class="ml-2 text-gray-700">{{ $testimonial->rating }}/5</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Urutan Tampil</p>
                                <p class="text-gray-900">{{ $testimonial->sort_order }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Dibuat</p>
                                <p class="text-gray-900">{{ $testimonial->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Diperbarui</p>
                                <p class="text-gray-900">{{ $testimonial->updated_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
