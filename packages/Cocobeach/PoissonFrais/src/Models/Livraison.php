<?php

namespace Cocobeach\PoissonFrais\Models;

use Illuminate\Database\Eloquent\Model;

class Livraison extends Model
{
    protected $table = 'livraisons';
    protected $guarded = [];

    public function quartier()
    {
        return $this->belongsTo(Quartier::class, 'quartier_id');
    }
}
