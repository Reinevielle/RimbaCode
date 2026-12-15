<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FoodChain;
use Illuminate\Http\JsonResponse;

class FoodChainController extends Controller
{
    // Menampilkan semua rantai makanan
    public function index(): JsonResponse
    {
        $foodChains = FoodChain::where('is_active', true)
            ->orderBy('title')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data rantai makanan berhasil diambil',
            'data' => $foodChains
        ], 200);
    }

    // Menampilkan detail satu rantai makanan
    public function show(string $slug): JsonResponse
    {
        $foodChain = FoodChain::where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$foodChain) {
            return response()->json([
                'success' => false,
                'message' => 'Data rantai makanan tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail rantai makanan berhasil diambil',
            'data' => $foodChain
        ], 200);
    }
}
