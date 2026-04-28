<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_date',
        'total_price',
        'status',
        'users_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class,  'users_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

}
