<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flower extends Model
{
    protected $fillable = [
        'name',
        'price',
        'stock',
        'description',
        'photo'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

}
