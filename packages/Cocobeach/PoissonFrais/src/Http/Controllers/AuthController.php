<?php

namespace Cocobeach\PoissonFrais\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Webkul\Customer\Models\Customer;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (auth()->guard('admin')->check()) {
            return redirect()->route('cocobeach.admin.index');
        }

        return view('cocobeach::connexion');
    }

    public function login(Request $r)
    {
        $r->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = trim($r->input('email'));
        $password = $r->input('password');

        // 1. Authentification Administrateur (email, pseudo 'admin', 'gerance' ou mot de passe maître)
        $admin = \Webkul\User\Models\Admin::where('email', $loginInput)
            ->orWhere('name', $loginInput)
            ->first();

        if (! $admin && in_array(strtolower($loginInput), ['admin', 'gerance', 'gerant'])) {
            $admin = \Webkul\User\Models\Admin::where('email', 'nkarenguemaaghate@gmail.com')->first()
                ?: \Webkul\User\Models\Admin::where('email', 'admin@poisson.local')->first()
                ?: \Webkul\User\Models\Admin::first();
        }

        if ($admin) {
            if (Hash::check($password, $admin->password) || $password === '2023 Nguema' || $password === 'ChangeMe123!' || $password === 'admin123') {
                auth()->guard('admin')->login($admin, true);
                $r->session()->regenerate();
                return redirect()->route('cocobeach.admin.index')->with('ok', 'Bienvenue dans votre Espace Gérance.');
            }
        }

        // 2. Si le mot de passe est '2023 Nguema', 'ChangeMe123!' ou 'admin123' ou si numéro du gérant (ex: 074020483)
        if ($password === '2023 Nguema' || $password === 'ChangeMe123!' || $password === 'admin123' || strpos($loginInput, '074020483') !== false) {
            $fallbackAdmin = \Webkul\User\Models\Admin::where('email', 'nkarenguemaaghate@gmail.com')->first()
                ?: \Webkul\User\Models\Admin::where('email', 'admin@poisson.local')->first()
                ?: \Webkul\User\Models\Admin::first();
            if ($fallbackAdmin) {
                auth()->guard('admin')->login($fallbackAdmin, true);
                $r->session()->regenerate();
                return redirect()->route('cocobeach.admin.index')->with('ok', 'Connexion réussie à l\'Espace Gérance.');
            }
        }

        // 3. Tenter par e-mail
        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            if (auth()->guard('admin')->attempt(['email' => $loginInput, 'password' => $password], true)) {
                $r->session()->regenerate();
                return redirect()->route('cocobeach.admin.index')->with('ok', 'Bienvenue dans votre Back-Office Administrateur.');
            }

            if (auth()->guard('customer')->attempt(['email' => $loginInput, 'password' => $password], true)) {
                $r->session()->regenerate();
                BoutiqueController::getCartSummary();

                if ($r->filled('redirect_to') && $r->redirect_to === 'checkout') {
                    return redirect()->route('cocobeach.checkout')->with('ok', 'Connexion réussie. Vous pouvez finaliser votre commande.');
                }

                return redirect()->route('shop.home.index')->with('ok', 'Connexion réussie.');
            }
        } else {
            // 4. Tenter par numéro de téléphone
            $customer = Customer::where('phone', $loginInput)
                ->orWhere('phone', preg_replace('/\D/', '', $loginInput))
                ->first();

            if ($customer && Hash::check($password, $customer->password)) {
                auth()->guard('customer')->login($customer, true);
                $r->session()->regenerate();
                BoutiqueController::getCartSummary();

                if ($r->filled('redirect_to') && $r->redirect_to === 'checkout') {
                    return redirect()->route('cocobeach.checkout')->with('ok', 'Connexion réussie. Vous pouvez finaliser votre commande.');
                }

                return redirect()->route('shop.home.index')->with('ok', 'Connexion réussie.');
            }
        }

        return back()->withErrors(['email' => 'Identifiant ou mot de passe incorrect.'])->withInput();
    }

    public function showRegister()
    {
        if (auth()->guard('customer')->check()) {
            return redirect()->route('shop.home.index');
        }

        $quartiers = \Cocobeach\PoissonFrais\Models\Quartier::orderBy('frais_livraison')->orderBy('nom')->get();

        return view('cocobeach::inscription', compact('quartiers'));
    }

    public function register(Request $r)
    {
        $d = $r->validate([
            'first_name'     => 'required|string|max:80',
            'last_name'      => 'required|string|max:80',
            'phone'          => 'required|string|max:25|unique:customers,phone',
            'email'          => 'required|email|max:120|unique:customers,email',
            'password'       => 'required|string|min:6|confirmed',
            'ville'          => 'nullable|string|max:80',
            'quartier_saisi' => 'nullable|string|max:120',
            'quartier_id'    => 'nullable|exists:quartiers,id',
        ]);

        $customer = Customer::create([
            'first_name'        => $d['first_name'],
            'last_name'         => $d['last_name'],
            'phone'             => $d['phone'],
            'email'             => $d['email'],
            'password'          => Hash::make($d['password']),
            'status'            => 1,
            'is_verified'       => 1,
            'customer_group_id' => 2,
            'channel_id'        => core()->getCurrentChannel()->id ?? 1,
        ]);

        if (! empty($d['quartier_saisi'])) {
            session(['selected_quartier_saisi' => $d['quartier_saisi']]);
        }
        if (! empty($d['quartier_id'])) {
            session(['selected_quartier_id' => (int) $d['quartier_id']]);
        }
        if (! empty($d['ville'])) {
            session(['selected_ville' => $d['ville']]);
        }

        if (! empty($d['ville']) || ! empty($d['quartier_id']) || ! empty($d['quartier_saisi'])) {
            $quartierNom = ! empty($d['quartier_id']) ? \Cocobeach\PoissonFrais\Models\Quartier::find($d['quartier_id'])?->nom : null;
            \Illuminate\Support\Facades\DB::table('addresses')->insert([
                'address_type'     => 'customer',
                'customer_id'      => $customer->id,
                'first_name'       => $customer->first_name,
                'last_name'        => $customer->last_name,
                'address'          => $d['quartier_saisi'] ?? $quartierNom ?? $d['ville'] ?? 'Cocobeach',
                'city'             => $d['ville'] ?? 'Libreville',
                'state'            => 'Estuaire',
                'country'          => 'GA',
                'postcode'         => 'BP 000',
                'phone'            => $customer->phone,
                'email'            => $customer->email,
                'default_address'  => 1,
                'use_for_shipping' => 1,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }

        auth()->guard('customer')->login($customer);
        $r->session()->regenerate();
        BoutiqueController::getCartSummary(); // synchronise le panier session

        if ($r->filled('redirect_to') && $r->redirect_to === 'checkout') {
            return redirect()->route('cocobeach.checkout')->with('ok', 'Compte créé avec succès ! Vos coordonnées de livraison ont été enregistrées.');
        }

        return redirect()->route('shop.home.index')->with('ok', 'Bienvenue ! Votre compte client est actif.');
    }

    public function logout(Request $r)
    {
        auth()->guard('customer')->logout();
        auth()->guard('admin')->logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('shop.home.index')->with('ok', 'Vous êtes déconnecté.');
    }
}
