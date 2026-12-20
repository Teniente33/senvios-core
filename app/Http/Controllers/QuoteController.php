<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()?->id;
        $base = Quote::where('user_id', $userId);

        $quotes = (clone $base)->latest()->paginate(20);

        $totals = (clone $base)->pluck('total');
        $stats = [
            'count' => $totals->count(),
            'best' => $totals->min() ?? 0,
            'avg' => $totals->avg() ?? 0,
            'diff' => ($totals->max() ?? 0) - ($totals->min() ?? 0),
        ];

        return view('quotes.index', compact('quotes', 'stats'));
    }

    public function create()
    {
        return view('quotes.create');
    }
}