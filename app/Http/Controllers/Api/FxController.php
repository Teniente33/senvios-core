<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Fx\BanxicoService;
use Illuminate\Http\JsonResponse;

class FxController extends Controller
{
    public function usdMxn(BanxicoService $banxico): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $banxico->getUsdMxn(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }
}
