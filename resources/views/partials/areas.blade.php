{{-- Autocomplete suggestions for any input with list="areas" --}}
<datalist id="areas">
    @foreach (config('neighborhub.areas') as $a) <option value="{{ $a }}"> @endforeach
</datalist>
