@extends('layouts.admin')

@section('title', 'Edit Dokter')
@section('page-title', 'Edit Dokter')
@section('page-description', 'Edit data dokter')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Form Edit Dokter</h3>
    </div>

    <form action="{{ route('admin.doctors.update', $doctor) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Dokter *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $doctor->name) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('name') border-red-500 @enderror" 
                       required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Spesialisasi -->
            <div>
                <label for="specialization" class="block text-sm font-medium text-gray-700 mb-2">Spesialisasi *</label>
                <select name="specialization" id="specialization" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('specialization') border-red-500 @enderror" 
                        required>
                    <option value="">Pilih Spesialisasi</option>
                    @foreach($specializations as $spec)
                        <option value="{{ $spec->name }}" {{ old('specialization', $doctor->specialization) == $spec->name ? 'selected' : '' }}>
                            {{ $spec->name }}
                        </option>
                    @endforeach
                </select>
                @error('specialization')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" name="email" id="email" value="{{ old('email', $doctor->email) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('email') border-red-500 @enderror" 
                       required>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Telepon -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Telepon *</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $doctor->phone) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('phone') border-red-500 @enderror" 
                       required>
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Pengalaman -->
            <div>
                <label for="experience" class="block text-sm font-medium text-gray-700 mb-2">Pengalaman (tahun) *</label>
                <input type="number" name="experience" id="experience" value="{{ old('experience', $doctor->experience) }}" min="0"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('experience') border-red-500 @enderror" 
                       required>
                @error('experience')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Urutan -->
            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Urutan Tampil</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $doctor->sort_order) }}" min="0"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('sort_order') border-red-500 @enderror">
                @error('sort_order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto -->
            <div class="md:col-span-2">
                <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">Foto Dokter</label>
                @if($doctor->photo)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}" class="h-24 w-24 rounded-lg object-cover">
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

            <!-- Pendidikan -->
            <div class="md:col-span-2">
                <label for="education" class="block text-sm font-medium text-gray-700 mb-2">Pendidikan *</label>
                <textarea name="education" id="education" rows="3" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('education') border-red-500 @enderror" 
                          required>{{ old('education', $doctor->education) }}</textarea>
                @error('education')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                <textarea name="description" id="description" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('description') border-red-500 @enderror" 
                          required>{{ old('description', $doctor->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jadwal -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Jadwal Praktik *</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                    <div class="flex items-center">
                        <input type="checkbox" name="schedule[]" value="{{ $day }}" id="schedule_{{ $day }}" 
                               {{ in_array($day, old('schedule', $doctor->schedule ?? [])) ? 'checked' : '' }}
                               class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                        <label for="schedule_{{ $day }}" class="ml-2 text-sm text-gray-700">{{ $day }}</label>
                    </div>
                    @endforeach
                </div>
                @error('schedule')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="md:col-span-2">
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                           {{ old('is_active', $doctor->is_active) ? 'checked' : '' }}
                           class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                    <label for="is_active" class="ml-2 text-sm text-gray-700">Aktif</label>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('admin.doctors.index') }}" 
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
