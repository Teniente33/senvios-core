<?php

namespace App\Http\Controllers;

use App\Services\Customs\HsCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HsCodeController extends Controller
{
    public function search(Request $request, HsCodeService $service): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        return response()->json([
            'success' => true,
            'results' => $service->search($data['q']),
        ]);
    }
}
