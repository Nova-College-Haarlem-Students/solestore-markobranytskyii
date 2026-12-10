<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sneaker overzicht | Solestore</title>
</head>

<body>
    <header>
        <h1>Sneaker overzicht</h1>
        <nav>
            <a href="/over">Over ons</a>
            <a href="/contact">Contact</a>
        </nav>
    </header>

    <main>
        @if ($sneakers->isEmpty())
            <p>Geen sneakers gevonden.</p>
        @else
            <div class="sneakers-list">
                @foreach ($sneakers as $sneaker)
                    <div class="sneaker-item">
                        <h2>
                            <a href="{{ route('sneakers.show', $sneaker) }}">{{ $sneaker->name }}</a>
                        </h2>
                        <p>Merk: {{ $sneaker->brand->name }}</p>
                        <p>Kleur: {{ $sneaker->colorway }}</p>
                        <p>Jaar: {{ $sneaker->release_year }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </main>
</body>

</html>
