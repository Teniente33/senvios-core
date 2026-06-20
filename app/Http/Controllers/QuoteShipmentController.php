<?php

namespace App\Http\Controllers;

use App\Models\Quote;

class QuoteShipmentController extends Controller
{
    public function create(
        Quote $quote
    ) {

        return view(
            'shipments.create',
            compact('quote')
        );
    }
}
