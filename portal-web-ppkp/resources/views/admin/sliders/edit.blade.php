@extends('layouts.admin')

@section('title', 'Edit Slider')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Edit Slider: {{ $slider->title }}</h3>
            <a href="{{ route('admin.sliders.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
        
        <div class="p-6">
            <form action="{{ route('admin.sliders.update', $slider) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 space-y-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Judul Slider <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('title') border-red-500 @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title', $slider->title) }}" 
                                   required>
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                Deskripsi
                            </label>
                            <textarea class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('description') border-red-500 @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4">{{ old('description', $slider->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                                Gambar
                            </label>
                            @if($slider->image)
                                <div class="mb-4">
                                    <img src="{{ asset('storage/' . $slider->image) }}" 
                                         alt="{{ $slider->title }}" 
                                         class="w-48 h-32 object-cover rounded-lg">
                                    <p class="text-sm text-gray-500 mt-2">Gambar saat ini</p>
                                </div>
                            @endif
                            <input type="file" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('image') border-red-500 @enderror" 
                                   id="image" 
                                   name="image" 
                                   accept="image/*">
                            <p class="mt-1 text-sm text-gray-500">
                                Format: JPEG, PNG, JPG, GIF. Maksimal 2MB. Rekomendasi ukuran: 1200x600px<br>
                                Kosongkan jika tidak ingin mengubah gambar
                            </p>
                            @error('image')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="button_text" class="block text-sm font-medium text-gray-700 mb-2">
                                    Teks Tombol
                                </label>
                                <input type="text" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('button_text') border-red-500 @enderror" 
                                       id="button_text" 
                                       name="button_text" 
                                       value="{{ old('button_text', $slider->button_text) }}">
                                @error('button_text')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="button_url" class="block text-sm font-medium text-gray-700 mb-2">
                                    URL Tombol
                                </label>
                                <input type="url" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('button_url') border-red-500 @enderror" 
                                       id="button_url" 
                                       name="button_url" 
                                       value="{{ old('button_url', $slider->button_url) }}">
                                @error('button_url')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label for="background_color" class="block text-sm font-medium text-gray-700 mb-2">
                                Warna Background <span class="text-red-500">*</span>
                            </label>
                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('background_color') border-red-500 @enderror" 
                                    id="background_color" 
                                    name="background_color" 
                                    required>
                                <option value="">Pilih Warna</option>
                                <option value="hospital-green" {{ old('background_color', $slider->background_color) == 'hospital-green' ? 'selected' : '' }}>Hijau Hospital</option>
                                <option value="blue-600" {{ old('background_color', $slider->background_color) == 'blue-600' ? 'selected' : '' }}>Biru</option>
                                <option value="purple-600" {{ old('background_color', $slider->background_color) == 'purple-600' ? 'selected' : '' }}>Ungu</option>
                                <option value="red-600" {{ old('background_color', $slider->background_color) == 'red-600' ? 'selected' : '' }}>Merah</option>
                                <option value="indigo-600" {{ old('background_color', $slider->background_color) == 'indigo-600' ? 'selected' : '' }}>Indigo</option>
                                <option value="pink-600" {{ old('background_color', $slider->background_color) == 'pink-600' ? 'selected' : '' }}>Pink</option>
                            </select>
                            @error('background_color')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="button_color" class="block text-sm font-medium text-gray-700 mb-2">
                                Warna Tombol <span class="text-red-500">*</span>
                            </label>
                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('button_color') border-red-500 @enderror" 
                                    id="button_color" 
                                    name="button_color" 
                                    required>
                                <option value="">Pilih Warna</option>
                                <option value="hospital-green" {{ old('button_color', $slider->button_color) == 'hospital-green' ? 'selected' : '' }}>Hijau Hospital</option>
                                <option value="white" {{ old('button_color', $slider->button_color) == 'white' ? 'selected' : '' }}>Putih</option>
                                <option value="blue-600" {{ old('button_color', $slider->button_color) == 'blue-600' ? 'selected' : '' }}>Biru</option>
                                <option value="red-600" {{ old('button_color', $slider->button_color) == 'red-600' ? 'selected' : '' }}>Merah</option>
                            </select>
                            @error('button_color')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">
                                Urutan <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('sort_order') border-red-500 @enderror" 
                                   id="sort_order" 
                                   name="sort_order" 
                                   value="{{ old('sort_order', $slider->sort_order) }}" 
                                   min="0" 
                                   required>
                            <p class="mt-1 text-sm text-gray-500">
                                Angka yang lebih kecil akan ditampilkan lebih dulu
                            </p>
                            @error('sort_order')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1" 
                                       {{ old('is_active', $slider->is_active) ? 'checked' : '' }}>
                                <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                    Aktif
                                </label>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                Centang untuk menampilkan slider di halaman depan
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end space-x-3">
                    <a href="{{ route('admin.sliders.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition duration-300">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-300">
                        <i class="fas fa-save mr-2"></i>Update Slider
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
