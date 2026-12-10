<x-layout title="Sneaker overzicht | Solestore">
    <h1>Sneaker overzicht</h1>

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
</x-layout>
