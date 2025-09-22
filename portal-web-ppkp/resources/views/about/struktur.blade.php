@extends('layouts.app')

@section('title', 'Struktur Organisasi - PPKP DKI Jakarta')
@section('description', 'Struktur organisasi PPKP DKI Jakarta - Pusat Pelayanan Kesehatan Perkotaan')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-hospital-green to-green-600 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Struktur Organisasi</h1>
                <p class="text-xl md:text-2xl text-green-100">PPKP DKI Jakarta</p>
                <p class="text-lg text-green-200 mt-2">Pusat Pelayanan Kesehatan Perkotaan</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <div class="bg-white shadow-sm border-b">
        <div class="container mx-auto px-4 py-4">
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('about.profil') }}" 
                   class="px-6 py-3 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                    <i class="fas fa-building mr-2"></i>Profil PPKP
                </a>
                <a href="{{ route('about.struktur') }}" 
                   class="px-6 py-3 rounded-lg font-medium bg-hospital-green text-white">
                    <i class="fas fa-sitemap mr-2"></i>Struktur Organisasi
                </a>
                <a href="{{ route('about.visimisi') }}" 
                   class="px-6 py-3 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                    <i class="fas fa-bullseye mr-2"></i>Visi & Misi
                </a>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto">
            @include('about.partials.struktur')
        </div>
    </div>
</div>
@endsection
