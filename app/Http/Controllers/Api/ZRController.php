<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ZRController extends Controller
{
    public function quote(
        Request $request,
        ZRQuoteService $service
    )
    {
        return response()->json(

            $service->quote(
                $request->all()
            )

        );
    }
}
