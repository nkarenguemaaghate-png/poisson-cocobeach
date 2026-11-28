<?php

namespace Cocobeach\PoissonFrais\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $table = 'paiements';
    protected $guarded = [];

    public const STATUTS = [
        'en attente',
        'vérifié',
        'échoué',
        'remboursé',
    ];

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }
}
