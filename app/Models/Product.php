<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = [
        'name',
        'price',
        'description',
        'image',
    ];
}
