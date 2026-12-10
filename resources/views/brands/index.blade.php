<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Brands overzicht | Solestore</title>
</head>

<body>
    <header>
        <h1>Brands overzicht</h1>
    </header>

    <main>
        @if ($brands->isEmpty())
            <p>Geen brands gevonden.</p>
        @else
            <div class="brands-list">
                @foreach ($brands as $brand)
                    <div class="brand-item">
                        <h2>
                            <a href="{{ route('brands.show', $brand) }}">{{ $brand->name }}</a>
                        </h2>
                        <p>Merk: {{ $brand->name }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </main>
</body>

</html>
