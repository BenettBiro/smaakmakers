<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keukens overzicht</title>
</head>
<body>
    <x-layout title="keuken overzicht">

        <h1>Keukens overzicht</h1>
        
        @if($keuken->isEmpty())
        <p>Geen Keukens gevonden.</p>
        @else
        <div class="categories-list">
            @foreach($keuken as $keukens)
            <div class="category-item">
                <h2>
                    <a href="/keukens/{{ $keukens->id }}">{{ $keukens->name }}</a>
                </h2>
                <p>{{ $keukens->discription }}</p>
            </div>
            
            @endforeach
        </div>
        @endif
    </x-layout>
    </body>
    
</html>