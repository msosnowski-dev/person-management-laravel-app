<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Carbon\Carbon;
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

    protected $casts = [
        'data_urodzenia' => 'date',
    ];

    public function miejscowosc()
    {
        return $this->belongsTo(Miejscowosc::class);
    }

    public function firma()
    {
        return $this->belongsTo(Firma::class);
    }

    public function oddzialFirmy()
    {
        return $this->belongsTo(OddzialFirmy::class, 'oddzial_firmy_id');
    }

    public function getWiekAttribute()
    {
        if (!$this->data_urodzenia) {
            return null;
        }

        return $this->data_urodzenia->age;
    }

    public function getPlecAttribute()
    {
        if (!$this->imie) {
            return null;
        }

        $imie = mb_strtolower($this->imie);

        if (mb_substr($imie, -1) == 'a') {
            return 'Kobieta';
        }

        return 'Mężczyzna';
    }

    public function getDataUrodzeniaStringAttribute()
    {
        if (!$this->data_urodzenia) {
            return null;
        }

        return Carbon::parse($this->data_urodzenia)->format('Y-m-d');
    }
}
