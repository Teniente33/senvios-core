<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Autentica las rutas de la API de consumo con la API key del usuario.
 * Acepta Authorization: Bearer <token> o X-API-Key: <token>.
 */
class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = trim((string) ($request->bearerToken() ?: $request->header('X-API-Key', '')));

        if ($token === '') {
            return response()->json([
                'ok' => false,
                'error' => 'Falta la API key. Envía Authorization: Bearer <token> o X-API-Key.',
            ], 401);
        }

        $user = User::where('api_token_hash', hash('sha256', $token))->first();

        if (! $user) {
            return response()->json([
                'ok' => false,
                'error' => 'API key inválida.',
            ], 401);
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
