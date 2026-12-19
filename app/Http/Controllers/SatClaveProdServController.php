<?php

namespace App\Http\Controllers;

use App\Services\Customs\SatClaveProdServService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SatClaveProdServController extends Controller
{
    public function search(Request $request, SatClaveProdServService $service): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        return response()->json([
            'success' => true,
            'catalog' => $service->meta(),
            'results' => $service->search($data['q']),
        ]);
    }
}
