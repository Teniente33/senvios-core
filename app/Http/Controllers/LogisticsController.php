<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Logistics\LogisticsAccess;

class LogisticsController extends Controller
{
    public function index(Request $request, LogisticsAccess $access)
    {
        abort_unless($access->canAccess($request->user()), 404);

        return view('logistics.index', [
            'user' => $request->user(),
        ]);
    }
}