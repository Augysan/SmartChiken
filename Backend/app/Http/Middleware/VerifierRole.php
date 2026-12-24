<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifierRole
{
    /**
     * Utilisation dans les routes :
     * ->middleware('role:ADMIN,GERANT')
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (! $user || ! $user->aUnRole(...$roles)) {
            return response()->json([
                'message' => 'Accès refusé : votre rôle ne permet pas cette action.',
            ], 403);
        }

        return $next($request);
    }
}
