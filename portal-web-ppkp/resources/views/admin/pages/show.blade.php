@extends('layouts.admin')

@section('title', 'Detail Halaman')
@section('page-title', 'Detail Halaman')
@section('page-description', 'Lihat detail data halaman')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Detail Halaman</h3>
            <div class="flex space-x-2">
                <a href="{{ route('admin.pages.edit', $page) }}" 
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.pages.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="space-y-6">
            <!-- Header Halaman -->
            <div class="text-center">
                @if($page->featured_image)
                    <img src="{{ asset('storage/' . $page->featured_image) }}" alt="{{ $page->title }}" 
                         class="h-48 w-full object-cover rounded-lg mx-auto mb-6">
                @endif
                
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $page->title }}</h1>
                
                <div class="flex items-center justify-center space-x-4 mb-6">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        {{ $page->page_type }}
                    </span>
                    
                    @if($page->is_published)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Diterbitkan
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock mr-1"></i>Draft
                        </span>
                    @endif
                </div>
                
                @if($page->excerpt)
                    <p class="text-lg text-gray-600 max-w-3xl mx-auto">{{ $page->excerpt }}</p>
                @endif
            </div>

            <!-- Ringkasan -->
            @if($page->excerpt)
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan</h3>
                <div class="bg-gray-50 rounded-lg p-6">
                    <p class="text-gray-900">{{ $page->excerpt }}</p>
                </div>
            </div>
            @endif

            <!-- Konten Halaman -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Konten Halaman</h3>
                <div class="prose max-w-none">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="whitespace-pre-line text-gray-900">{{ $page->content }}</div>
                    </div>
                </div>
            </div>

            <!-- SEO Information -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi SEO</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Meta Title</h4>
                        <p class="text-gray-900 bg-gray-50 rounded p-3">
                            {{ $page->meta_title ?: 'Tidak diisi' }}
                        </p>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Meta Description</h4>
                        <p class="text-gray-900 bg-gray-50 rounded p-3">
                            {{ $page->meta_description ?: 'Tidak diisi' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Informasi Sistem -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Sistem</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">URL Slug</p>
                            <code class="text-sm bg-gray-100 px-2 py-1 rounded">/{{ $page->slug }}</code>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Tipe Halaman</p>
                            <p class="text-gray-900 font-medium">{{ $page->page_type }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            @if($page->is_published)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Diterbitkan
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Draft
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Urutan Tampil</p>
                            <p class="text-gray-900">{{ $page->sort_order }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Dibuat</p>
                            <p class="text-gray-900">{{ $page->created_at->format('d M Y H:i') }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Diperbarui</p>
                            <p class="text-gray-900">{{ $page->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
