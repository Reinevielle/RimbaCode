<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use Illuminate\Http\JsonResponse;

class HewanController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Daftar hewan Rimba Code berhasil diambil.',
            'data' => Hewan::orderBy('id')->get()
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $hewan = Hewan::find($id);

        if (!$hewan) {
            return response()->json([
                'success' => false,
                'message' => 'Data hewan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail hewan berhasil diambil.',
            'data' => $hewan
        ]);
    }
}
