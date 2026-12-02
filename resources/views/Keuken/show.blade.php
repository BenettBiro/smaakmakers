<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $keuken->name }}</title>
</head>
<x-layout title="keuken detail">

    <body>
        <h1>{{ $keuken->name }}</h1>
        <p>{{ $keuken->discription }}</p>
        <p> recepten in deze keuken</p>
        @if($keuken->recepten->isEmpty())
        <p>Er zijn nog geen recepten in deze keuken.</p>
    @else
        <ul>
            @foreach($keuken->recepten as $recept)
            <li>
                
                <a href="/recepts/{{ $recept->id }}">{{ $recept->titel }}</a>
            </li>
            @endforeach
        </ul>
        @endif
        <a href="/keukens">← Terug naar alle keukens</a>
    </body>
    
</x-layout>
</html>