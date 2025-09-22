<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Tentang PPKP DKI Jakarta',
                'content' => 'PPKP (Pusat Pelayanan Kesehatan Primer) DKI Jakarta adalah lembaga yang berdedikasi untuk memberikan pelayanan kesehatan primer yang berkualitas kepada masyarakat Jakarta. Kami berkomitmen untuk menyediakan akses kesehatan yang mudah, terjangkau, dan berkualitas tinggi.

Visi kami adalah menjadi pusat pelayanan kesehatan primer terdepan di Jakarta yang memberikan pelayanan kesehatan holistik dan terintegrasi. Misi kami meliputi:

1. Menyediakan pelayanan kesehatan primer yang berkualitas
2. Meningkatkan aksesibilitas pelayanan kesehatan bagi seluruh masyarakat
3. Mengembangkan program kesehatan preventif dan promotif
4. Berkolaborasi dengan berbagai pihak untuk meningkatkan kualitas pelayanan

Dengan tim dokter dan tenaga kesehatan yang berpengalaman, serta fasilitas yang modern, kami siap melayani kebutuhan kesehatan Anda.',
                'excerpt' => 'PPKP DKI Jakarta berdedikasi memberikan pelayanan kesehatan primer berkualitas untuk masyarakat Jakarta.',
                'meta_title' => 'Tentang PPKP DKI Jakarta - Pusat Pelayanan Kesehatan Primer',
                'meta_description' => 'Pelajari lebih lanjut tentang PPKP DKI Jakarta, visi, misi, dan komitmen kami dalam memberikan pelayanan kesehatan primer berkualitas.',
                'page_type' => 'Tentang',
                'is_published' => true,
                'sort_order' => 1
            ],
            [
                'title' => 'Layanan Kesehatan Kami',
                'content' => 'PPKP DKI Jakarta menyediakan berbagai layanan kesehatan komprehensif untuk memenuhi kebutuhan kesehatan masyarakat Jakarta:

## Layanan Medis
- Konsultasi dokter umum dan spesialis
- Pemeriksaan kesehatan rutin
- Pemeriksaan laboratorium
- Pemeriksaan radiologi
- Tindakan medis minor

## Layanan Gawat Darurat
- Unit Gawat Darurat 24 jam
- Ambulans siaga
- Tim medis berpengalaman
- Peralatan medis lengkap

## Layanan Khusus
- Klinik ibu dan anak
- Klinik lansia
- Klinik kesehatan mental
- Program vaksinasi
- Program kesehatan masyarakat

## Layanan Pendukung
- Apotek
- Laboratorium
- Radiologi
- Fisioterapi
- Konseling gizi

Semua layanan kami didukung oleh tenaga medis profesional dan peralatan medis modern untuk memastikan kualitas pelayanan terbaik.',
                'excerpt' => 'Temukan berbagai layanan kesehatan komprehensif yang kami sediakan untuk masyarakat Jakarta.',
                'meta_title' => 'Layanan Kesehatan PPKP DKI Jakarta',
                'meta_description' => 'Jelajahi layanan kesehatan lengkap PPKP DKI Jakarta termasuk layanan medis, gawat darurat, dan layanan khusus.',
                'page_type' => 'Layanan',
                'is_published' => true,
                'sort_order' => 2
            ],
            [
                'title' => 'Kebijakan Privasi',
                'content' => 'PPKP DKI Jakarta berkomitmen untuk melindungi privasi dan keamanan informasi pribadi pasien. Kebijakan privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi Anda.

## Informasi yang Kami Kumpulkan
- Data identitas pribadi (nama, alamat, nomor telepon)
- Informasi medis dan riwayat kesehatan
- Data kontak darurat
- Informasi pembayaran

## Penggunaan Informasi
Informasi yang kami kumpulkan digunakan untuk:
- Memberikan pelayanan kesehatan yang optimal
- Komunikasi terkait perawatan medis
- Administrasi dan manajemen pasien
- Peningkatan kualitas pelayanan

## Perlindungan Data
Kami menerapkan langkah-langkah keamanan yang ketat untuk melindungi informasi pribadi Anda, termasuk:
- Enkripsi data sensitif
- Akses terbatas hanya untuk tenaga medis yang berwenang
- Sistem keamanan siber yang canggih
- Pelatihan reguler untuk staf tentang privasi data

## Hak Pasien
Sebagai pasien, Anda memiliki hak untuk:
- Mengakses informasi medis Anda
- Meminta koreksi data yang tidak akurat
- Meminta pembatasan penggunaan data
- Menarik persetujuan kapan saja

Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, silakan hubungi kami.',
                'excerpt' => 'Kebijakan privasi PPKP DKI Jakarta dalam melindungi informasi pribadi dan medis pasien.',
                'meta_title' => 'Kebijakan Privasi PPKP DKI Jakarta',
                'meta_description' => 'Pelajari bagaimana PPKP DKI Jakarta melindungi privasi dan keamanan informasi pribadi pasien.',
                'page_type' => 'Kebijakan',
                'is_published' => true,
                'sort_order' => 3
            ],
            [
                'title' => 'Kontak dan Lokasi',
                'content' => 'PPKP DKI Jakarta memiliki beberapa lokasi strategis di seluruh Jakarta untuk memudahkan akses masyarakat:

## Kantor Pusat
**Alamat:** Jl. Sudirman No. 123, Jakarta Pusat 10110
**Telepon:** (021) 1234-5678
**Email:** info@ppkp-dki.go.id
**Jam Operasional:** Senin - Jumat: 08:00 - 17:00

## Cabang Utara
**Alamat:** Jl. Kelapa Gading Boulevard No. 45, Jakarta Utara 14240
**Telepon:** (021) 2345-6789
**Jam Operasional:** Senin - Minggu: 24 Jam

## Cabang Selatan
**Alamat:** Jl. Pondok Indah Raya No. 67, Jakarta Selatan 12310
**Telepon:** (021) 3456-7890
**Jam Operasional:** Senin - Sabtu: 08:00 - 20:00

## Cabang Timur
**Alamat:** Jl. Cakung Cilincing No. 89, Jakarta Timur 13910
**Telepon:** (021) 4567-8901
**Jam Operasional:** Senin - Jumat: 08:00 - 16:00

## Cabang Barat
**Alamat:** Jl. Meruya Selatan No. 12, Jakarta Barat 11650
**Telepon:** (021) 5678-9012
**Jam Operasional:** Senin - Minggu: 08:00 - 22:00

## Layanan Darurat
Untuk layanan gawat darurat, silakan hubungi:
**Hotline Darurat:** (021) 911-911
**WhatsApp:** +62 812-3456-7890

## Transportasi
Semua lokasi kami dapat diakses dengan mudah menggunakan:
- TransJakarta (Bus Rapid Transit)
- KRL Commuter Line
- MRT Jakarta
- Ojek Online
- Taksi

## Parkir
Setiap lokasi menyediakan area parkir yang luas dan aman untuk kendaraan pribadi.',
                'excerpt' => 'Informasi kontak dan lokasi PPKP DKI Jakarta di seluruh wilayah Jakarta.',
                'meta_title' => 'Kontak dan Lokasi PPKP DKI Jakarta',
                'meta_description' => 'Temukan alamat, nomor telepon, dan jam operasional PPKP DKI Jakarta di berbagai lokasi strategis.',
                'page_type' => 'Kontak',
                'is_published' => true,
                'sort_order' => 4
            ]
        ];

        foreach ($pages as $pageData) {
            $pageData['slug'] = \Illuminate\Support\Str::slug($pageData['title']);
            Page::create($pageData);
        }
    }
}
