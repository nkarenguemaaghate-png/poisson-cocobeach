<?php

namespace Cocobeach\PoissonFrais\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = 'categories_poisson';
    protected $guarded = [];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'categorie_id');
    }
}
