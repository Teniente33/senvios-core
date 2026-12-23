<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\Logistics\LogisticsAccess;
use Symfony\Component\HttpFoundation\Response;

class EnsureLogisticsEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        $access = app(LogisticsAccess::class);
        $user = $request->user();

        if (! $access->enabled() || ! $access->canAccess($user)) {
            abort(404);
        }

        return $next($request);
    }
}