<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $fillable = [
    'user_id',
    'name',
    'description',
    'price',
    'stock',
    'image',
    'event_date',
    'event_time',
    'location',
    'latitude',
    'longitude'
];

   public function user()
{
    return $this->belongsTo(User::class);
}
}

