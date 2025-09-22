<div class="bg-white rounded-lg shadow-lg p-8">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Profil PPKP DKI Jakarta</h2>
        <div class="w-24 h-1 bg-hospital-green mx-auto"></div>
    </div>

    <div class="prose prose-lg max-w-none">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <div>
                <img src="{{ asset('images/ppkp-building.jpg') }}" alt="Gedung PPKP DKI Jakarta" 
                     class="w-full h-64 object-cover rounded-lg shadow-md"
                     onerror="this.src='https://via.placeholder.com/600x300/22c55e/ffffff?text=PPKP+DKI+Jakarta'">
            </div>
            <div class="space-y-6">
                <h3 class="text-2xl font-semibold text-gray-800">Tentang PPKP</h3>
                <p class="text-gray-600 leading-relaxed">
                    Pusat Pelayanan Kesehatan Perkotaan (PPKP) DKI Jakarta adalah unit pelayanan kesehatan 
                    yang berada di bawah Pemerintah Provinsi DKI Jakarta. PPKP didirikan untuk memberikan 
                    pelayanan kesehatan yang berkualitas dan terjangkau bagi seluruh masyarakat Jakarta.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Sejak didirikan, PPKP telah menjadi pusat rujukan pelayanan kesehatan di Jakarta dengan 
                    berbagai fasilitas dan layanan kesehatan yang lengkap, didukung oleh tenaga medis 
                    profesional dan peralatan medis modern.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="text-center p-6 bg-green-50 rounded-lg">
                <div class="text-4xl font-bold text-hospital-green mb-2">15+</div>
                <div class="text-gray-600">Tahun Pengalaman</div>
            </div>
            <div class="text-center p-6 bg-green-50 rounded-lg">
                <div class="text-4xl font-bold text-hospital-green mb-2">50+</div>
                <div class="text-gray-600">Lokasi Klinik</div>
            </div>
            <div class="text-center p-6 bg-green-50 rounded-lg">
                <div class="text-4xl font-bold text-hospital-green mb-2">1000+</div>
                <div class="text-gray-600">Tenaga Medis</div>
            </div>
        </div>

        <div class="mb-8">
            <h3 class="text-2xl font-semibold text-gray-800 mb-4">Sejarah Singkat</h3>
            <div class="space-y-4">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-8 h-8 bg-hospital-green rounded-full flex items-center justify-center text-white font-bold">1</div>
                    <div>
                        <h4 class="font-semibold text-gray-800">2008 - Pendirian</h4>
                        <p class="text-gray-600">PPKP DKI Jakarta didirikan sebagai unit pelayanan kesehatan di bawah Pemerintah Provinsi DKI Jakarta.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-8 h-8 bg-hospital-green rounded-full flex items-center justify-center text-white font-bold">2</div>
                    <div>
                        <h4 class="font-semibold text-gray-800">2010 - Ekspansi</h4>
                        <p class="text-gray-600">Pembukaan klinik-klinik cabang di berbagai wilayah Jakarta untuk menjangkau lebih banyak masyarakat.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-8 h-8 bg-hospital-green rounded-full flex items-center justify-center text-white font-bold">3</div>
                    <div>
                        <h4 class="font-semibold text-gray-800">2015 - Modernisasi</h4>
                        <p class="text-gray-600">Pengadaan peralatan medis modern dan peningkatan kualitas pelayanan kesehatan.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-8 h-8 bg-hospital-green rounded-full flex items-center justify-center text-white font-bold">4</div>
                    <div>
                        <h4 class="font-semibold text-gray-800">2020 - Digitalisasi</h4>
                        <p class="text-gray-600">Implementasi sistem informasi kesehatan dan layanan digital untuk kemudahan akses masyarakat.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-8">
            <h3 class="text-2xl font-semibold text-gray-800 mb-4">Layanan Utama</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-user-md text-2xl text-hospital-green"></i>
                    <div>
                        <h4 class="font-semibold text-gray-800">Pelayanan Medis Umum</h4>
                        <p class="text-gray-600 text-sm">Konsultasi dan pengobatan untuk berbagai penyakit umum</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-tooth text-2xl text-hospital-green"></i>
                    <div>
                        <h4 class="font-semibold text-gray-800">Pelayanan Gigi</h4>
                        <p class="text-gray-600 text-sm">Perawatan dan pengobatan gigi dan mulut</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-heart text-2xl text-hospital-green"></i>
                    <div>
                        <h4 class="font-semibold text-gray-800">Kesehatan Ibu dan Anak</h4>
                        <p class="text-gray-600 text-sm">Pelayanan kesehatan khusus ibu hamil dan anak</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-syringe text-2xl text-hospital-green"></i>
                    <div>
                        <h4 class="font-semibold text-gray-800">Imunisasi</h4>
                        <p class="text-gray-600 text-sm">Program imunisasi rutin dan vaksinasi</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-hospital-green to-green-600 text-white p-8 rounded-lg">
            <h3 class="text-2xl font-semibold mb-4">Komitmen Kami</h3>
            <p class="text-lg leading-relaxed">
                PPKP DKI Jakarta berkomitmen untuk memberikan pelayanan kesehatan yang berkualitas, 
                terjangkau, dan mudah diakses oleh seluruh masyarakat Jakarta. Kami terus berinovasi 
                dan meningkatkan kualitas pelayanan untuk mewujudkan Jakarta yang sehat dan sejahtera.
            </p>
        </div>
    </div>
</div>
