<x-app-layout>
    <x-slot name="header">
        <div class="flex align-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                @if(isset($osoba))
                    Edycja osoby: {{ $osoba->nazwisko.' '.$osoba->imie }}
                @else
                    Nowa osoba
                @endif
            </h2>

            <a href="{{ route('osoby.index') }}" class="">
                <span class="mdi mdi-arrow-left"></span> Powrót do listy
            </a>
        </div>
    </x-slot>

    <form method="POST" action="{{ isset($osoba) ? route('osoba.update', $osoba) : route('osoba.store') }}">
        @csrf
        @if (isset($osoba))
            @method('PUT')
        @endif

        <div class="py-12">

            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="w-full">

                        <div class="grid grid-cols-2 gap-5">
                            <div class="mb-4">
                                <label for="imie" class="block text-gray-700 font-bold mb-2">Imię</label>
                                <input type="text" id="imie" name="imie" value="{{ old('imie', $osoba->imie ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('imie') is-invalid @enderror" maxlength="50" required>
                                @error('imie')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="nazwisko" class="block text-gray-700 font-bold mb-2">Nazwisko</label>
                                <input type="text" id="nazwisko" name="nazwisko" value="{{ old('nazwisko', $osoba->nazwisko ?? '') }}"  class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('nazwisko') is-invalid @enderror" maxlength="255"  required>
                                @error('nazwisko')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-5">
                            <div class="mb-4">
                                <label for="data_urodzenia" class="block text-gray-700 font-bold mb-2">Data urodzenia</label>
                                <input type="date" id="data_urodzenia" name="data_urodzenia" value="{{ old('data_urodzenia', $osoba->data_urodzenia_string ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('data_urodzenia') is-invalid @enderror"  required>
                                @error('data_urodzenia')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="miejscowosc_id" class="block text-gray-700 font-bold mb-2">Miejscowość</label>
                                <select id="miejscowosc_id" name="miejscowosc_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('miejscowosc_id') is-invalid @enderror"  required>
                                    <option value="">--- Wybierz ---</option>
                                    @foreach ($miejscowosci as $miejscowosc)
                                        <option value="{{ $miejscowosc->id }}" {{ old('miejscowosc_id', $osoba->miejscowosc_id ?? '') == $miejscowosc->id ? 'selected' : '' }}>
                                            {{ $miejscowosc->nazwa }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('miejscowosc_id')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-5">

                            <div class="mb-4">
                                <label for="firma_id" class="block text-gray-700 font-bold mb-2">Firma</label>
                                <select id="firma_id" name="firma_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('firma_id') is-invalid @enderror"  required>
                                    <option value="">--- Wybierz ---</option>
                                    @foreach ($firmy as $firma)
                                        <option value="{{ $firma->id }}" {{ old('firma_id', $osoba->firma_id ?? '') == $firma->id ? 'selected' : '' }}>
                                            {{ $firma->nazwa }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('firma_id')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="oddzial_firmy_id" class="block text-gray-700 font-bold mb-2">Oddział firmy</label>
                                <select id="oddzial_firmy_id" name="oddzial_firmy_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('oddzial_firmy_id') is-invalid @enderror"  required>
                                    <option value="">--- Wybierz ---</option>
                                    @if($oddzialy_firmy)
                                        @foreach ($oddzialy_firmy as $oddzial_firmy)
                                            <option value="{{ $oddzial_firmy->id }}" {{ old('oddzial_firmy_id', $osoba->oddzial_firmy_id ?? '') == $oddzial_firmy->id ? 'selected' : '' }}>
                                                {{ $oddzial_firmy->nazwa }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('oddzial_firmy_id')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>


                        <div class="text-right mt-3">
                            <a href="{{ route('osoby.index') }}" class="py-2 px-5">
                                Anuluj
                            </a>
                            <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded hover:bg-blue-700 transition duration-200" value="true">
                                Zapisz
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>

    @vite(['resources/js/select-option-oddzialy-firmy.js'])

</x-app-layout>