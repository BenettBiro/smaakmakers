<x-layout title="{{ $recept->titel }}">
    <a href="/recepts">← Terug naar recepten</a>

    <h1>{{ $recept->titel }}</h1>
    <p><strong>Keuken:</strong> {{ $recept->keuken->name }}</p>
    <p>{{ $recept->inleiding }}</p>

    <ul>
        <li>Bereidingstijd: {{ $recept->bereidingstijd }} minuten</li>
        <li>Aantal personen: {{ $recept->aantal_personen }}</li>
        <li>Kosten per persoon: €{{ $recept->kosten_pp }}</li>
    </ul>

    @if($recept->bron)
        <p><em>Bron: {{ $recept->bron }}</em></p>
    @endif

    <a href="/recepts/{{ $recept->id }}/edit">Recept aanpassen</a>

    <h2>Bereiding</h2>

    @if($recept->stappen->isEmpty())
        <p>Er zijn nog geen stappen voor dit recept.</p>
    @else
        @foreach($recept->stappen as $stap)
            <div>
                <p><strong>Stap {{ $stap->volgnummer }}:</strong> {{ $stap->beschrijving }}</p>
                @if($stap->tip)
                    <p><em>Tip: {{ $stap->tip }}</em></p>
                @endif

                <form action="/stappen/{{ $stap->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="verwijder">Stap verwijderen</button>
                </form>
            </div>
        @endforeach
    @endif

    <h3>Stap toevoegen</h3>

    @if($errors->any())
        <div class="melding fout">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/recepts/{{ $recept->id }}/stappen" method="POST">
        @csrf

        <label>Volgnummer</label>
        <input type="number" name="volgnummer" min="1" value="{{ old('volgnummer', $recept->stappen->count() + 1) }}">

        <label>Beschrijving</label>
        <textarea name="beschrijving">{{ old('beschrijving') }}</textarea>

        <label>Tip (optioneel)</label>
        <input type="text" name="tip" value="{{ old('tip') }}">

        <button type="submit">Stap toevoegen</button>
    </form>
</x-layout>