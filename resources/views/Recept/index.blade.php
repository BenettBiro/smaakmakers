<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recept overzicht</title>
</head>
<x-layout title="recepten overzicht">

    <body>
        <h1>Recept overzicht</h1>
        <form action="/recepts" method="GET">
        <input type="text" name="zoek" value="{{ $zoek }}" placeholder="Zoek op titel">
        <button type="submit">Zoeken</button>
    </form>
    @if($recept->isEmpty())
    <p>Geen Recept gevonden.</p>
    @else
    @foreach($recept as $recepts)
    <div>
        <h2>
            <a href="/recepts/{{ $recepts->id }}">{{ $recepts->titel }}</a>
        </h2>
        
        <p>{{ $recepts->inleiding }}</p>
        <p>Categorie: {{ $recepts->Keuken->name ?? 'Onbekend' }}</p>
    </div>
    @endforeach
    @endif
</x-layout>
</body>

</html>