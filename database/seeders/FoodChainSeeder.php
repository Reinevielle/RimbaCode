<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FoodChain;

class FoodChainSeeder extends Seeder
{
    public function run(): void
    {
        // Menghapus satu data contoh lama agar tidak menjadi data jalur keenam.
        FoodChain::where(
            'slug',
            'rantai-makanan-ekosistem-pohon'
        )->delete();

        $chains = [
            [
                'title' => 'Jalur 1 - Lantai Hutan',
                'slug' => 'lantai-hutan',
                'habitat' => 'Lantai Hutan',
                'description' => 'Rantai makanan yang menggambarkan hubungan makan dan dimakan di lantai hutan.',
                'steps' => [
                    [
                        'order' => 1,
                        'role' => 'Produsen',
                        'name' => 'Pohon Beringin',
                        'description' => 'Menghasilkan makanan sendiri melalui fotosintesis.',
                        'eats' => 'Cahaya matahari',
                        'image_url' => null,
                    ],
                    [
                        'order' => 2,
                        'role' => 'Konsumen Tingkat I',
                        'name' => 'Ulat Daun',
                        'description' => 'Memakan daun tumbuhan.',
                        'eats' => 'Pohon Beringin',
                        'image_url' => null,
                    ],
                    [
                        'order' => 3,
                        'role' => 'Konsumen Tingkat II',
                        'name' => 'Katak Pohon',
                        'description' => 'Memakan serangga seperti ulat.',
                        'eats' => 'Ulat Daun',
                        'image_url' => null,
                    ],
                    [
                        'order' => 4,
                        'role' => 'Konsumen Tingkat III',
                        'name' => 'Ular Hijau',
                        'description' => 'Memangsa hewan kecil seperti katak.',
                        'eats' => 'Katak Pohon',
                        'image_url' => null,
                    ],
                ],
                'decomposers' => [
                    [
                        'name' => 'Jamur',
                        'description' => 'Membantu menguraikan sisa makhluk hidup.',
                    ],
                ],
            ],

            [
                'title' => 'Jalur 2 - Tajuk Pohon',
                'slug' => 'tajuk-pohon',
                'habitat' => 'Tajuk Pohon',
                'description' => 'Rantai makanan yang menggambarkan hubungan makan dan dimakan di bagian tajuk pohon.',
                'steps' => [
                    [
                        'order' => 1,
                        'role' => 'Produsen',
                        'name' => 'Pohon Beringin',
                        'description' => 'Tumbuhan yang menghasilkan makanan melalui fotosintesis.',
                        'eats' => 'Cahaya matahari',
                        'image_url' => null,
                    ],
                    [
                        'order' => 2,
                        'role' => 'Konsumen Tingkat I',
                        'name' => 'Ulat Daun',
                        'description' => 'Memakan daun tumbuhan.',
                        'eats' => 'Pohon Beringin',
                        'image_url' => null,
                    ],
                    [
                        'order' => 3,
                        'role' => 'Produsen',
                        'name' => 'Pohon Cabai',
                        'description' => 'Tumbuhan yang menghasilkan makanan melalui fotosintesis.',
                        'eats' => 'Cahaya matahari',
                        'image_url' => null,
                    ],
                    [
                        'order' => 4,
                        'role' => 'Konsumen',
                        'name' => 'Elang Jawa',
                        'description' => 'Burung pemangsa dalam ekosistem hutan.',
                        'eats' => 'Sesuai materi jalur makanan',
                        'image_url' => null,
                    ],
                ],
                'decomposers' => [
                    [
                        'name' => 'Bakteri',
                        'description' => 'Menguraikan sisa makhluk hidup dan bahan organik.',
                    ],
                ],
            ],

            [
                'title' => 'Jalur 3 - Sungai Hutan',
                'slug' => 'sungai-hutan',
                'habitat' => 'Sungai Hutan',
                'description' => 'Rantai makanan yang menggambarkan hubungan makan dan dimakan di ekosistem sungai hutan.',
                'steps' => [
                    [
                        'order' => 1,
                        'role' => 'Produsen',
                        'name' => 'Alga Hijau',
                        'description' => 'Organisme yang menghasilkan makanan melalui fotosintesis.',
                        'eats' => 'Cahaya matahari',
                        'image_url' => null,
                    ],
                    [
                        'order' => 2,
                        'role' => 'Konsumen Tingkat I',
                        'name' => 'Siput Air',
                        'description' => 'Memakan alga dan bahan organik di perairan.',
                        'eats' => 'Alga Hijau',
                        'image_url' => null,
                    ],
                    [
                        'order' => 3,
                        'role' => 'Konsumen Tingkat II',
                        'name' => 'Ikan Wader',
                        'description' => 'Ikan kecil yang hidup di perairan tawar.',
                        'eats' => 'Siput Air',
                        'image_url' => null,
                    ],
                    [
                        'order' => 4,
                        'role' => 'Konsumen Tingkat III',
                        'name' => 'Bangau Putih',
                        'description' => 'Burung yang mencari makan di perairan dangkal.',
                        'eats' => 'Ikan Wader',
                        'image_url' => null,
                    ],
                ],
                'decomposers' => [
                    [
                        'name' => 'Bakteri',
                        'description' => 'Menguraikan sisa makhluk hidup dan bahan organik.',
                    ],
                ],
            ],

            [
                'title' => 'Jalur 4 - Hutan Malam',
                'slug' => 'hutan-malam',
                'habitat' => 'Hutan Malam',
                'description' => 'Rantai makanan yang menggambarkan hubungan makan dan dimakan pada ekosistem hutan malam.',
                'steps' => [
                    [
                        'order' => 1,
                        'role' => 'Produsen',
                        'name' => 'Pohon Beringin',
                        'description' => 'Tumbuhan yang menghasilkan makanan melalui fotosintesis.',
                        'eats' => 'Cahaya matahari',
                        'image_url' => null,
                    ],
                    [
                        'order' => 2,
                        'role' => 'Konsumen Tingkat I',
                        'name' => 'Kalelawar Buah',
                        'description' => 'Hewan pemakan buah.',
                        'eats' => 'Buah Pohon Beringin',
                        'image_url' => null,
                    ],
                    [
                        'order' => 3,
                        'role' => 'Konsumen',
                        'name' => 'Tikus Hutan',
                        'description' => 'Hewan pengerat yang hidup di lingkungan hutan.',
                        'eats' => 'Sesuai materi jalur makanan',
                        'image_url' => null,
                    ],
                    [
                        'order' => 4,
                        'role' => 'Konsumen',
                        'name' => 'Burung Hantu',
                        'description' => 'Burung pemangsa yang aktif pada malam hari.',
                        'eats' => 'Tikus Hutan',
                        'image_url' => null,
                    ],
                ],
                'decomposers' => [
                    [
                        'name' => 'Jamur',
                        'description' => 'Membantu menguraikan sisa makhluk hidup.',
                    ],
                ],
            ],

            [
                'title' => 'Jalur 5 - Tanah dan Serasah',
                'slug' => 'tanah-serasah',
                'habitat' => 'Tanah dan Serasah',
                'description' => 'Rantai makanan yang menggambarkan hubungan makan dan dimakan di tanah dan lapisan serasah hutan.',
                'steps' => [
                    [
                        'order' => 1,
                        'role' => 'Sumber Bahan Organik',
                        'name' => 'Serasah Daun',
                        'description' => 'Daun-daun yang gugur dan menjadi bahan organik di permukaan tanah.',
                        'eats' => 'Daun yang gugur',
                        'image_url' => null,
                    ],
                    [
                        'order' => 2,
                        'role' => 'Konsumen Tingkat I',
                        'name' => 'Cacing Tanah',
                        'description' => 'Membantu menguraikan bahan organik di dalam tanah.',
                        'eats' => 'Serasah Daun',
                        'image_url' => null,
                    ],
                    [
                        'order' => 3,
                        'role' => 'Konsumen Tingkat II',
                        'name' => 'Tikus Hutan',
                        'description' => 'Hewan pengerat yang hidup di lingkungan hutan.',
                        'eats' => 'Cacing Tanah',
                        'image_url' => null,
                    ],
                    [
                        'order' => 4,
                        'role' => 'Konsumen Tingkat III',
                        'name' => 'Ular Sanca',
                        'description' => 'Reptil yang memangsa hewan lain.',
                        'eats' => 'Tikus Hutan',
                        'image_url' => null,
                    ],
                ],
                'decomposers' => [
                    [
                        'name' => 'Jamur',
                        'description' => 'Membantu menguraikan sisa makhluk hidup.',
                    ],
                ],
            ],
        ];

        foreach ($chains as $chain) {
            FoodChain::updateOrCreate(
                ['slug' => $chain['slug']],
                [
                    'title' => $chain['title'],
                    'habitat' => $chain['habitat'],
                    'description' => $chain['description'],
                    'steps' => $chain['steps'],
                    'decomposers' => $chain['decomposers'],
                    'image_url' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
