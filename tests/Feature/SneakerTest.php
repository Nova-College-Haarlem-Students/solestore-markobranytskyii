<?php

use App\Models\Brand;
use App\Models\Sneakers;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the sneaker list links to its detail page', function () {
    $brand = Brand::create([
        'name' => 'Nike',
        'country' => 'Nederland',
        'description' => 'Sneakermerk',
    ]);

    $sneaker = Sneakers::create([
        'brand_id' => $brand->id,
        'name' => 'Air Force 1',
        'colorway' => 'White',
        'release_year' => 1982,
        'description' => 'Klassieke sneaker',
    ]);

    $this->get(route('sneakers.index'))
        ->assertOk()
        ->assertSee('Air Force 1')
        ->assertSee(route('sneakers.show', $sneaker), false);
});

test('a sneaker detail page shows its brand', function () {
    $brand = Brand::create([
        'name' => 'Nike',
        'country' => 'Nederland',
        'description' => 'Sneakermerk',
    ]);

    $sneaker = Sneakers::create([
        'brand_id' => $brand->id,
        'name' => 'Air Force 1',
        'colorway' => 'White',
        'release_year' => 1982,
        'description' => 'Klassieke sneaker',
    ]);

    $this->get(route('sneakers.show', $sneaker))
        ->assertOk()
        ->assertSee('Air Force 1')
        ->assertSee('Nike')
        ->assertSee('Klassieke sneaker');
});

test('an unknown sneaker ID returns a 404', function () {
    $this->get('/sneakers/999999')
        ->assertNotFound();
});
