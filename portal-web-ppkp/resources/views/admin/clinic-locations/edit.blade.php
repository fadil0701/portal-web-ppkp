@extends('layouts.admin')

@section('title', 'Edit Lokasi Klinik')
@section('page-title', 'Edit Lokasi Klinik')
@section('page-description', 'Edit data lokasi klinik')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Form Edit Lokasi Klinik</h3>
    </div>

    <form action="{{ route('admin.clinic-locations.update', $clinicLocation) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama Klinik -->
            <div class="md:col-span-2">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Klinik *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $clinicLocation->name) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('name') border-red-500 @enderror" 
                       required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Alamat -->
            <div class="md:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap *</label>
                <textarea name="address" id="address" rows="3" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('address') border-red-500 @enderror" 
                          required>{{ old('address', $clinicLocation->address) }}</textarea>
                @error('address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kota -->
            <div>
                <label for="city" class="block text-sm font-medium text-gray-700 mb-2">Kota *</label>
                <select name="city" id="city" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('city') border-red-500 @enderror" 
                        required>
                    <option value="">Pilih Kota</option>
                    <option value="Jakarta Pusat" {{ old('city', $clinicLocation->city) == 'Jakarta Pusat' ? 'selected' : '' }}>Jakarta Pusat</option>
                    <option value="Jakarta Utara" {{ old('city', $clinicLocation->city) == 'Jakarta Utara' ? 'selected' : '' }}>Jakarta Utara</option>
                    <option value="Jakarta Barat" {{ old('city', $clinicLocation->city) == 'Jakarta Barat' ? 'selected' : '' }}>Jakarta Barat</option>
                    <option value="Jakarta Selatan" {{ old('city', $clinicLocation->city) == 'Jakarta Selatan' ? 'selected' : '' }}>Jakarta Selatan</option>
                    <option value="Jakarta Timur" {{ old('city', $clinicLocation->city) == 'Jakarta Timur' ? 'selected' : '' }}>Jakarta Timur</option>
                </select>
                @error('city')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kecamatan -->
            <div>
                <label for="district" class="block text-sm font-medium text-gray-700 mb-2">Kecamatan *</label>
                <input type="text" name="district" id="district" value="{{ old('district', $clinicLocation->district) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('district') border-red-500 @enderror" 
                       required>
                @error('district')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kode Pos -->
            <div>
                <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-2">Kode Pos</label>
                <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $clinicLocation->postal_code) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('postal_code') border-red-500 @enderror">
                @error('postal_code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Telepon -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Telepon *</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $clinicLocation->phone) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('phone') border-red-500 @enderror" 
                       required>
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $clinicLocation->email) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Latitude -->
            <div>
                <label for="latitude" class="block text-sm font-medium text-gray-700 mb-2">Latitude *</label>
                <input type="number" name="latitude" id="latitude" value="{{ old('latitude', $clinicLocation->latitude) }}" step="any" min="-90" max="90"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('latitude') border-red-500 @enderror" 
                       required>
                @error('latitude')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Contoh: -6.2088</p>
            </div>

            <!-- Longitude -->
            <div>
                <label for="longitude" class="block text-sm font-medium text-gray-700 mb-2">Longitude *</label>
                <input type="number" name="longitude" id="longitude" value="{{ old('longitude', $clinicLocation->longitude) }}" step="any" min="-180" max="180"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('longitude') border-red-500 @enderror" 
                       required>
                @error('longitude')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Contoh: 106.8456</p>
            </div>

            <!-- Manager -->
            <div>
                <label for="manager_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Manager</label>
                <input type="text" name="manager_name" id="manager_name" value="{{ old('manager_name', $clinicLocation->manager_name) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('manager_name') border-red-500 @enderror">
                @error('manager_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Telepon Manager -->
            <div>
                <label for="manager_phone" class="block text-sm font-medium text-gray-700 mb-2">Telepon Manager</label>
                <input type="text" name="manager_phone" id="manager_phone" value="{{ old('manager_phone', $clinicLocation->manager_phone) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('manager_phone') border-red-500 @enderror">
                @error('manager_phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Urutan -->
            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Urutan Tampil</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $clinicLocation->sort_order) }}" min="0"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('sort_order') border-red-500 @enderror">
                @error('sort_order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Gambar -->
            <div class="md:col-span-2">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Gambar Klinik</label>
                @if($clinicLocation->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $clinicLocation->image) }}" alt="{{ $clinicLocation->name }}" class="h-32 w-32 rounded-lg object-cover">
                        <p class="text-sm text-gray-500 mt-1">Gambar saat ini</p>
                    </div>
                @endif
                <input type="file" name="image" id="image" accept="image/*"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('image') border-red-500 @enderror">
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.</p>
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description', $clinicLocation->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jam Operasional -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Jam Operasional *</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                    <div class="flex items-center space-x-2">
                        <label class="w-20 text-sm text-gray-700">{{ $day }}</label>
                        <input type="time" name="operating_hours[{{ $day }}][start]" 
                               value="{{ old('operating_hours.' . $day . '.start', $clinicLocation->operating_hours[$day]['start'] ?? '') }}"
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent">
                        <span class="text-gray-500">-</span>
                        <input type="time" name="operating_hours[{{ $day }}][end]" 
                               value="{{ old('operating_hours.' . $day . '.end', $clinicLocation->operating_hours[$day]['end'] ?? '') }}"
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent">
                    </div>
                    @endforeach
                </div>
                @error('operating_hours')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Layanan -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Layanan</label>
                <div id="services-container">
                    @foreach(old('services', $clinicLocation->services ?? []) as $index => $service)
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="services[]" value="{{ $service }}" placeholder="Masukkan layanan" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('services') border-red-500 @enderror">
                        @if($index > 0)
                            <button type="button" onclick="removeService(this)" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">
                                <i class="fas fa-minus"></i>
                            </button>
                        @else
                            <button type="button" onclick="addService()" class="bg-hospital-green text-white px-3 py-2 rounded-lg hover:bg-green-600">
                                <i class="fas fa-plus"></i>
                            </button>
                        @endif
                    </div>
                    @endforeach
                    @if(empty(old('services', $clinicLocation->services ?? [])))
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="services[]" placeholder="Masukkan layanan" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('services') border-red-500 @enderror">
                        <button type="button" onclick="addService()" class="bg-hospital-green text-white px-3 py-2 rounded-lg hover:bg-green-600">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    @endif
                </div>
                @error('services')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="md:col-span-2">
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                           {{ old('is_active', $clinicLocation->is_active) ? 'checked' : '' }}
                           class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                    <label for="is_active" class="ml-2 text-sm text-gray-700">Aktif</label>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('admin.clinic-locations.index') }}" 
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

<script>
function addService() {
    const container = document.getElementById('services-container');
    const newService = document.createElement('div');
    newService.className = 'flex items-center space-x-2 mb-2';
    newService.innerHTML = `
        <input type="text" name="services[]" placeholder="Masukkan layanan" 
               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent">
        <button type="button" onclick="removeService(this)" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(newService);
}

function removeService(button) {
    button.parentElement.remove();
}
</script>
@endsection
