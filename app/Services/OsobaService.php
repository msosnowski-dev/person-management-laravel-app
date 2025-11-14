<?php

namespace App\Services;

use App\Models\Osoba;
use App\Models\Miejscowosc;
use App\Models\Firma;
use App\Models\OddzialFirmy;

class OsobaService
{
    public function getFormData(?Osoba $osoba = null): array
    {

        return [
            'miejscowosci' => Miejscowosc::all(),
            'firmy' => Firma::all(),
            'oddzialy_firmy' => $osoba ? OddzialFirmy::where('firma_id', $osoba->firma_id)->get() : collect(),
        ];
    }
}
