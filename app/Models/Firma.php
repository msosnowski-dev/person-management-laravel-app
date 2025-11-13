<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Firma extends Model
{
    protected $table = 'firmy';
    protected $fillable = [
        'nazwa'
    ];
}
