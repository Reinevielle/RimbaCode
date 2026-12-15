<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class JalurController extends Controller
{
    private array $jalur = [
        [
            'id' => 1,
            'nama_jalur' => 'Lantai Hutan',
            'organisme' => [
                'Pohon beringin',
                'Ulat daun',
                'Katak pohon',
                'Ular hijau',
                'Jamur'
            ]
        ],
        [
            'id' => 2,
            'nama_jalur' => 'Tajuk Pohon',
            'organisme' => [
                'Pohon beringin',
                'Ulat daun',
                'Pohon cabai',
                'Elang Jawa',
                'Bakteri'
            ]
        ],
        [
            'id' => 3,
            'nama_jalur' => 'Sungai Hutan',
            'organisme' => [
                'Alga hijau',
                'Siput air',
                'Ikan wader',
                'Bangau putih',
                'Bakteri'
            ]
        ],
        [
            'id' => 4,
            'nama_jalur' => 'Hutan Malam',
            'organisme' => [
                'Pohon beringin',
                'Kelelawar buah',
                'Tikus hutan',
                'Burung hantu',
                'Jamur'
            ]
        ],
        [
            'id' => 5,
            'nama_jalur' => 'Tanah dan Serasah',
            'organisme' => [
                'Serasah daun',
                'Cacing tanah',
                'Tikus hutan',
                'Ular sanca',
                'Jamur'
            ]
        ]
    ];

    // Menampilkan semua jalur
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Data jalur Rimba Code berhasil diambil.',
            'data' => $this->jalur
        ]);
    }

    // Menampilkan detail jalur berdasarkan ID
    public function show(int $id): JsonResponse
    {
        $data = collect($this->jalur)->firstWhere('id', $id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Jalur tidak ditemukan.'
            ], 404);
        }

        // Tambahkan nomor urutan pada setiap organisme
        $data['organisme'] = collect($data['organisme'])
            ->map(function ($nama, $index) {
                return [
                    'urutan' => $index + 1,
                    'nama' => $nama
                ];
            })->values();

        return response()->json([
            'success' => true,
            'message' => 'Detail jalur berhasil diambil.',
            'data' => $data
        ]);
    }
}
