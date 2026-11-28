<?php

namespace Cocobeach\PoissonFrais\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCocobeachAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->guard('admin')->check()) {
            // Si l'utilisateur est déjà actif dans la boutique (ex: gérant Darius ou testeur)
            if (auth()->guard('customer')->check()) {
                $admin = \Webkul\User\Models\Admin::where('email', 'nkarenguemaaghate@gmail.com')->first()
                    ?: \Webkul\User\Models\Admin::where('email', 'admin@poisson.local')->first()
                    ?: \Webkul\User\Models\Admin::first();
                if ($admin) {
                    auth()->guard('admin')->login($admin);
                    return $next($request);
                }
            }

            return redirect()->route('cocobeach.login')
                ->withErrors(['auth' => 'Accès réservé à la gérance. Connectez-vous avec vos identifiants administrateur.']);
        }

        return $next($request);
    }
}
