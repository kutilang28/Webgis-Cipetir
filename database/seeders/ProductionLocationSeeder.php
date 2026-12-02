<?php

namespace Database\Seeders;

use App\Models\ProductionLocation;
use Illuminate\Database\Seeder;

class ProductionLocationSeeder extends Seeder
{
    /**
     * Run the database seeds (Prodeskel 2025 Desa Cipetir WebGIS Locations).
     */
    public function run(): void
    {
        $locations = [
            [
                'name'           => 'Kantor Pemerintah Desa Cipetir',
                'category'       => 'Pemerintahan',
                'address'        => 'Jl. Cagak Renged Padangenyang Rt. 13/04, Desa Cipetir, Kec. Kadudampit, Kab. Sukabumi',
                'latitude'       => -6.845833,
                'longitude'      => 106.912500,
                'phone'          => '(0266) 123-456',
                'main_products'  => 'Pelayanan Administrasi Kependudukan, Layanan Surat Pengantar, dan Pusat Koordinasi Lembaga Desa',
                'visit_capacity' => '60 Orang',
                'edu_activities' => 'Pusat layanan publik terpadu, informasi kependudukan Prodeskel 2025, dan konsultasi transparansi anggaran APBDes.',
                'is_open_visit'  => true,
                'photo_url'      => null,
            ],
            [
                'name'           => 'Kawasan Agrowisata Kaki Gunung Gede Pangrango (10,00 Ha)',
                'category'       => 'Agrowisata & SDA',
                'address'        => 'Kawasan Lereng Utara Kaki Gunung Gede Pangrango, Desa Cipetir, Kec. Kadudampit',
                'latitude'       => -6.838500,
                'longitude'      => 106.915000,
                'phone'          => '(0266) 123-456',
                'main_products'  => 'Agrowisata Hortikultura, Perkebunan Kopi & Sayuran Segar Dataran Tinggi (757 mdpl)',
                'visit_capacity' => '150 Orang',
                'edu_activities' => 'Wisata edukasi petik hasil tani, jelajah bentang alam pegunungan, dan pelatihan budidaya ramah lingkungan.',
                'is_open_visit'  => true,
                'photo_url'      => null,
            ],
            [
                'name'           => 'Kawasan 30 Sumber Mata Air Alami Cipetir',
                'category'       => 'Agrowisata & SDA',
                'address'        => 'Kawasan Konservasi Sumber Daya Air Alami, Kp. Cijatrian & Lereng Utara, Desa Cipetir',
                'latitude'       => -6.841000,
                'longitude'      => 106.918000,
                'phone'          => '(0266) 123-456',
                'main_products'  => 'Konservasi 30 Titik Mata Air Alami & Sumber Air Bersih Swadaya Masyarakat',
                'visit_capacity' => '80 Orang',
                'edu_activities' => 'Edukasi pelestarian mata air alami, mitigasi daerah tangkapan air hulu, serta peninjauan sistem gravitasi pipa air bersih desa.',
                'is_open_visit'  => true,
                'photo_url'      => null,
            ],
            [
                'name'           => 'Puskesmas Pembantu (Pustu) Desa Cipetir',
                'category'       => 'Kesehatan',
                'address'        => 'Jl. Raya Desa Cipetir, Rt. 11/04, Kec. Kadudampit, Kab. Sukabumi',
                'latitude'       => -6.846500,
                'longitude'      => 106.911000,
                'phone'          => '(0266) 123-456',
                'main_products'  => 'Pelayanan Kesehatan Dasar, Posyandu Terintegrasi, Imunisasi & Kesehatan Ibu-Anak',
                'visit_capacity' => '40 Pasien / Hari',
                'edu_activities' => 'Penyuluhan kesehatan masyarakat, penimbangan balita dan lansia, serta layanan tanggap darurat medis tingkat desa.',
                'is_open_visit'  => true,
                'photo_url'      => null,
            ],
            [
                'name'           => 'Sentra Pendidikan & Kampus PTS Desa Cipetir',
                'category'       => 'Pendidikan',
                'address'        => 'Jl. Pendidikan Lingkar Cipetir, Rt. 08/03, Kec. Kadudampit, Kab. Sukabumi',
                'latitude'       => -6.844000,
                'longitude'      => 106.909000,
                'phone'          => '(0266) 123-456',
                'main_products'  => 'Fasilitas Pendidikan Formal & Perguruan Tinggi Swasta (PTS) Desa Cipetir',
                'visit_capacity' => '300 Siswa/Mahasiswa',
                'edu_activities' => 'Pusat pembelajaran vokasi desa, kemitraan riset pengabdian masyarakat, dan bimbingan kepemudaan.',
                'is_open_visit'  => true,
                'photo_url'      => null,
            ],
            [
                'name'           => 'Sentra UMKM & BUMDes Desa Cipetir',
                'category'       => 'UMKM & Ekonomi',
                'address'        => 'Kompleks Niaga Warga Desa Cipetir Rt. 14/05, Kec. Kadudampit, Kab. Sukabumi',
                'latitude'       => -6.847000,
                'longitude'      => 106.913500,
                'phone'          => '(0266) 123-456',
                'main_products'  => 'Pusat Distribusi Hasil Bumi, Olahan Pangan Lokal, Gerai PPOB & Usaha Bersama BUMDes',
                'visit_capacity' => '50 Pengunjung',
                'edu_activities' => 'Pendampingan legalitas NIB UMKM warga, display produk lokal unggulan desa, dan pusat transaksi komoditas pertanian.',
                'is_open_visit'  => true,
                'photo_url'      => null,
            ],
        ];

        foreach ($locations as $loc) {
            ProductionLocation::firstOrCreate(
                ['name' => $loc['name']],
                $loc
            );
        }
    }
}
