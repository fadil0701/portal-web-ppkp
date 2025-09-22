@extends('layouts.admin')

@section('title', 'Detail Slider')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Detail Slider: {{ $slider->title }}</h3>
            <div class="flex space-x-2">
                <a href="{{ route('admin.sliders.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <a href="{{ route('admin.sliders.edit', $slider) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition duration-300">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Judul Slider:</strong></label>
                        <p class="text-gray-900">{{ $slider->title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Deskripsi:</strong></label>
                        <div class="text-gray-900">
                            @if($slider->description)
                                {{ $slider->description }}
                            @else
                                <em class="text-gray-500">Tidak ada deskripsi</em>
                            @endif
                        </div>
                    </div>

                    @if($slider->button_text || $slider->button_url)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Tombol:</strong></label>
                            <div class="text-gray-900">
                                @if($slider->button_text)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $slider->button_color == 'white' ? 'bg-gray-100 text-gray-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $slider->button_text }}
                                    </span>
                                @endif
                                @if($slider->button_url)
                                    <br><small class="text-gray-500">URL: <a href="{{ $slider->button_url }}" target="_blank" class="text-blue-600 hover:text-blue-800">{{ $slider->button_url }}</a></small>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Warna Background:</strong></label>
                            <p class="text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $slider->background_color == 'hospital-green' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst(str_replace('-', ' ', $slider->background_color)) }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Warna Tombol:</strong></label>
                            <p class="text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $slider->button_color == 'white' ? 'bg-gray-100 text-gray-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst(str_replace('-', ' ', $slider->button_color)) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Urutan:</strong></label>
                            <p class="text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $slider->sort_order }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Status:</strong></label>
                            <p class="text-gray-900">
                                @if($slider->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Tanggal Dibuat:</strong></label>
                            <p class="text-gray-900">{{ $slider->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Terakhir Diperbarui:</strong></label>
                            <p class="text-gray-900">{{ $slider->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Preview Gambar:</strong></label>
                        @if($slider->image)
                            <div class="text-center">
                                <img src="{{ asset('storage/' . $slider->image) }}" 
                                     alt="{{ $slider->title }}" 
                                     class="w-full h-48 object-cover rounded-lg shadow">
                                <p class="text-gray-500 mt-2 text-sm">
                                    {{ $slider->image }}
                                </p>
                            </div>
                        @else
                            <div class="bg-gray-200 flex items-center justify-center rounded-lg" style="height: 200px;">
                                <div class="text-center">
                                    <i class="fas fa-image text-4xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-500">Tidak ada gambar</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Preview Slider:</strong></label>
                        <div class="border rounded-lg p-4 bg-gradient-to-r from-{{ $slider->background_color }} to-{{ $slider->background_color }}-600 text-white min-h-[150px]">
                            <div class="flex flex-col justify-center h-full">
                                <h5 class="text-lg font-semibold mb-2">{{ $slider->title }}</h5>
                                @if($slider->description)
                                    <p class="mb-3 text-sm opacity-90">{{ Str::limit($slider->description, 100) }}</p>
                                @endif
                                @if($slider->button_text)
                                    <button class="bg-{{ $slider->button_color == 'white' ? 'white text-gray-800' : 'blue-600' }} px-4 py-2 rounded-lg text-sm font-medium self-start">
                                        {{ $slider->button_text }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
