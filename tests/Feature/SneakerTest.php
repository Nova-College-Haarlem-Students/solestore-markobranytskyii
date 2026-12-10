<?php

use App\Models\Brand;
use App\Models\Sneakers;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the sneaker index page lists sneakers and links to their detail pages', function () {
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

    $secondSneaker = Sneakers::create([
        'brand_id' => $brand->id,
        'name' => 'Air Max 90',
        'colorway' => 'Black',
        'release_year' => 1990,
        'description' => 'Een sneaker',
    ]);

    $this->get(route('sneakers.index'))
        ->assertOk()
        ->assertSee('Air Force 1')
        ->assertSee('Air Max 90')
        ->assertSee('Nike')
        ->assertSee(route('sneakers.show', $sneaker), false)
        ->assertSee(route('sneakers.show', $secondSneaker), false);
});

test('the sneaker index page shows a message when no sneakers exist', function () {
    $this->get(route('sneakers.index'))
        ->assertOk()
        ->assertSee('Geen sneakers gevonden.');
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
        ->assertSee(route('brands.show', $brand), false)
        ->assertSee('Klassieke sneaker');
});

test('an unknown sneaker ID returns a 404', function () {
    $this->get('/sneakers/999999')
        ->assertNotFound();
});
