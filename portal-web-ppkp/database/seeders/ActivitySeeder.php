<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activities = [
            [
                'title' => 'Seminar Kesehatan Jantung',
                'description' => 'Seminar kesehatan jantung yang akan membahas tentang pencegahan penyakit jantung, pola hidup sehat, dan deteksi dini penyakit kardiovaskular. Seminar ini akan diisi oleh dokter spesialis jantung berpengalaman dan terbuka untuk umum.',
                'short_description' => 'Seminar kesehatan jantung dengan dokter spesialis untuk pencegahan dan deteksi dini penyakit kardiovaskular.',
                'category' => 'Seminar',
                'start_date' => now()->addDays(7)->format('Y-m-d'),
                'end_date' => now()->addDays(7)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '12:00',
                'location' => 'Aula Utama PPKP DKI Jakarta',
                'organizer' => 'PPKP DKI Jakarta',
                'max_participants' => 100,
                'fee' => 0,
                'requirements' => [
                    'Membawa kartu identitas',
                    'Mendaftar minimal 3 hari sebelum acara',
                    'Mengisi form kesehatan'
                ],
                'benefits' => [
                    'Konsultasi gratis dengan dokter spesialis',
                    'Pemeriksaan tekanan darah gratis',
                    'Sertifikat kehadiran',
                    'Materi seminar dalam bentuk digital'
                ],
                'contact_person' => 'Dr. Sarah Wijaya',
                'contact_phone' => '0812-3456-7890',
                'contact_email' => 'sarah.wijaya@ppkp-dki.go.id',
                'is_registration_open' => true,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'title' => 'Workshop Pertolongan Pertama',
                'description' => 'Workshop praktis tentang pertolongan pertama yang akan mengajarkan teknik-teknik dasar pertolongan pertama seperti CPR, penanganan luka, dan penanganan kondisi darurat. Workshop ini sangat berguna untuk masyarakat umum dan tenaga kesehatan.',
                'short_description' => 'Workshop praktis pertolongan pertama dengan teknik CPR dan penanganan kondisi darurat.',
                'category' => 'Workshop',
                'start_date' => now()->addDays(14)->format('Y-m-d'),
                'end_date' => now()->addDays(15)->format('Y-m-d'),
                'start_time' => '08:00',
                'end_time' => '17:00',
                'location' => 'Laboratorium PPKP DKI Jakarta',
                'organizer' => 'PPKP DKI Jakarta',
                'max_participants' => 30,
                'fee' => 150000,
                'requirements' => [
                    'Usia minimal 18 tahun',
                    'Membawa kartu identitas',
                    'Mengisi form pendaftaran',
                    'Membayar biaya workshop'
                ],
                'benefits' => [
                    'Sertifikat resmi pertolongan pertama',
                    'Praktik langsung dengan manekin',
                    'Materi workshop lengkap',
                    'Konsultasi lanjutan gratis'
                ],
                'contact_person' => 'Bpk. Ahmad Rizki',
                'contact_phone' => '0813-4567-8901',
                'contact_email' => 'ahmad.rizki@ppkp-dki.go.id',
                'is_registration_open' => true,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'title' => 'Screening Kesehatan Gratis',
                'description' => 'Program screening kesehatan gratis untuk masyarakat yang meliputi pemeriksaan tekanan darah, gula darah, kolesterol, dan konsultasi kesehatan umum. Program ini bertujuan untuk deteksi dini berbagai penyakit dan meningkatkan kesadaran masyarakat akan pentingnya pemeriksaan kesehatan rutin.',
                'short_description' => 'Screening kesehatan gratis meliputi tekanan darah, gula darah, kolesterol, dan konsultasi kesehatan.',
                'category' => 'Screening',
                'start_date' => now()->addDays(3)->format('Y-m-d'),
                'end_date' => now()->addDays(3)->format('Y-m-d'),
                'start_time' => '07:00',
                'end_time' => '15:00',
                'location' => 'Lobby Utama PPKP DKI Jakarta',
                'organizer' => 'PPKP DKI Jakarta',
                'max_participants' => 200,
                'fee' => 0,
                'requirements' => [
                    'Membawa kartu identitas',
                    'Puasa 8 jam untuk pemeriksaan gula darah',
                    'Mengisi form kesehatan'
                ],
                'benefits' => [
                    'Pemeriksaan kesehatan lengkap gratis',
                    'Konsultasi dengan dokter',
                    'Hasil pemeriksaan langsung',
                    'Rekomendasi tindak lanjut'
                ],
                'contact_person' => 'Ibu Maria Sari',
                'contact_phone' => '0814-5678-9012',
                'contact_email' => 'maria.sari@ppkp-dki.go.id',
                'is_registration_open' => true,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'title' => 'Pelatihan Kesehatan Mental',
                'description' => 'Pelatihan kesehatan mental yang akan membahas tentang manajemen stres, teknik relaksasi, dan pencegahan gangguan mental. Pelatihan ini sangat penting untuk meningkatkan kesejahteraan mental masyarakat, terutama di era modern yang penuh tekanan.',
                'short_description' => 'Pelatihan kesehatan mental dengan fokus manajemen stres dan teknik relaksasi.',
                'category' => 'Pelatihan',
                'start_date' => now()->addDays(21)->format('Y-m-d'),
                'end_date' => now()->addDays(23)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '16:00',
                'location' => 'Ruang Pelatihan PPKP DKI Jakarta',
                'organizer' => 'PPKP DKI Jakarta',
                'max_participants' => 25,
                'fee' => 200000,
                'requirements' => [
                    'Usia minimal 20 tahun',
                    'Membawa kartu identitas',
                    'Mengisi form psikologis',
                    'Membayar biaya pelatihan'
                ],
                'benefits' => [
                    'Sertifikat pelatihan kesehatan mental',
                    'Teknik relaksasi praktis',
                    'Konseling individual gratis',
                    'Materi pelatihan digital'
                ],
                'contact_person' => 'Dr. Lisa Hartono',
                'contact_phone' => '0815-6789-0123',
                'contact_email' => 'lisa.hartono@ppkp-dki.go.id',
                'is_registration_open' => true,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'title' => 'Program Vaksinasi COVID-19',
                'description' => 'Program vaksinasi COVID-19 untuk masyarakat umum dengan vaksin terbaru yang telah mendapat izin edar. Program ini bertujuan untuk meningkatkan kekebalan masyarakat terhadap COVID-19 dan mendukung program vaksinasi nasional.',
                'short_description' => 'Program vaksinasi COVID-19 untuk masyarakat umum dengan vaksin terbaru.',
                'category' => 'Vaksinasi',
                'start_date' => now()->addDays(1)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'start_time' => '08:00',
                'end_time' => '16:00',
                'location' => 'Klinik Vaksinasi PPKP DKI Jakarta',
                'organizer' => 'PPKP DKI Jakarta',
                'max_participants' => 500,
                'fee' => 0,
                'requirements' => [
                    'Membawa kartu identitas',
                    'Membawa kartu vaksin sebelumnya (jika ada)',
                      'Mengisi form kesehatan',
                    'Tidak dalam kondisi sakit'
                ],
                'benefits' => [
                    'Vaksinasi COVID-19 gratis',
                    'Kartu vaksin digital',
                    'Monitoring pasca vaksinasi',
                    'Konsultasi kesehatan gratis'
                ],
                'contact_person' => 'Bpk. Dr. Robert Tan',
                'contact_phone' => '0816-7890-1234',
                'contact_email' => 'robert.tan@ppkp-dki.go.id',
                'is_registration_open' => true,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5
            ]
        ];

        foreach ($activities as $activityData) {
            $activityData['slug'] = \Illuminate\Support\Str::slug($activityData['title']);
            Activity::create($activityData);
        }
    }
}
