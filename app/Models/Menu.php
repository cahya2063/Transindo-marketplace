<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    //
     protected $fillable = [
        'merchant_id',
        'name',
        'category',
        'description',
        'photo',
        'price',
    ];
    public function merchant(){
        return $this->belongsTo(Merchant::class);
    }
    public function orderItems(){
        return $this->hasMany(OrderItem::class);
    }
}
