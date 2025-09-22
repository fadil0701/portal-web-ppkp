@extends('layouts.app')

@section('title', 'Pusat Pelayanan Kesehatan Pegawai - Provisi DKI Jakarta ')
@section('description', 'Pusat Pelayanan Kesehatan Pegawai menyediakan pelayanan kesehatan terbaik untuk pegawai negeri dan swasta dengan dokter spesialis berpengalaman.')

@section('content')
<!-- Hero Section -->
<section class="gradient-bg text-white py-20">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h1 class="text-5xl font-bold mb-6">Pusat Pelayanan Kesehatan Pegawai</h1>
            <p class="text-xl mb-8">Memiliki 16 Satuan Pelayanan Kesehatan yang telah terakreditasi</p>
            <p class="text-lg mb-8">"1 Klinik Utama dan 15 Klinik Pratama"</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('doctors.index') }}" class="bg-white text-hospital-blue px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                <i class="fas fa-user-md mr-2"></i>Cari Dokter
            </a>
            <a href="{{ route('clinic-locations.index') }}" class="bg-white text-hospital-green px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                <i class="fas fa-map-marker-alt mr-2"></i>16 Lokasi Klinik
            </a>
            <a href="#services" class="bg-white border-2 text-hospital-blue px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 hover:text-hospital-blue transition duration-300">
                <i class="fas fa-stethoscope mr-2"></i>Layanan Kami
            </a>
            </div>
        </div>
    </div>
</section>

<!-- Hero Slider -->
<section class="relative bg-gray-100 py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Layanan Unggulan Kami</h2>
            <p class="text-xl text-gray-600">Pelayanan kesehatan terbaik dengan teknologi modern</p>
        </div>
        
        <!-- Slider Container -->
        <div class="relative max-w-6xl mx-auto">
            @if($sliders->count() > 0)
                <div id="hero-slider" class="relative overflow-hidden rounded-2xl shadow-2xl">
                    @foreach($sliders as $index => $slider)
                        <div class="slide {{ $index === 0 ? 'active' : '' }} relative bg-gradient-to-r from-{{ $slider->background_color }} to-{{ $slider->background_color }}-600 text-white" 
                             style="background-image: url('{{ asset('storage/' . $slider->image) }}'); background-size: cover; background-position: center;">
                            <div class="absolute inset-0 bg-black bg-opacity-40"></div>
                            <div class="relative z-10 flex items-center min-h-[400px]">
                                <div class="w-full px-8 py-16">
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                                        <div>
                                            <h3 class="text-4xl font-bold mb-4">{{ $slider->title }}</h3>
                                            @if($slider->description)
                                                <p class="text-xl mb-6 text-white opacity-90">{{ $slider->description }}</p>
                                            @endif
                                            @if($slider->button_text && $slider->button_url)
                                                <a href="{{ $slider->button_url }}" 
                                                   class="inline-block bg-{{ $slider->button_color }} text-{{ $slider->button_color == 'white' ? 'gray-800' : 'white' }} px-6 py-3 rounded-lg font-semibold hover:opacity-90 transition duration-300">
                                                    {{ $slider->button_text }}
                                                </a>
                                            @endif
                                        </div>
                                        <div class="text-center">
                                            <img src="{{ asset('storage/' . $slider->image) }}" 
                                                 alt="{{ $slider->title }}" 
                                                 class="mx-auto rounded-lg shadow-lg" 
                                                 style="max-width: 400px; max-height: 300px; object-fit: cover;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Default slider jika tidak ada data -->
                <div id="hero-slider" class="relative overflow-hidden rounded-2xl shadow-2xl">
                    <div class="slide active relative bg-gradient-to-r from-hospital-green to-green-600 text-white">
                        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
                        <div class="relative z-10 flex items-center min-h-[400px]">
                            <div class="w-full px-8 py-16">
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                                    <div>
                                        <h3 class="text-4xl font-bold mb-4">Selamat Datang di PPKP DKI Jakarta</h3>
                                        <p class="text-xl mb-6 text-green-100">Pusat Pelayanan Kesehatan Pegawai dengan 16 klinik yang tersebar di seluruh Jakarta.</p>
                                        <a href="{{ route('doctors.index') }}" class="bg-white text-hospital-blue px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                                            Lihat Dokter
                                        </a>
                                    </div>
                                    <div class="text-center">
                                        <i class="fas fa-hospital text-8xl text-white opacity-80"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Navigation Arrows -->
            <button id="prev-slide" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white p-3 rounded-full transition duration-300">
                <i class="fas fa-chevron-left text-xl"></i>
            </button>
            <button id="next-slide" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white p-3 rounded-full transition duration-300">
                <i class="fas fa-chevron-right text-xl"></i>
            </button>

            <!-- Dots Indicator -->
            @if($sliders->count() > 0)
                <div class="flex justify-center mt-6 space-x-2">
                    @foreach($sliders as $index => $slider)
                        <button class="dot {{ $index === 0 ? 'active' : '' }} w-3 h-3 rounded-full {{ $index === 0 ? 'bg-hospital-green' : 'bg-gray-400 hover:bg-gray-600' }} transition duration-300"></button>
                    @endforeach
                </div>
            @else
                <div class="flex justify-center mt-6 space-x-2">
                    <button class="dot active w-3 h-3 rounded-full bg-hospital-green transition duration-300"></button>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Quick Actions -->
