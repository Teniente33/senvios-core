<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        return view('shipments.tracking');
    }

    public function search(Request $request)
    {
        dd($request->all());
    }
}
