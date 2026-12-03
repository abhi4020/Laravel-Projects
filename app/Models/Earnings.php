<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Earnings extends Model
{
    protected $fillable = [
        'delivery_partner_id',
        'order_id',
        'amount',
    ];

    public function deliveryPartner()
    {
        return $this->belongsTo(DeliveryPartner::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}