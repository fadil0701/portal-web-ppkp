<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Slider;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sliders = [
            [
                'title' => 'Pelayanan Medis Terlengkap',
                'description' => 'Dengan 16 klinik yang tersebar di seluruh Jakarta, kami menyediakan pelayanan kesehatan yang mudah diakses dan berkualitas tinggi.',
                'image' => 'sliders/sample-slider-1.jpg',
                'button_text' => 'Lihat Layanan',
                'button_url' => '/services',
                'button_color' => 'white',
                'background_color' => 'hospital-green',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Dokter Spesialis Berpengalaman',
                'description' => 'Tim dokter spesialis kami siap memberikan pelayanan kesehatan terbaik dengan pengalaman dan keahlian yang mumpuni.',
                'image' => 'sliders/sample-slider-2.jpg',
                'button_text' => 'Cari Dokter',
                'button_url' => '/doctors',
                'button_color' => 'white',
                'background_color' => 'blue-600',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Teknologi Medis Modern',
                'description' => 'Dilengkapi dengan peralatan medis terbaru dan sistem informasi kesehatan yang terintegrasi untuk pelayanan yang optimal.',
                'image' => 'sliders/sample-slider-3.jpg',
                'button_text' => 'Pelajari Lebih Lanjut',
                'button_url' => '/about',
                'button_color' => 'white',
                'background_color' => 'purple-600',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Pelayanan 24 Jam',
                'description' => 'Unit Gawat Darurat kami siap melayani 24 jam untuk memberikan pertolongan pertama yang cepat dan tepat.',
                'image' => 'sliders/sample-slider-4.jpg',
                'button_text' => 'Kontak Darurat',
                'button_url' => '/contact',
                'button_color' => 'white',
                'background_color' => 'red-600',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($sliders as $slider) {
            Slider::create($slider);
        }
    }
}
