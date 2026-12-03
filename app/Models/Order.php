<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = [
    'customer_name',
    'customer_phone',
    'delivery_address',
    'latitude',
    'longitude',
    'status',
];

public function assignment()
{
    return $this->hasOne(Assignment::class);
}


}
