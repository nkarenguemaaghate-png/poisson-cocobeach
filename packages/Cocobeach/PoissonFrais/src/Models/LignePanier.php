<?php

namespace Cocobeach\PoissonFrais\Models;

use Illuminate\Database\Eloquent\Model;

class LignePanier extends Model
{
    protected $table = 'ligne_paniers';
    protected $guarded = [];

    public function panier()
    {
        return $this->belongsTo(Panier::class, 'panier_id');
    }

    public function arrivage()
    {
        return $this->belongsTo(Arrivage::class, 'arrivage_id');
    }

    public function getSousTotalAttribute()
    {
        $pu = $this->arrivage?->produit?->prix ?? 0;
        return (int) round($this->quantite * $pu);
    }
}
