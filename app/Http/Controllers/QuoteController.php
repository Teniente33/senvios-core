<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Shipment;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('super_admin');
        $base = $isAdmin ? Quote::query() : Quote::where('user_id', $user->id);

        $quotes = (clone $base)->with('user')->latest()->paginate(20);

        $totalQuotes = (clone $base)->count();
        $shipmentBase = $isAdmin ? Shipment::query() : Shipment::where('user_id', $user->id);
        $shipmentsFromQuotes = (clone $shipmentBase)->whereNotNull('quote_id')->count();
        $convertedQuotes = (clone $shipmentBase)->whereNotNull('quote_id')->distinct('quote_id')->count('quote_id');
        $conversionRate = $totalQuotes > 0 ? round(($convertedQuotes / $totalQuotes) * 100, 1) : 0;

        $stats = [
            'quotes' => $totalQuotes,
            'shipments' => $shipmentsFromQuotes,
            'conversions' => $convertedQuotes,
            'rate' => $conversionRate,
        ];

        return view('quotes.index', compact('quotes', 'stats'));
    }

    public function create()
    {
        return view('quotes.create');
    }
}