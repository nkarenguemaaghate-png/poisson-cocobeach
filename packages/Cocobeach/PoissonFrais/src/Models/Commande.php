<?php

namespace Cocobeach\PoissonFrais\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Customer\Models\Customer;

class Commande extends Model
{
    protected $table = 'commandes';
    protected $guarded = [];

    public const STATUTS = [
        'commande reçue',
        'confirmée',
        'en préparation',
        'en cours de livraison',
        'livrée',
        'annulée',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function user()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function lignes()
    {
        return $this->hasMany(LigneCommande::class, 'commande_id');
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class, 'commande_id');
    }

    public function livraison()
    {
        return $this->hasOne(Livraison::class, 'commande_id');
    }

    public function getTotalAttribute(): int
    {
        if ($this->relationLoaded('paiement') && $this->paiement) {
            return (int) $this->paiement->montant;
        }

        if ($this->paiement()->exists()) {
            return (int) $this->paiement->montant;
        }

        $sousTotal = $this->lignes->sum(fn ($l) => (float) $l->quantite * (int) $l->prix_unitaire);
        $frais = $this->livraison?->frais ?? 0;

        return (int) round($sousTotal + $frais);
    }
}
