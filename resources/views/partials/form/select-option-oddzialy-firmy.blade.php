@foreach($oddzialy as $oddzial)
    <option value="{{ $oddzial->id }}">{{ $oddzial->nazwa }}</option>
@endforeach