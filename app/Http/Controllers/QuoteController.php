<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $base = $user->hasRole('super_admin')
            ? Quote::query()
            : Quote::where('user_id', $user->id);

        $quotes = (clone $base)->with('user')->latest()->paginate(20);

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