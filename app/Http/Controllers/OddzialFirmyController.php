<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\OddzialFirmy;

class OddzialFirmyController extends Controller
{
    public function getByFirma($firma_id)
    {
        $oddzialy = OddzialFirmy::where('firma_id', $firma_id)->get();
        $html = view('partials.form.select-option-oddzialy-firmy', compact('oddzialy'))->render();
        return response()->json(['html' => $html]);
    }
}
