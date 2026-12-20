<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $quotes = Quote::where('user_id', $request->user()?->id)
            ->latest()
            ->paginate(20);

        return view('quotes.index', compact('quotes'));
    }

    public function create()
    {
        return view('quotes.create');
    }
}