<x-layout title="Brands overzicht | Solestore">
    <h1>Brands overzicht</h1>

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
</x-layout>
