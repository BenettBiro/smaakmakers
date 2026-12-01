<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $keuken->name }}</title>
</head>
<body>
    <h1>{{ $keuken->name }}</h1>
    <p>{{ $keuken->description }}</p>

    <a href="/keukens">← Terug naar alle categorieën</a>
</body>
</html>