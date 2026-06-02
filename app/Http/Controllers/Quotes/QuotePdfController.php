<?php

namespace App\Http\Controllers\Quotes;

use App\Http\Controllers\Controller;

class QuotePdfController extends Controller
{
    public function show($quote)
    {
        return view('quotes.pdf', compact('quote'));
    }
}
