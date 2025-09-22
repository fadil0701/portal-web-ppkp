@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview sistem manajemen konten PPKP DKI Jakarta')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Doctors Stats -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-user-md text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Dokter</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['doctors'] }}</p>
                <p class="text-sm text-green-600">{{ $stats['active_doctors'] }} aktif</p>
            </div>
        </div>
    </div>
    
    <!-- Services Stats -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-stethoscope text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Layanan</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['services'] }}</p>
                <p class="text-sm text-green-600">{{ $stats['active_services'] }} aktif</p>
            </div>
        </div>
    </div>
    
    <!-- Testimonials Stats -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <i class="fas fa-comments text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Testimoni</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['testimonials'] }}</p>
                <p class="text-sm text-green-600">{{ $stats['active_testimonials'] }} aktif</p>
            </div>
        </div>
    </div>
    
    <!-- FAQs Stats -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <i class="fas fa-question-circle text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total FAQ</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['faqs'] }}</p>
                <p class="text-sm text-green-600">{{ $stats['active_faqs'] }} aktif</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.doctors.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
            <i class="fas fa-plus-circle text-blue-600 text-xl mr-3"></i>
            <span class="font-medium text-gray-700">Tambah Dokter</span>
        </a>
        <a href="{{ route('admin.services.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
            <i class="fas fa-plus-circle text-green-600 text-xl mr-3"></i>
            <span class="font-medium text-gray-700">Tambah Layanan</span>
        </a>
        <a href="{{ route('admin.testimonials.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
            <i class="fas fa-plus-circle text-yellow-600 text-xl mr-3"></i>
            <span class="font-medium text-gray-700">Tambah Testimoni</span>
        </a>
        <a href="{{ route('admin.faqs.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
            <i class="fas fa-plus-circle text-purple-600 text-xl mr-3"></i>
            <span class="font-medium text-gray-700">Tambah FAQ</span>
        </a>
    </div>
</div>

<!-- Recent Content -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Doctors -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Dokter Terbaru</h3>
                <a href="{{ route('admin.doctors.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Lihat semua</a>
            </div>
        </div>
        <div class="p-6">
            @if($recentDoctors->count() > 0)
                <div class="space-y-4">
                    @foreach($recentDoctors as $doctor)
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-md text-blue-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ Str::limit($doctor->name, 30) }}</p>
                            <p class="text-xs text-gray-500">{{ $doctor->specialization }}</p>
                        </div>
                        <div class="text-xs text-gray-400">
                            {{ $doctor->created_at->diffForHumans() }}
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada dokter</p>
            @endif
        </div>
    </div>
    
    <!-- Recent Services -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Layanan Terbaru</h3>
                <a href="{{ route('admin.services.index') }}" class="text-sm text-green-600 hover:text-green-800">Lihat semua</a>
            </div>
        </div>
        <div class="p-6">
            @if($recentServices->count() > 0)
                <div class="space-y-4">
                    @foreach($recentServices as $service)
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-stethoscope text-green-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ Str::limit($service->name, 30) }}</p>
                            <p class="text-xs text-gray-500">{{ $service->category }}</p>
                        </div>
                        <div class="text-xs text-gray-400">
                            {{ $service->created_at->diffForHumans() }}
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada layanan</p>
            @endif
        </div>
    </div>
    
    <!-- Recent Testimonials -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Testimoni Terbaru</h3>
                <a href="{{ route('admin.testimonials.index') }}" class="text-sm text-yellow-600 hover:text-yellow-800">Lihat semua</a>
            </div>
        </div>
        <div class="p-6">
            @if($recentTestimonials->count() > 0)
                <div class="space-y-4">
                    @foreach($recentTestimonials as $testimonial)
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-comment text-yellow-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ Str::limit($testimonial->patient_name, 20) }}</p>
                            <p class="text-xs text-gray-500">{{ Str::limit($testimonial->testimonial, 40) }}</p>
                        </div>
                        <div class="text-xs text-gray-400">
                            {{ $testimonial->created_at->diffForHumans() }}
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada testimoni</p>
            @endif
        </div>
    </div>
</div>

<!-- System Info -->
<div class="mt-8 bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Sistem</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="text-center">
            <div class="text-2xl font-bold text-gray-900">{{ $stats['pages'] }}</div>
            <div class="text-sm text-gray-600">Total Halaman</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-gray-900">{{ $stats['published_pages'] }}</div>
            <div class="text-sm text-gray-600">Halaman Terbit</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-gray-900">Laravel {{ app()->version() }}</div>
            <div class="text-sm text-gray-600">Framework</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-gray-900">PHP {{ PHP_VERSION }}</div>
            <div class="text-sm text-gray-600">PHP Version</div>
        </div>
    </div>
</div>
@endsection