<section class="bg-white py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <a href="#" class="bg-green-600 text-white p-6 rounded-lg text-center hover:bg-green-700 transition duration-300">
                <i class="fas fa-calendar-plus text-3xl mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">Daftar Online</h3>
                <p class="text-sm">Pendaftaran Online</p>
            </a>
            <a href="#" class="bg-blue-600 text-white p-6 rounded-lg text-center hover:bg-blue-700 transition duration-300">
                <i class="fas fa-heartbeat text-3xl mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">Wisata Kesehatan</h3>
                <p class="text-sm">Paket MCU</p>
            </a>
            <a href="#" class="bg-purple-600 text-white p-6 rounded-lg text-center hover:bg-purple-700 transition duration-300">
                <i class="fas fa-baby text-3xl mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">Maternal Center</h3>
                <p class="text-sm">Layanan Ibu & Anak</p>
            </a>
            <a href="#" class="bg-red-600 text-white p-6 rounded-lg text-center hover:bg-red-700 transition duration-300">
                <i class="fas fa-clock text-3xl mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">Jam Pendaftaran</h3>
                <p class="text-sm">07.30 - 14.00 WIB</p>
            </a>
        </div>
    </div>
</section>

<!-- Doctor Search -->
<section class="bg-gray-100 py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Cari Dokter</h2>
            <p class="text-gray-600">Temukan dokter spesialis yang tepat untuk kebutuhan kesehatan Anda</p>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <form action="{{ route('doctors.search') }}" method="GET" class="bg-white p-8 rounded-lg shadow-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Spesialis</label>
                        <select name="specialization" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-hospital-green focus:border-transparent">
                            <option value="">Pilih Spesialis</option>
                            @foreach(\App\Models\Specialization::where('is_active', true)->get() as $spec)
                                <option value="{{ $spec->name }}">{{ $spec->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dokter</label>
                        <select name="doctor" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-hospital-green focus:border-transparent">
                            <option value="">Pilih Dokter</option>
                            @foreach(\App\Models\Doctor::where('is_active', true)->get() as $doctor)
                                <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilihan Hari</label>
                        <select name="day" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-hospital-green focus:border-transparent">
                            <option value="">Pilih Hari</option>
                            <option value="senin">Senin</option>
                            <option value="selasa">Selasa</option>
                            <option value="rabu">Rabu</option>
                            <option value="kamis">Kamis</option>
                            <option value="jumat">Jumat</option>
                            <option value="sabtu">Sabtu</option>
                        </select>
                    </div>
                </div>
                <div class="text-center mt-6">
                    <button type="submit" class="bg-hospital-green text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-600 transition duration-300">
                        <i class="fas fa-search mr-2"></i>Cari Dokter
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Clinic Locations -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">16 Lokasi Klinik</h2>
            <p class="text-gray-600">Tersebar di berbagai wilayah untuk melayani kesehatan pegawai</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @foreach(\App\Models\ClinicLocation::where('is_active', true)->take(8)->get() as $location)
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition duration-300">
                <div class="flex items-center mb-4">
                    <div class="bg-hospital-green text-white p-3 rounded-lg mr-4">
                        <i class="fas fa-hospital text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ $location->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $location->district }}, {{ $location->city }}</p>
                    </div>
                </div>
                <p class="text-gray-700 text-sm mb-4">{{ Str::limit($location->description, 80) }}</p>
                <div class="flex space-x-2">
                    <a href="{{ route('clinic-locations.show', $location) }}" class="flex-1 bg-green-600 text-white text-center py-2 px-3 rounded-lg hover:bg-green-600 transition duration-300 text-sm font-medium">
                        Detail
                    </a>
                    @if($location->phone)
                    <a href="tel:{{ $location->phone }}" class="bg-gray-600 text-white py-2 px-3 rounded-lg hover:bg-gray-700 transition duration-300 text-sm font-medium">
                        <i class="fas fa-phone"></i>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center">
            <a href="{{ route('clinic-locations.index') }}" class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-600 transition duration-300">
                <i class="fas fa-map-marker-alt mr-2"></i>Lihat Semua Lokasi Klinik
            </a>
        </div>
    </div>
</section>

<!-- Featured Services -->
<section id="services" class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Layanan Unggulan & Prioritas</h2>
            <p class="text-gray-600">"Layanan Terbaik Untuk Kesehatan Anda"</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach(\App\Models\Service::where('is_featured', true)->where('is_active', true)->take(4)->get() as $service)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                <div class="p-6">
                    <div class="text-center">
                        <div class="bg-hospital-green text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-heart text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">{{ $service->name }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ $service->short_description }}</p>
                        <a href="#" class="text-hospital-green font-semibold hover:text-green-600">
                            Detail <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Awards Section -->
<section class="bg-gray-100 py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Penghargaan & Sertifikasi</h2>
            <p class="text-gray-600">Prestasi yang membanggakan dalam pelayanan kesehatan</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <i class="fas fa-trophy text-4xl text-yellow-500 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Sertifikat Akreditasi Rumah Sakit Paripurna</h3>
                <p class="text-gray-600 text-sm">Tahun 2023</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <i class="fas fa-medal text-4xl text-blue-500 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Penghargaan Pelayanan Publik Kategori Pelayanan Prima</h3>
                <p class="text-gray-600 text-sm">Tahun 2023</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <i class="fas fa-star text-4xl text-green-500 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Penghargaan Kepuasan Peserta Terbaik oleh BPJS</h3>
                <p class="text-gray-600 text-sm">Tahun 2023</p>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Gallery</h2>
            <p class="text-gray-600">Fasilitas dan lingkungan PPKP DKI Jakarta</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-gray-200 h-48 rounded-lg flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-hospital text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-600">Ruang OK</p>
                </div>
            </div>
            <div class="bg-gray-200 h-48 rounded-lg flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-eye text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-600">Mata</p>
                </div>
            </div>
            <div class="bg-gray-200 h-48 rounded-lg flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-pills text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-600">Farmasi</p>
                </div>
            </div>
            <div class="bg-gray-200 h-48 rounded-lg flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-wheelchair text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-600">Rehabilitas Medik</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Patient Experience -->
<section class="bg-gray-100 py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Patient Experience</h2>
            <p class="text-gray-600">Cerita penuh inspirasi dari mereka yang telah mempercayai kami</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach(\App\Models\Testimonial::where('is_featured', true)->where('is_active', true)->take(3)->get() as $testimonial)
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <div class="flex items-center mb-4">
                    <div class="bg-hospital-green text-white w-12 h-12 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800">{{ $testimonial->patient_name }}</h4>
                        <p class="text-sm text-gray-600">{{ $testimonial->patient_type }}</p>
                    </div>
                </div>
                <p class="text-gray-700 mb-4">{{ Str::limit($testimonial->testimonial, 150) }}</p>
                <div class="flex text-yellow-500">
                    @for($i = 0; $i < $testimonial->rating; $i++)
                        <i class="fas fa-star"></i>
                    @endfor
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Insurance Partners -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Asuransi</h2>
            <p class="text-gray-600">Kami bekerja sama dengan BPJS Kesehatan & BPJS Ketenagakerjaan</p>
        </div>
        
        <div class="justify-center items-center grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-green-600 p-4 rounded-md shadow-md text-center">
                <p class="font-semibold text-white">BPJS Kesehatan</p>
            </div>
            <!-- <div class="bg-white p-4 rounded-lg shadow-md text-center">
                <p class="font-semibold text-gray-800">Admedika</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-md text-center">
                <p class="font-semibold text-gray-800">BRI Life</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-md text-center">
                <p class="font-semibold text-gray-800">BNI Life</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-md text-center">
                <p class="font-semibold text-gray-800">Fullerton Health</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-md text-center">
                <p class="font-semibold text-gray-800">SOMPO Insurance</p>
            </div> -->
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="bg-gray-100 py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Frequently Asked Questions</h2>
            <p class="text-gray-600">Pertanyaan yang sering diajukan</p>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <div class="space-y-4">
                @foreach(\App\Models\Faq::where('is_active', true)->take(5)->get() as $faq)
                <div class="bg-white rounded-lg shadow-md">
                    <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFAQ({{ $faq->id }})">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $faq->question }}</h3>
                            <i class="fas fa-chevron-down text-gray-500" id="icon-{{ $faq->id }}"></i>
                        </div>
                    </button>
                    <div class="px-6 pb-6 hidden" id="answer-{{ $faq->id }}">
                        <p class="text-gray-700">{{ $faq->answer }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Kontak Kami</h2>
            <p class="text-gray-600">Hubungi kami untuk informasi lebih lanjut</p>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Informasi Kontak</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-hospital-green mr-3"></i>
                                <span class="text-gray-700">Jl. TB Simatupang No. 1, Ragunan, Pasar Minggu, Jakarta Selatan</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone text-hospital-green mr-3"></i>
                                <span class="text-gray-700">(021) 50866999</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-mobile-alt text-hospital-green mr-3"></i>
                                <span class="text-gray-700">+628118712752</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-hospital-green mr-3"></i>
                                <span class="text-gray-700">info.rsudpasarminggu@jakarta.go.id</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Jam Operasional</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-700">Rawat Jalan:</span>
                                <span class="text-gray-700">Senin - Jumat, 07.30 - 14.00 WIB</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">IGD & Rawat Inap:</span>
                                <span class="text-gray-700">24 jam setiap hari</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function toggleFAQ(id) {
        const answer = document.getElementById('answer-' + id);
        const icon = document.getElementById('icon-' + id);
        
        if (answer.classList.contains('hidden')) {
            answer.classList.remove('hidden');
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        } else {
            answer.classList.add('hidden');
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        }
    }
</script>

<!-- Slider Styles -->
<style>
    .slide {
        display: none;
        transition: opacity 0.5s ease-in-out;
    }
    
    .slide.active {
        display: block;
    }
    
    .slide.fade-in {
        opacity: 1;
    }
    
    .slide.fade-out {
        opacity: 0;
    }
    
    #hero-slider {
        position: relative;
    }
    
    .dot.active {
        background-color: #22c55e !important;
    }
    
    .dot:hover {
        background-color: #6b7280 !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .slide .text-4xl {
            font-size: 2rem;
        }
        
        .slide .text-xl {
            font-size: 1.125rem;
        }
        
        .slide .text-8xl {
            font-size: 4rem;
        }
    }
