<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'tenant_id',
        'user_id',
        'status',
        'total_amount',
    ];

    public function items(){ return $this->hasMany(OrderItem::class); }
}