<?php

namespace Cocobeach\PoissonFrais\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCocobeachCustomer
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->guard('customer')->check()) {
            return redirect()->route('cocobeach.login')
                ->withErrors(['auth' => 'Veuillez vous connecter ou créer un compte client pour accéder au panier et commander.']);
        }

        return $next($request);
    }
}
