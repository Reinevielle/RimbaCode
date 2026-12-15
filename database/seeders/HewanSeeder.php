<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hewan;

class HewanSeeder extends Seeder
{
    public function run(): void
    {
        $hewans = [
            [
                'nama' => 'Ulat Daun',
                'jenis' => 'Konsumen Tingkat I',
                'makanan' => 'Daun tumbuhan',
                'habitat' => 'Pepohonan dan hutan',
                'deskripsi' => 'Ulat daun memakan daun tumbuhan dan menjadi makanan bagi hewan pemakan serangga.',
            ],
            [
                'nama' => 'Katak Pohon',
                'jenis' => 'Konsumen Tingkat II',
                'makanan' => 'Ulat dan serangga kecil',
                'habitat' => 'Pepohonan dan hutan lembap',
                'deskripsi' => 'Katak pohon merupakan amfibi yang dapat hidup dan beraktivitas di pepohonan.',
            ],
            [
                'nama' => 'Ular Hijau',
                'jenis' => 'Konsumen Tingkat III',
                'makanan' => 'Katak dan hewan kecil',
                'habitat' => 'Hutan dan pepohonan',
                'deskripsi' => 'Ular hijau merupakan reptil yang memangsa hewan kecil.',
            ],
            [
                'nama' => 'Elang Jawa',
                'jenis' => 'Konsumen',
                'makanan' => null,
                'habitat' => 'Hutan dan pegunungan',
                'deskripsi' => 'Elang Jawa merupakan burung pemangsa yang hidup di kawasan hutan.',
            ],
            [
                'nama' => 'Siput Air',
                'jenis' => 'Konsumen Tingkat I',
                'makanan' => 'Alga dan bahan organik',
                'habitat' => 'Perairan tawar',
                'deskripsi' => 'Siput air merupakan hewan yang hidup di lingkungan perairan.',
            ],
            [
                'nama' => 'Ikan Wader',
                'jenis' => 'Konsumen Tingkat II',
                'makanan' => 'Sesuai materi jalur makanan',
                'habitat' => 'Sungai dan perairan tawar',
                'deskripsi' => 'Ikan wader merupakan ikan kecil yang hidup di perairan tawar.',
            ],
            [
                'nama' => 'Bangau Putih',
                'jenis' => 'Konsumen Tingkat III',
                'makanan' => 'Ikan kecil',
                'habitat' => 'Sungai dan lahan basah',
                'deskripsi' => 'Bangau putih merupakan burung yang sering mencari makan di perairan dangkal.',
            ],
            [
                'nama' => 'Kelelawar Buah',
                'jenis' => 'Konsumen Tingkat I',
                'makanan' => 'Buah-buahan',
                'habitat' => 'Hutan dan pepohonan',
                'deskripsi' => 'Kelelawar buah merupakan mamalia yang memakan buah-buahan.',
            ],
            [
                'nama' => 'Tikus Hutan',
                'jenis' => 'Konsumen',
                'makanan' => null,
                'habitat' => 'Hutan',
                'deskripsi' => 'Tikus hutan merupakan hewan pengerat yang hidup di lingkungan hutan.',
            ],
            [
                'nama' => 'Burung Hantu',
                'jenis' => 'Konsumen',
                'makanan' => 'Tikus dan hewan kecil',
                'habitat' => 'Hutan',
                'deskripsi' => 'Burung hantu merupakan burung pemangsa yang umumnya aktif pada malam hari.',
            ],
            [
                'nama' => 'Cacing Tanah',
                'jenis' => 'Detritivor',
                'makanan' => 'Serasah dan bahan organik',
                'habitat' => 'Tanah lembap',
                'deskripsi' => 'Cacing tanah membantu menguraikan bahan organik dan memperbaiki kondisi tanah.',
            ],
            [
                'nama' => 'Ular Sanca',
                'jenis' => 'Konsumen Tingkat III',
                'makanan' => 'Tikus dan hewan kecil',
                'habitat' => 'Hutan',
                'deskripsi' => 'Ular sanca merupakan reptil yang memangsa berbagai hewan.',
            ],
        ];

        foreach ($hewans as $hewan) {
            Hewan::updateOrCreate(
                ['nama' => $hewan['nama']],
                [
                    'jenis' => $hewan['jenis'],
                    'makanan' => $hewan['makanan'],
                    'habitat' => $hewan['habitat'],
                    'deskripsi' => $hewan['deskripsi'],
                    'image_url' => null,
                ]
            );
        }
    }
}
