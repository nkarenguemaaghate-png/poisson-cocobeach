<?php

namespace Cocobeach\PoissonFrais\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCocobeachAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->guard('admin')->check()) {
            return redirect()->route('cocobeach.login')
                ->withErrors(['auth' => 'Accès réservé à la gérance. Connectez-vous avec vos identifiants administrateur.']);
        }

        return $next($request);
    }
}
