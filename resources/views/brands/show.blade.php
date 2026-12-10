<x-layout :title="$brand->name">
    <h1>{{ $brand->name }}</h1>
    <p>{{ $brand->country }}</p>
    <p>{{ $brand->description }}</p>

    <h2>Sneakers van dit merk</h2>

    @if ($brand->sneakers->isEmpty())
        <p>Er zijn nog geen sneakers van dit merk.</p>
    @else
        <ul>
            @foreach ($brand->sneakers as $sneaker)
                <li>
                    <a href="{{ route('sneakers.show', $sneaker) }}">{{ $sneaker->name }}</a>
                </li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('brands.index') }}">Terug naar alle merken</a>
</x-layout>