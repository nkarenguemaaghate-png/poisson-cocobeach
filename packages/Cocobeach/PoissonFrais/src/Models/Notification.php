<?php

namespace Cocobeach\PoissonFrais\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Customer\Models\Customer;

class Notification extends Model
{
    protected $table = 'notifications_poisson';
    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function user()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public static function pour(Commande $c, string $message): void
    {
        static::create([
            'customer_id' => $c->customer_id,
            'commande_id' => $c->id,
            'message'     => $message,
            'canal'       => 'whatsapp',
        ]);
    }
}
