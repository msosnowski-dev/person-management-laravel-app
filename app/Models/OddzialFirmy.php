<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OddzialFirmy extends Model
{
    protected $table = 'oddzialy_firmy';
    protected $fillable = [
        'nazwa', 
        'firma_id'
    ];
}
