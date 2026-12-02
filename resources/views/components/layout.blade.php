<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Smaakmakers' }}</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <nav>
        <a href="/keukens">Keukens</a>
        <a href="/recepts">Recepten</a>
        <a href="/recepts/create">Recept toevoegen</a>
    </nav>

    <main>
        @if(session('success'))
            <p class="melding succes">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p class="melding fout">{{ session('error') }}</p>
        @endif

        {{ $slot }}
    </main>
</body>
</html>