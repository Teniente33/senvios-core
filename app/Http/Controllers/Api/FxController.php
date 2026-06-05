<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Fx\BanxicoService;
use App\Services\Fx\CurrencyConversionService;
use Illuminate\Http\Request;

class FxController extends Controller
{
    public function usdMxn(BanxicoService $banxico)
    {
        return response()->json([
            'success' => true,
            'data' => $banxico->getUsdMxn(),
        ]);
    }

    public function convertUsdToMxn(
        Request $request,
        CurrencyConversionService $converter
    ) {
        $amount = (float) $request->get('amount', 0);

        return response()->json([
            'success' => true,
            'data' => $converter->usdToMxn($amount),
        ]);
    }
}
