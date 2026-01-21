<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = ['name'];
    
    public function products(){ return $this->hasMany(Product::class); }
    public function orders(){ return $this->hasMany(Order::class); }
    
}