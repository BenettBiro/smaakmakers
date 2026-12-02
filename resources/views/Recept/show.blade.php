<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>{{ $recept->titel }}</title>
</head>
<x-layout title="recepten detail">

    <body>
        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p style="color: red;">{{ session('error') }}</p>
        @endif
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
                </div>
            @endforeach
        @endif

        <a href="/recepts/{{ $recept->id }}/edit">Recept aanpassen</a>
    </body>
</x-layout>

</html>