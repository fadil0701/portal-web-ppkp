@extends('layouts.app')

@section('title', 'Tentang Kami - PPKP DKI Jakarta')
@section('description', 'Tentang PPKP DKI Jakarta - Profil, Struktur Organisasi, dan Visi Misi')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-hospital-green to-green-600 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Tentang Kami</h1>
                <p class="text-xl md:text-2xl text-green-100">PPKP DKI Jakarta</p>
                <p class="text-lg text-green-200 mt-2">Pusat Pelayanan Kesehatan Perkotaan</p>
            </div>
        </div>
    </div>

    <!-- Navigation Dropdown -->
    <div class="bg-white shadow-sm border-b">
        <div class="container mx-auto px-4 py-4">
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('about.profil') }}" 
                   class="px-6 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('about.profil') ? 'bg-hospital-green text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-building mr-2"></i>Profil PPKP
                </a>
                <a href="{{ route('about.struktur') }}" 
                   class="px-6 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('about.struktur') ? 'bg-hospital-green text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-sitemap mr-2"></i>Struktur Organisasi
                </a>
                <a href="{{ route('about.visimisi') }}" 
                   class="px-6 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('about.visimisi') ? 'bg-hospital-green text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-bullseye mr-2"></i>Visi & Misi
                </a>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto">
            @if(request()->routeIs('about.profil'))
                @include('about.partials.profil')
            @elseif(request()->routeIs('about.struktur'))
                @include('about.partials.struktur')
            @elseif(request()->routeIs('about.visimisi'))
                @include('about.partials.visimisi')
            @else
                @include('about.partials.profil')
            @endif
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-hospital-green text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Butuh Bantuan?</h2>
            <p class="text-xl text-green-100 mb-8">Hubungi kami untuk informasi lebih lanjut</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('clinic-locations.index') }}" 
                   class="bg-white text-hospital-green px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                    <i class="fas fa-map-marker-alt mr-2"></i>Lokasi Klinik
                </a>
                <a href="tel:021-1234567" 
                   class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                    <i class="fas fa-phone mr-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
