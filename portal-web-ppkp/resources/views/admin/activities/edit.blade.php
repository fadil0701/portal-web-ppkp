@extends('layouts.admin')

@section('title', 'Edit Kegiatan')
@section('page-title', 'Edit Kegiatan')
@section('page-description', 'Edit data kegiatan')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Form Edit Kegiatan</h3>
    </div>

    <form action="{{ route('admin.activities.update', $activity) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Judul -->
            <div class="md:col-span-2">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Kegiatan *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $activity->title) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('title') border-red-500 @enderror" 
                       required>
                @error('title')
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
                    <option value="Seminar" {{ old('category', $activity->category) == 'Seminar' ? 'selected' : '' }}>Seminar</option>
                    <option value="Workshop" {{ old('category', $activity->category) == 'Workshop' ? 'selected' : '' }}>Workshop</option>
                    <option value="Pelatihan" {{ old('category', $activity->category) == 'Pelatihan' ? 'selected' : '' }}>Pelatihan</option>
                    <option value="Konsultasi" {{ old('category', $activity->category) == 'Konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                    <option value="Screening" {{ old('category', $activity->category) == 'Screening' ? 'selected' : '' }}>Screening</option>
                    <option value="Vaksinasi" {{ old('category', $activity->category) == 'Vaksinasi' ? 'selected' : '' }}>Vaksinasi</option>
                    <option value="Edukasi" {{ old('category', $activity->category) == 'Edukasi' ? 'selected' : '' }}>Edukasi</option>
                    <option value="Lainnya" {{ old('category', $activity->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Organizer -->
            <div>
                <label for="organizer" class="block text-sm font-medium text-gray-700 mb-2">Penyelenggara</label>
                <input type="text" name="organizer" id="organizer" value="{{ old('organizer', $activity->organizer) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('organizer') border-red-500 @enderror">
                @error('organizer')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Mulai -->
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai *</label>
                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $activity->start_date->format('Y-m-d')) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('start_date') border-red-500 @enderror" 
                       required>
                @error('start_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Selesai -->
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $activity->end_date ? $activity->end_date->format('Y-m-d') : '') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('end_date') border-red-500 @enderror">
                @error('end_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Waktu Mulai -->
            <div>
                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Mulai</label>
                <input type="time" name="start_time" id="start_time" value="{{ old('start_time', $activity->start_time ? $activity->start_time->format('H:i') : '') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('start_time') border-red-500 @enderror">
                @error('start_time')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Waktu Selesai -->
            <div>
                <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Selesai</label>
                <input type="time" name="end_time" id="end_time" value="{{ old('end_time', $activity->end_time ? $activity->end_time->format('H:i') : '') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('end_time') border-red-500 @enderror">
                @error('end_time')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Lokasi -->
            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label>
                <input type="text" name="location" id="location" value="{{ old('location', $activity->location) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('location') border-red-500 @enderror">
                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Maksimal Peserta -->
            <div>
                <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">Maksimal Peserta</label>
                <input type="number" name="max_participants" id="max_participants" value="{{ old('max_participants', $activity->max_participants) }}" min="1"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('max_participants') border-red-500 @enderror">
                @error('max_participants')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Biaya -->
            <div>
                <label for="fee" class="block text-sm font-medium text-gray-700 mb-2">Biaya (Rp)</label>
                <input type="number" name="fee" id="fee" value="{{ old('fee', $activity->fee) }}" min="0" step="0.01"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('fee') border-red-500 @enderror">
                @error('fee')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Kosongkan jika gratis</p>
            </div>

            <!-- Urutan -->
            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Urutan Tampil</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $activity->sort_order) }}" min="0"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('sort_order') border-red-500 @enderror">
                @error('sort_order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Gambar -->
            <div class="md:col-span-2">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Gambar Kegiatan</label>
                @if($activity->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}" class="h-32 w-32 rounded-lg object-cover">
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
                <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Singkat</label>
                <textarea name="short_description" id="short_description" rows="3" maxlength="500"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('short_description') border-red-500 @enderror">{{ old('short_description', $activity->short_description) }}</textarea>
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
                          required>{{ old('description', $activity->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Persyaratan -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Persyaratan</label>
                <div id="requirements-container">
                    @foreach(old('requirements', $activity->requirements ?? []) as $index => $requirement)
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="requirements[]" value="{{ $requirement }}" placeholder="Masukkan persyaratan" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('requirements') border-red-500 @enderror">
                        @if($index > 0)
                            <button type="button" onclick="removeRequirement(this)" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">
                                <i class="fas fa-minus"></i>
                            </button>
                        @else
                            <button type="button" onclick="addRequirement()" class="bg-hospital-green text-white px-3 py-2 rounded-lg hover:bg-green-600">
                                <i class="fas fa-plus"></i>
                            </button>
                        @endif
                    </div>
                    @endforeach
                    @if(empty(old('requirements', $activity->requirements ?? [])))
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="requirements[]" placeholder="Masukkan persyaratan" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('requirements') border-red-500 @enderror">
                        <button type="button" onclick="addRequirement()" class="bg-hospital-green text-white px-3 py-2 rounded-lg hover:bg-green-600">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    @endif
                </div>
                @error('requirements')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Manfaat -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Manfaat</label>
                <div id="benefits-container">
                    @foreach(old('benefits', $activity->benefits ?? []) as $index => $benefit)
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="benefits[]" value="{{ $benefit }}" placeholder="Masukkan manfaat" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('benefits') border-red-500 @enderror">
                        @if($index > 0)
                            <button type="button" onclick="removeBenefit(this)" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">
                                <i class="fas fa-minus"></i>
                            </button>
                        @else
                            <button type="button" onclick="addBenefit()" class="bg-hospital-green text-white px-3 py-2 rounded-lg hover:bg-green-600">
                                <i class="fas fa-plus"></i>
                            </button>
                        @endif
                    </div>
                    @endforeach
                    @if(empty(old('benefits', $activity->benefits ?? [])))
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="benefits[]" placeholder="Masukkan manfaat" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('benefits') border-red-500 @enderror">
                        <button type="button" onclick="addBenefit()" class="bg-hospital-green text-white px-3 py-2 rounded-lg hover:bg-green-600">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    @endif
                </div>
                @error('benefits')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kontak -->
            <div>
                <label for="contact_person" class="block text-sm font-medium text-gray-700 mb-2">Nama Kontak</label>
                <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person', $activity->contact_person) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('contact_person') border-red-500 @enderror">
                @error('contact_person')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-2">Telepon Kontak</label>
                <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', $activity->contact_phone) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('contact_phone') border-red-500 @enderror">
                @error('contact_phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-2">Email Kontak</label>
                <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $activity->contact_email) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent @error('contact_email') border-red-500 @enderror">
                @error('contact_email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="md:col-span-2">
                <div class="flex space-x-6">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" 
                               {{ old('is_active', $activity->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Aktif</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="is_featured" id="is_featured" value="1" 
                               {{ old('is_featured', $activity->is_featured) ? 'checked' : '' }}
                               class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                        <label for="is_featured" class="ml-2 text-sm text-gray-700">Kegiatan Unggulan</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="is_registration_open" id="is_registration_open" value="1" 
                               {{ old('is_registration_open', $activity->is_registration_open) ? 'checked' : '' }}
                               class="h-4 w-4 text-hospital-green focus:ring-hospital-green border-gray-300 rounded">
                        <label for="is_registration_open" class="ml-2 text-sm text-gray-700">Pendaftaran Dibuka</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('admin.activities.index') }}" 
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
function addRequirement() {
    const container = document.getElementById('requirements-container');
    const newRequirement = document.createElement('div');
    newRequirement.className = 'flex items-center space-x-2 mb-2';
    newRequirement.innerHTML = `
        <input type="text" name="requirements[]" placeholder="Masukkan persyaratan" 
               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent">
        <button type="button" onclick="removeRequirement(this)" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(newRequirement);
}

function removeRequirement(button) {
    button.parentElement.remove();
}

function addBenefit() {
    const container = document.getElementById('benefits-container');
    const newBenefit = document.createElement('div');
    newBenefit.className = 'flex items-center space-x-2 mb-2';
    newBenefit.innerHTML = `
        <input type="text" name="benefits[]" placeholder="Masukkan manfaat" 
               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hospital-green focus:border-transparent">
        <button type="button" onclick="removeBenefit(this)" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(newBenefit);
}

function removeBenefit(button) {
    button.parentElement.remove();
}
</script>
@endsection
