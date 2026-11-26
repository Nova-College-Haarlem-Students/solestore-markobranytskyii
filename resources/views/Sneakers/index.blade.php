<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sneakers | Solestore</title>
</head>

<body>
    <h1>Sneakers</h1>

    @if ($sneakers->isEmpty())
        <p>Geen sneakers gevonden.</p>
    @else
        <ul>
            @foreach ($sneakers as $sneaker)
                <li>
                    <a href="{{ route('sneakers.show', $sneaker) }}">{{ $sneaker->name }}</a>
                    van {{ $sneaker->brand->name }}
                </li>
            @endforeach
        </ul>
    @endif
</body>

</html>
