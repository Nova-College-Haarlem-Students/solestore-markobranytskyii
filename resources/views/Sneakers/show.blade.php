<x-layout :title="$sneaker->name">
    <h1>{{ $sneaker->name }}</h1>
    <p>Merk: {{ $sneaker->brand->name }}</p>
    <p>Kleur: {{ $sneaker->colorway }}</p>
    <p>Jaar: {{ $sneaker->release_year }}</p>
    <p>{{ $sneaker->description }}</p>

    <a href="{{ route('sneakers.index') }}">Terug naar alle sneakers</a>
</x-layout>
