@extends('layouts.admin')

@section('title', 'Detail FAQ')
@section('page-title', 'Detail FAQ')
@section('page-description', 'Lihat detail data FAQ')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Detail FAQ</h3>
            <div class="flex space-x-2">
                <a href="{{ route('admin.faqs.edit', $faq) }}" 
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.faqs.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="space-y-6">
            <!-- Pertanyaan -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Pertanyaan</h3>
                <div class="bg-blue-50 rounded-lg p-6">
                    <h4 class="text-xl font-medium text-blue-900">{{ $faq->question }}</h4>
                </div>
            </div>

            <!-- Jawaban -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Jawaban</h3>
                <div class="bg-gray-50 rounded-lg p-6">
                    <p class="text-gray-900 whitespace-pre-line">{{ $faq->answer }}</p>
                </div>
            </div>

            <!-- Informasi Detail -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Detail</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Kategori</p>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ $faq->category }}
                            </span>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            @if($faq->is_active)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i>Tidak Aktif
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Urutan Tampil</p>
                            <p class="text-gray-900 font-medium">{{ $faq->sort_order }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Dibuat</p>
                            <p class="text-gray-900">{{ $faq->created_at->format('d M Y H:i') }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Diperbarui</p>
                            <p class="text-gray-900">{{ $faq->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
