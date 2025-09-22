@extends('layouts.admin')

@section('title', 'Kelola FAQ')
@section('page-title', 'Kelola FAQ')
@section('page-description', 'Kelola data FAQ PPKP DKI Jakarta')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Daftar FAQ</h3>
            <a href="{{ route('admin.faqs.create') }}" class="bg-hospital-green text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah FAQ
            </a>
        </div>
    </div>

    <div class="p-6">
        @if($faqs->count() > 0)
            <div class="space-y-4">
                @foreach($faqs as $faq)
                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <h4 class="text-lg font-medium text-gray-900">{{ $faq->question }}</h4>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $faq->category }}
                                </span>
                                @if($faq->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </div>
                            <p class="text-gray-600 text-sm mb-3">{{ Str::limit($faq->answer, 200) }}</p>
                            <div class="flex items-center text-xs text-gray-500">
                                <span>Urutan: {{ $faq->sort_order }}</span>
                                <span class="mx-2">•</span>
                                <span>Dibuat: {{ $faq->created_at->format('d M Y H:i') }}</span>
                            </div>
                        </div>
                        <div class="flex space-x-2 ml-4">
                            <a href="{{ route('admin.faqs.show', $faq) }}" 
                               class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50" 
                               title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.faqs.edit', $faq) }}" 
                               class="text-indigo-600 hover:text-indigo-900 p-2 rounded-lg hover:bg-indigo-50" 
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="inline" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus FAQ ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50" 
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $faqs->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-question-circle text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada FAQ</h3>
                <p class="text-gray-500 mb-6">Mulai dengan menambahkan FAQ pertama.</p>
                <a href="{{ route('admin.faqs.create') }}" class="bg-hospital-green text-white px-6 py-3 rounded-lg hover:bg-green-600 transition-colors">
                    <i class="fas fa-plus mr-2"></i>Tambah FAQ
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