</style>

<!-- Slider JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    const prevBtn = document.getElementById('prev-slide');
    const nextBtn = document.getElementById('next-slide');
    let currentSlide = 0;
    let slideInterval;

    // Function to show specific slide
    function showSlide(index) {
        // Remove active class from all slides and dots
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        
        // Add active class to current slide and dot
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        
        currentSlide = index;
    }

    // Function to go to next slide
    function nextSlide() {
        const nextIndex = (currentSlide + 1) % slides.length;
        showSlide(nextIndex);
    }

    // Function to go to previous slide
    function prevSlide() {
        const prevIndex = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(prevIndex);
    }

    // Function to start auto slide
    function startAutoSlide() {
        slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
    }

    // Function to stop auto slide
    function stopAutoSlide() {
        clearInterval(slideInterval);
    }

    // Event listeners
    nextBtn.addEventListener('click', () => {
        nextSlide();
        stopAutoSlide();
        startAutoSlide(); // Restart auto slide
    });

    prevBtn.addEventListener('click', () => {
        prevSlide();
        stopAutoSlide();
        startAutoSlide(); // Restart auto slide
    });

    // Dot navigation
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
            stopAutoSlide();
            startAutoSlide(); // Restart auto slide
        });
    });

    // Pause auto slide on hover
    const slider = document.getElementById('hero-slider');
    slider.addEventListener('mouseenter', stopAutoSlide);
    slider.addEventListener('mouseleave', startAutoSlide);

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            prevSlide();
            stopAutoSlide();
            startAutoSlide();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
            stopAutoSlide();
            startAutoSlide();
        }
    });

    // Touch/swipe support for mobile
    let startX = 0;
    let endX = 0;

    slider.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
    });

    slider.addEventListener('touchend', (e) => {
        endX = e.changedTouches[0].clientX;
        handleSwipe();
    });

    function handleSwipe() {
        const threshold = 50; // Minimum distance for swipe
        const diff = startX - endX;

        if (Math.abs(diff) > threshold) {
            if (diff > 0) {
                // Swipe left - next slide
                nextSlide();
            } else {
                // Swipe right - previous slide
                prevSlide();
            }
            stopAutoSlide();
            startAutoSlide();
        }
    }

    // Initialize slider
    showSlide(0);
    startAutoSlide();
});
</script>
@endpush
