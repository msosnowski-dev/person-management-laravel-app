<?php

namespace App\Http\Controllers;

use App\Models\Osoba;
use App\Http\Requests\OsobaRequest;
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
    public function store(OsobaRequest $request)
    {
        $validated = $request->validated();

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
    public function update(OsobaRequest $request, Osoba $osoba)
    {
        $validated = $request->validated();

        $osoba->update($validated);
        return redirect()->route('osoby.index')->with('success', 'Osoba zaktualizowana pomyślnie');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Osoba $osoba)
    {
        $osoba->delete();
        return redirect()->route('osoby.index')->with('success', 'Osoba usunięta pomyślnie');
    }
}
