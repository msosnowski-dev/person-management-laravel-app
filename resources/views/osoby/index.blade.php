<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lista osób
            </h2>

            <a href="{{ route('osoba.create') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Nowy <span class="mdi mdi-plus"></span>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="w-full">
                    @if(session('success'))
                        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="w-full mx-auto py-6 space-y-4">

                        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">

                            <table class="w-full text-sm text-left rtl:text-right text-body">

                                <thead class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 font-medium">Nazwisko</th>
                                        <th scope="col" class="px-6 py-3 font-medium">Imię</th>
                                        <th scope="col" class="px-6 py-3 font-medium">Płeć</th>
                                        <th scope="col" class="px-6 py-3 font-medium">Wiek</th>
                                        <th scope="col" class="px-6 py-3 font-medium">Miejscowość</th>
                                        <th scope="col" class="px-6 py-3 font-medium">Firma</th>
                                        <th scope="col" class="px-6 py-3 font-medium">Oddział firmy</th>
                                        <th scope="col" class="px-6 py-3 font-medium text-right">Akcje</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    
                                    @forelse($osoby as $osoba)
                                        <tr class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                                {{ $osoba->nazwisko }}
                                            </th>
                                            <td class="px-6 py-4">
                                                {{ $osoba->imie }}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $osoba->plec }}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $osoba->wiek }}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $osoba->miejscowosc->nazwa }}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $osoba->firma->nazwa }}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $osoba->oddzialFirmy->nazwa }}
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <a href="{{ route('osoba.edit', $osoba->id) }}" class="font-medium bg-blue-600 text-white px-2 py-1 rounded hover:bg-blue-700 transition">Edycja</a>
                                                <form action="{{ route('osoba.destroy', $osoba) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="font-medium bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 transition" onclick="return confirm('Czy na pewno?')">
                                                        Usuń
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="px-4 py-2 text-center">Brak osób w bazie</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
