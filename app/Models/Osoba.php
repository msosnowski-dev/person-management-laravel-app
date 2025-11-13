<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Osoba extends Model
{
    protected $table = 'osoby';
    protected $fillable = [
        'imie', 
        'nazwisko', 
        'data_urodzenia', 
        'miejscowosc_id', 
        'firma_id', 
        'oddzial_firmy_id' 
    ];
}
