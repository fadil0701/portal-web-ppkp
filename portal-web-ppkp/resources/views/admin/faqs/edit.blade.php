@extends('layouts.admin')

@section('title', 'Edit FAQ')
@section('page-title', 'Edit FAQ')
@section('page-description', 'Edit data FAQ')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Form Edit FAQ</h3>
    </div>

    <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Pertanyaan -->
            <div class="md:col-span-2">
                <label for="question" class="block text-sm font-medium text-gray-700 mb-2">Pertanyaan *</label>
                <input type="text" name="question" id="question" value="{{ old('question', $faq->question) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('question') border-red-500 @enderror" 
                       required maxlength="500">
                @error('question')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Maksimal 500 karakter</p>
            </div>

            <!-- Kategori -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                <select name="category" id="category" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('category') border-red-500 @enderror" 
                        required>
                    <option value="">Pilih Kategori</option>
                    <option value="Umum" {{ old('category', $faq->category) == 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option value="Pendaftaran" {{ old('category', $faq->category) == 'Pendaftaran' ? 'selected' : '' }}>Pendaftaran</option>
                    <option value="Layanan" {{ old('category', $faq->category) == 'Layanan' ? 'selected' : '' }}>Layanan</option>
                    <option value="Pembayaran" {{ old('category', $faq->category) == 'Pembayaran' ? 'selected' : '' }}>Pembayaran</option>
                    <option value="Jadwal" {{ old('category', $faq->category) == 'Jadwal' ? 'selected' : '' }}>Jadwal</option>
                    <option value="Dokter" {{ old('category', $faq->category) == 'Dokter' ? 'selected' : '' }}>Dokter</option>
                    <option value="Lokasi" {{ old('category', $faq->category) == 'Lokasi' ? 'selected' : '' }}>Lokasi</option>
                    <option value="Lainnya" {{ old('category', $faq->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Urutan -->
            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Urutan Tampil</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $faq->sort_order) }}" min="0"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('sort_order') border-red-500 @enderror">
                @error('sort_order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jawaban -->
            <div class="md:col-span-2">
                <label for="answer" class="block text-sm font-medium text-gray-700 mb-2">Jawaban *</label>
                <textarea name="answer" id="answer" rows="8" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('answer') border-red-500 @enderror" 
                          required>{{ old('answer', $faq->answer) }}</textarea>
                @error('answer')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="md:col-span-2">
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                           {{ old('is_active', $faq->is_active) ? 'checked' : '' }}
                           class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                    <label for="is_active" class="ml-2 text-sm text-gray-700">Aktif</label>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('admin.faqs.index') }}" 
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
