<?php

namespace App\Http\Controllers;

use App\Models\Osoba;
use App\Services\OsobaService;


class OsobaController extends Controller
{
    protected OsobaService $osobaService;

    public function __construct(OsobaService $osobaService)
    {
        $this->osobaService = $osobaService;
    }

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
        $data = $this->osobaService->getFormData();
        return view('osoby.form', $data);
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
    public function edit(Osoba $osoba)
    {
        $data = $this->osobaService->getFormData($osoba);
        return view('osoby.form', compact('osoba') + $data);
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
