<x-layout :title="$brand->name">
    <h1>{{ $brand->name }}</h1>
    <p>{{ $brand->country }}</p>
    <p>{{ $brand->description }}</p>

    <a href="{{ route('brands.index') }}">Terug naar alle merken</a>
</x-layout>
