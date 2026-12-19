<?php

namespace App\Http\Controllers;

use App\Services\Postal\PostalCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostalCodeController extends Controller
{
    public function lookup(Request $request, PostalCodeService $service): JsonResponse
    {
        $data = $request->validate([
            'cp' => ['required', 'string', 'max:10'],
            'country' => ['nullable', 'string', 'max:2'],
        ]);

        $result = $service->lookup($data['cp'], $data['country'] ?? 'MX');

        if (! $result) {
            return response()->json([
                'success' => false,
                'message' => 'Código postal no encontrado.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }
}
