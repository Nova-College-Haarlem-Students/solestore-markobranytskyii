<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $sneaker->name }}</title>
</head>

<body>
    <h1>{{ $sneaker->name }}</h1>
    <p>Merk: {{ $sneaker->brand->name }}</p>
    <p>Kleur: {{ $sneaker->colorway }}</p>
    <p>Jaar: {{ $sneaker->release_year }}</p>
    <p>{{ $sneaker->description }}</p>

    <a href="{{ route('sneakers.index') }}">Terug naar alle sneakers</a>
</body>

</html>
