@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('page-title', 'Edit Layanan')
@section('page-description', 'Edit data layanan')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Form Edit Layanan</h3>
    </div>

    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Layanan *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('name') border-red-500 @enderror" 
                       required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                <select name="category" id="category" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('category') border-red-500 @enderror" 
                        required>
                    <option value="">Pilih Kategori</option>
                    <option value="Konsultasi" {{ old('category', $service->category) == 'Konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                    <option value="Pemeriksaan" {{ old('category', $service->category) == 'Pemeriksaan' ? 'selected' : '' }}>Pemeriksaan</option>
                    <option value="Pengobatan" {{ old('category', $service->category) == 'Pengobatan' ? 'selected' : '' }}>Pengobatan</option>
                    <option value="Tindakan Medis" {{ old('category', $service->category) == 'Tindakan Medis' ? 'selected' : '' }}>Tindakan Medis</option>
                    <option value="Lainnya" {{ old('category', $service->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga -->
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $service->price) }}" min="0" step="0.01"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('price') border-red-500 @enderror">
                @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Kosongkan jika gratis</p>
            </div>

            <!-- Urutan -->
            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Urutan Tampil</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $service->sort_order) }}" min="0"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('sort_order') border-red-500 @enderror">
                @error('sort_order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Icon -->
            <div>
                <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">Icon (Font Awesome)</label>
                <input type="text" name="icon" id="icon" value="{{ old('icon', $service->icon) }}" placeholder="fas fa-stethoscope"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('icon') border-red-500 @enderror">
                @error('icon')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Contoh: fas fa-stethoscope, fas fa-heart, fas fa-eye</p>
            </div>

            <!-- Gambar -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Gambar Layanan</label>
                @if($service->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="h-24 w-24 rounded-lg object-cover">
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

            <!-- Deskripsi Singkat -->
            <div class="md:col-span-2">
                <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Singkat *</label>
                <textarea name="short_description" id="short_description" rows="3" maxlength="500"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('short_description') border-red-500 @enderror" 
                          required>{{ old('short_description', $service->short_description) }}</textarea>
                @error('short_description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Maksimal 500 karakter</p>
            </div>

            <!-- Deskripsi Lengkap -->
            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Lengkap *</label>
                <textarea name="description" id="description" rows="6" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('description') border-red-500 @enderror" 
                          required>{{ old('description', $service->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Fitur -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Fitur Layanan *</label>
                <div id="features-container">
                    @foreach(old('features', $service->features ?? []) as $index => $feature)
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="features[]" value="{{ $feature }}" placeholder="Masukkan fitur layanan" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('features') border-red-500 @enderror" 
                               required>
                        @if($index > 0)
                            <button type="button" onclick="removeFeature(this)" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">
                                <i class="fas fa-minus"></i>
                            </button>
                        @else
                            <button type="button" onclick="addFeature()" class="bg-hospital-green text-white px-3 py-2 rounded-lg hover:bg-green-600">
                                <i class="fas fa-plus"></i>
                            </button>
                        @endif
                    </div>
                    @endforeach
                    @if(empty(old('features', $service->features ?? [])))
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="features[]" placeholder="Masukkan fitur layanan" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('features') border-red-500 @enderror" 
                               required>
                        <button type="button" onclick="addFeature()" class="bg-hospital-green text-white px-3 py-2 rounded-lg hover:bg-green-600">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    @endif
                </div>
                @error('features')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Minimal 1 fitur harus diisi</p>
            </div>

            <!-- Status -->
            <div class="md:col-span-2">
                <div class="flex space-x-6">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" 
                               {{ old('is_active', $service->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Aktif</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="is_featured" id="is_featured" value="1" 
                               {{ old('is_featured', $service->is_featured) ? 'checked' : '' }}
                               class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                        <label for="is_featured" class="ml-2 text-sm text-gray-700">Layanan Unggulan</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('admin.services.index') }}" 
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
function addFeature() {
    const container = document.getElementById('features-container');
    const newFeature = document.createElement('div');
    newFeature.className = 'flex items-center space-x-2 mb-2';
    newFeature.innerHTML = `
        <input type="text" name="features[]" placeholder="Masukkan fitur layanan" 
               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent" 
               required>
        <button type="button" onclick="removeFeature(this)" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(newFeature);
}

function removeFeature(button) {
    button.parentElement.remove();
}
</script>
@endsection
