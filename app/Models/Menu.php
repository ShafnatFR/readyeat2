<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $table='menu';

    protected $fillable=[
        'name',
        'description',
        'price',
        'image',
        'isAvaible',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
