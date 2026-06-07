<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Fx\BanxicoService;

class FxController extends Controller
{
    public function usdMxn(BanxicoService $banxico)
    {
        try {

            $fx = $banxico->getUsdMxn();

            return response()->json([
                'success' => true,
                'data' => $fx,
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ],500);

        }
    }
}


