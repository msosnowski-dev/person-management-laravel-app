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
        $firma_id = old('firma_id') ?? $osoba?->firma_id;
        return [
            'miejscowosci' => Miejscowosc::all(),
            'firmy' => Firma::all(),
            'oddzialy_firmy' => $firma_id ? OddzialFirmy::where('firma_id', $firma_id)->get() : collect(),
        ];
    }
}
