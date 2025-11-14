<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Validation\Rule;


class OsobaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $request = request();
        return [
            'imie' => 'required|string|max:50',
            'nazwisko' => 'required|string|max:255',
            'data_urodzenia' => 'required|date',
            'miejscowosc_id' => 'required|exists:miejscowosci,id',
            'firma_id' => 'required|exists:firmy,id',
            'oddzial_firmy_id' => [
                'required',
                //Reguła blokująca przypisanie oddziały z nie tej firmy
                Rule::exists('oddzialy_firmy', 'id')->where('firma_id', $this->input('firma_id')),

            ]
        ];
    }
}
