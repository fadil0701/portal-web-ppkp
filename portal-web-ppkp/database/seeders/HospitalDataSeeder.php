<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HospitalDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Specializations
        $specializations = [
            ['name' => 'ANAK', 'slug' => 'anak', 'description' => 'Spesialis Anak'],
            ['name' => 'ANASTESI', 'slug' => 'anastesi', 'description' => 'Spesialis Anastesi'],
            ['name' => 'BEDAH DIGESTIVE', 'slug' => 'bedah-digestive', 'description' => 'Spesialis Bedah Digestive'],
            ['name' => 'BEDAH ONKOLOGI', 'slug' => 'bedah-onkologi', 'description' => 'Spesialis Bedah Onkologi'],
            ['name' => 'BEDAH SYARAF', 'slug' => 'bedah-syaraf', 'description' => 'Spesialis Bedah Syaraf'],
            ['name' => 'BEDAH TORAKS DAN KARDIOVASKULAR', 'slug' => 'bedah-toraks-kardiovaskular', 'description' => 'Spesialis Bedah Toraks dan Kardiovaskular'],
            ['name' => 'BEDAH UMUM', 'slug' => 'bedah-umum', 'description' => 'Spesialis Bedah Umum'],
            ['name' => 'GIZI KLINIK', 'slug' => 'gizi-klinik', 'description' => 'Spesialis Gizi Klinik'],
            ['name' => 'JANTUNG', 'slug' => 'jantung', 'description' => 'Spesialis Jantung'],
            ['name' => 'KEBIDANAN DAN KANDUNGAN', 'slug' => 'kebidanan-kandungan', 'description' => 'Spesialis Kebidanan dan Kandungan'],
            ['name' => 'KULIT DAN KELAMIN', 'slug' => 'kulit-kelamin', 'description' => 'Spesialis Kulit dan Kelamin'],
            ['name' => 'MATA', 'slug' => 'mata', 'description' => 'Spesialis Mata'],
            ['name' => 'ORTHOPEDI', 'slug' => 'orthopedi', 'description' => 'Spesialis Orthopedi'],
            ['name' => 'PARU', 'slug' => 'paru', 'description' => 'Spesialis Paru'],
            ['name' => 'PENYAKIT DALAM', 'slug' => 'penyakit-dalam', 'description' => 'Spesialis Penyakit Dalam'],
            ['name' => 'PSIKIATRI', 'slug' => 'psikiatri', 'description' => 'Spesialis Psikiatri'],
            ['name' => 'REHAB MEDIK', 'slug' => 'rehab-medik', 'description' => 'Spesialis Rehabilitasi Medik'],
            ['name' => 'SARAF', 'slug' => 'syaraf', 'description' => 'Spesialis Syaraf'],
            ['name' => 'THT', 'slug' => 'tht', 'description' => 'Spesialis THT'],
            ['name' => 'UROLOGI', 'slug' => 'urologi', 'description' => 'Spesialis Urologi'],
        ];

        foreach ($specializations as $spec) {
            \App\Models\Specialization::create($spec);
        }

        // Create Sample Doctors
        $doctors = [
            [
                'name' => 'DR. ACHMAD DIMAS PUTRANTO, SP.B-TKV, MPH',
                'slug' => 'dr-achmad-dimas-putranto',
                'specialization' => 'BEDAH TORAKS DAN KARDIOVASKULAR',
                'education' => 'Spesialis Bedah Toraks dan Kardiovaskular, MPH',
                'experience' => '10 tahun pengalaman',
                'description' => 'Dokter spesialis bedah toraks dan kardiovaskular dengan pengalaman luas.',
                'phone' => '021-50866999',
                'email' => 'achmad.dimas@rsudpasarminggu.com',
                'is_active' => true,
            ],
            [
                'name' => 'DR. ADE HANNY SP.B',
                'slug' => 'dr-ade-hanny',
                'specialization' => 'BEDAH UMUM',
                'education' => 'Spesialis Bedah Umum',
                'experience' => '8 tahun pengalaman',
                'description' => 'Dokter spesialis bedah umum dengan keahlian dalam operasi umum.',
                'phone' => '021-50866999',
                'email' => 'ade.hanny@rsudpasarminggu.com',
                'is_active' => true,
            ],
            [
                'name' => 'DR. ARDI ARDIAN, SP.PD',
                'slug' => 'dr-ardi-ardian',
                'specialization' => 'PENYAKIT DALAM',
                'education' => 'Spesialis Penyakit Dalam',
                'experience' => '12 tahun pengalaman',
                'description' => 'Dokter spesialis penyakit dalam dengan fokus pada diabetes dan hipertensi.',
                'phone' => '021-50866999',
                'email' => 'ardi.ardian@rsudpasarminggu.com',
                'is_active' => true,
            ],
        ];

        foreach ($doctors as $doctor) {
            \App\Models\Doctor::create($doctor);
        }

        // Create Sample Services
        $services = [
            [
                'name' => 'Jantung',
                'slug' => 'jantung',
                'description' => 'Pelayanan Katerisasi Jantung dan Pemasangan Ring',
                'short_description' => 'Layanan jantung terpadu dengan teknologi canggih',
                'category' => 'Prioritas',
                'features' => ['Katerisasi Jantung', 'Pemasangan Ring', 'EKG', 'Ekokardiografi'],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Onkologi Terpadu',
                'slug' => 'onkologi-terpadu',
                'description' => 'Layanan Radioterapi, Layanan Pembedahan Onkologi, Layanan Bedah Saraf, dan Layanan Bedah Onkologi',
                'short_description' => 'Penanganan kanker secara komprehensif',
                'category' => 'Prioritas',
                'features' => ['Radioterapi', 'Kemoterapi', 'Bedah Onkologi', 'Konsultasi Onkologi'],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Medical Check Up',
                'slug' => 'medical-check-up',
                'description' => 'Layanan Pengecekan Kesehatan Secara Komprehensif',
                'short_description' => 'Pemeriksaan kesehatan menyeluruh',
                'category' => 'Prioritas',
                'features' => ['Pemeriksaan Laboratorium', 'Radiologi', 'Konsultasi Dokter', 'Laporan Lengkap'],
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            \App\Models\Service::create($service);
        }

        // Create Sample Testimonials
        $testimonials = [
            [
                'patient_name' => 'Ibu Wiwin',
                'patient_type' => 'Pasien Poliklinik Penyakit Dalam',
                'testimonial' => 'Saya pasien poli penyakit dalam dengan dr.Ardi Ardian,Sp.Pd, yang saya rasakan selama melakukan pengobatan dengan beliau, beliau sangat care dengan saya sebagai pasien dan beliau pun sangat teliti dalam melakukan pemeriksaan dan pemantauan terkait penyakit saya.',
                'rating' => 5,
                'service_used' => 'Poliklinik Penyakit Dalam',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'patient_name' => 'Restu Hanggara',
                'patient_type' => 'Pasien MCU',
                'testimonial' => 'Medical Check Up diusia menengah memang sangat penting, dan saya sangat merasa nyaman melakukan MCU di RSUD Pasar Minggu dengan pelayanan yang nyaman dan harga terjangkau saya bisa mendapatkan pelayanan yang memuaskan dan profesional.',
                'rating' => 5,
                'service_used' => 'Medical Check Up',
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            \App\Models\Testimonial::create($testimonial);
        }

        // Create Sample FAQs
        $faqs = [
            [
                'question' => 'Apa saja jenis layanan yang tersedia di RSUD Pasar Minggu?',
                'answer' => 'RSUD Pasar Minggu menyediakan layanan rawat jalan, rawat inap, IGD 24 jam, rawat inap khusus, pelayanan penunjang medis (laboratorium, radiologi, farmasi), layanan MCU, serta berbagai poli spesialis dan subspesialis.',
                'category' => 'Layanan',
                'is_active' => true,
            ],
            [
                'question' => 'Bagaimana cara mendaftar untuk berobat di RSUD Pasar Minggu?',
                'answer' => 'Pendaftaran dapat dilakukan dengan beberapa cara: Online melalui aplikasi JAKI / JAKSEHAT / Mobile JKN (untuk pasien BPJS). Offline langsung di loket pendaftaran RSUD Pasar Minggu. Disarankan melakukan pendaftaran online untuk menghindari antrean panjang.',
                'category' => 'Pendaftaran',
                'is_active' => true,
            ],
            [
                'question' => 'Apakah RSUD Pasar Minggu menerima pasien BPJS Kesehatan?',
                'answer' => 'Ya, RSUD Pasar Minggu bekerja sama dengan BPJS Kesehatan untuk berbagai layanan. Pastikan rujukan faskes tingkat pertama serta kartu identitas.',
                'category' => 'BPJS',
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            \App\Models\Faq::create($faq);
        }
    }
}
