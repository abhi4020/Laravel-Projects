<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryPartner extends Model
{
    //
    protected $fillable = [
        'user_id',
        'phone',
        'vehicle_type',
        'status',
        'current_latitude',
        'current_longitude',
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

public function assignments()
{
    return $this->hasMany(Assignment::class);
}
}
