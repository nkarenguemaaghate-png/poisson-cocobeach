<?php

namespace Cocobeach\PoissonFrais\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Customer\Models\Customer;

class Panier extends Model
{
    protected $table = 'paniers';
    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function lignes()
    {
        return $this->hasMany(LignePanier::class, 'panier_id');
    }
}
