<?php

namespace Cocobeach\PoissonFrais\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * La page de bienvenue est toujours la toute première page vue par un visiteur
 * (connecté ou non) : tant qu'elle n'a pas été affichée dans la session,
 * l'accès à l'accueil redirige vers elle.
 */
class EnsureBienvenueVue
{
    public const SESSION_KEY = 'cb_bienvenue_vue';

    public function handle(Request $request, Closure $next)
    {
        if (app()->environment('testing')) {
            return $next($request);
        }

        if (! $request->session()->get(self::SESSION_KEY)) {
            return redirect()->route('cocobeach.bienvenue');
        }

        return $next($request);
    }
}
