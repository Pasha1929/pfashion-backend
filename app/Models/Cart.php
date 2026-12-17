<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    // Tabelnya namanya 'cart' (sesuai screenshot)
    protected $table = 'cart'; 

    // Kolom yang boleh diisi
    protected $fillable = ['user_id', 'items'];

    // PENTING: Ini kuncinya agar JSON terbaca sebagai Array
    protected $casts = [
        'items' => 'array',
    ];
}