<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefectType extends Model
{
    //
    protected $fillable = ['name', 'description', 'default_cost'];
}
