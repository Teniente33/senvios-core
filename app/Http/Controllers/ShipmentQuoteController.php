<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Carriers\CarrierManager;

class ShipmentQuoteController extends Controller
{
    public function calculate(Request $request)
    {
        $manager = new CarrierManager();

        $results = $manager->quote(
            $request->all()
        );

        return response()->json([
            'success' => true,
            'results' => $results
        ]);
    }
}
