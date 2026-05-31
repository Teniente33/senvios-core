<?php

namespace App\Http\Controllers\Quotes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Carriers\CarrierManager;

class QuoteController extends Controller
{
    public function create()
    {
        return view('quotes.create');
    }

    public function calculate(Request $request)
    {
        $manager = new CarrierManager();

        $results = $manager->quote($request->all());

        return response()->json([
            'success' => true,
            'results' => $results
        ]);
    }
}
