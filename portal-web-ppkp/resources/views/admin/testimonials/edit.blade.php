@extends('layouts.admin')

@section('title', 'Edit Testimoni')
@section('page-title', 'Edit Testimoni')
@section('page-description', 'Edit data testimoni')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Form Edit Testimoni</h3>
    </div>

    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama Pasien -->
            <div>
                <label for="patient_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Pasien *</label>
                <input type="text" name="patient_name" id="patient_name" value="{{ old('patient_name', $testimonial->patient_name) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('patient_name') border-red-500 @enderror" 
                       required>
                @error('patient_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tipe Pasien -->
            <div>
                <label for="patient_type" class="block text-sm font-medium text-gray-700 mb-2">Tipe Pasien *</label>
                <select name="patient_type" id="patient_type" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('patient_type') border-red-500 @enderror" 
                        required>
                    <option value="">Pilih Tipe Pasien</option>
                    <option value="Pasien Rawat Jalan" {{ old('patient_type', $testimonial->patient_type) == 'Pasien Rawat Jalan' ? 'selected' : '' }}>Pasien Rawat Jalan</option>
                    <option value="Pasien Rawat Inap" {{ old('patient_type', $testimonial->patient_type) == 'Pasien Rawat Inap' ? 'selected' : '' }}>Pasien Rawat Inap</option>
                    <option value="Pasien Emergency" {{ old('patient_type', $testimonial->patient_type) == 'Pasien Emergency' ? 'selected' : '' }}>Pasien Emergency</option>
                    <option value="Pasien Konsultasi" {{ old('patient_type', $testimonial->patient_type) == 'Pasien Konsultasi' ? 'selected' : '' }}>Pasien Konsultasi</option>
                    <option value="Lainnya" {{ old('patient_type', $testimonial->patient_type) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('patient_type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Rating -->
            <div>
                <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">Rating *</label>
                <select name="rating" id="rating" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('rating') border-red-500 @enderror" 
                        required>
                    <option value="">Pilih Rating</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>
                            {{ $i }} Bintang{{ $i > 1 ? 's' : '' }}
                        </option>
                    @endfor
                </select>
                @error('rating')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Layanan yang Digunakan -->
            <div>
                <label for="service_used" class="block text-sm font-medium text-gray-700 mb-2">Layanan yang Digunakan</label>
                <input type="text" name="service_used" id="service_used" value="{{ old('service_used', $testimonial->service_used) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('service_used') border-red-500 @enderror">
                @error('service_used')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Urutan -->
            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Urutan Tampil</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $testimonial->sort_order) }}" min="0"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('sort_order') border-red-500 @enderror">
                @error('sort_order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto -->
            <div>
                <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">Foto Pasien</label>
                @if($testimonial->photo)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="{{ $testimonial->patient_name }}" class="h-24 w-24 rounded-full object-cover">
                        <p class="text-sm text-gray-500 mt-1">Foto saat ini</p>
                    </div>
                @endif
                <input type="file" name="photo" id="photo" accept="image/*"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('photo') border-red-500 @enderror">
                @error('photo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.</p>
            </div>

            <!-- Testimoni -->
            <div class="md:col-span-2">
                <label for="testimonial" class="block text-sm font-medium text-gray-700 mb-2">Testimoni *</label>
                <textarea name="testimonial" id="testimonial" rows="6" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('testimonial') border-red-500 @enderror" 
                          required>{{ old('testimonial', $testimonial->testimonial) }}</textarea>
                @error('testimonial')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="md:col-span-2">
                <div class="flex space-x-6">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" 
                               {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Aktif</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="is_featured" id="is_featured" value="1" 
                               {{ old('is_featured', $testimonial->is_featured) ? 'checked' : '' }}
                               class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                        <label for="is_featured" class="ml-2 text-sm text-gray-700">Testimoni Unggulan</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('admin.testimonials.index') }}" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-hospital-green text-white rounded-lg hover:bg-green-600 transition-colors">
                <i class="fas fa-save mr-2"></i>Update
            </button>
        </div>
    </form>
</div>
@endsection
