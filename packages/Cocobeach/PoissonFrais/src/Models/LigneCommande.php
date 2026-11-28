<?php

namespace Cocobeach\PoissonFrais\Models;

use Illuminate\Database\Eloquent\Model;

class LigneCommande extends Model
{
    protected $table = 'ligne_commandes';
    protected $guarded = [];

    public function arrivage()
    {
        return $this->belongsTo(Arrivage::class, 'arrivage_id');
    }

    public function getSousTotalAttribute()
    {
        $pu = $this->prix_unitaire ?? $this->arrivage?->produit?->prix ?? 0;
        return (int) round($this->quantite * $pu);
    }
}
