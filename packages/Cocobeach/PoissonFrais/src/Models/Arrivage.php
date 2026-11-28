<?php

namespace Cocobeach\PoissonFrais\Models;

use Illuminate\Database\Eloquent\Model;

class Arrivage extends Model
{
    protected $table = 'arrivages';
    protected $guarded = [];
    protected $casts = [
        'arrive_le' => 'datetime',
    ];

    public function produit()
    {
        // Inclut les espèces archivées pour conserver l'historique des commandes
        return $this->belongsTo(Produit::class, 'produit_id')->withoutGlobalScopes();
    }
}
