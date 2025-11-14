<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\Miejscowosc;
use App\Models\Firma;
use App\Models\OddzialFirmy;
use App\Models\Osoba;

class OsobaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $osoby = Osoba::with(['miejscowosc', 'firma', 'oddzialFirmy'])->latest()->get();
        return view('osoby.index', compact('osoby'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $miejscowosci = Miejscowosc::select('id', 'nazwa')->get();
        $firmy = Firma::select('id', 'nazwa')->get();

        //Pobranie listy oddziałów, kiedy została wybrana firma
        $oddzialy_firmy = old('firma_id') ? OddzialFirmy::where('firma_id', old('firma_id'))->get() : collect();

        return view('osoby.form', compact('miejscowosci', 'firmy', 'oddzialy_firmy'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nazwisko' => 'required|string|max:255',
            'imie' => 'required|string|max:50',
            'data_urodzenia' => 'required|date',
            'miejscowosc_id' => 'required|exists:miejscowosci,id',
            'firma_id' => 'required|exists:firmy,id',
            'oddzial_firmy_id' => [
                'required',
                //Reguła blokująca przypisanie oddziały z nie tej firmy
                Rule::exists('oddzialy_firmy', 'id')->where(function ($query) use ($request) {
                    $query->where('firma_id', $request->input('firma_id'));
                }),
            ]
        ]);

        Osoba::create($validated);
        return redirect()->route('osoby.index')->with('success', 'Osoba dodana pomyślnie');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
