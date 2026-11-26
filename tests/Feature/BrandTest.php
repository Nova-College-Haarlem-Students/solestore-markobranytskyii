<?php

use App\Models\Brand;
use App\Models\Sneakers;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('a brand lists its associated sneakers', function () {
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

    expect($brand->sneakers)
        ->toHaveCount(1)
        ->and($brand->sneakers->first()->is($sneaker))
        ->toBeTrue();
});

test('the brand list links to its detail page', function () {
    $brand = Brand::create([
        'name' => 'Nike',
        'country' => 'Nederland',
        'description' => 'Sneakermerk',
    ]);

    $this->get('/brands')
        ->assertOk()
        ->assertSee('Nike');

    $this->get(route('brands.index'))
        ->assertOk()
        ->assertSee(route('brands.show', $brand), false);

    $this->get(route('brands.show', $brand))
        ->assertOk()
        ->assertSee('Nike')
        ->assertSee('Sneakermerk')
        ->assertSee(route('brands.index'), false);
});

test('an unknown brand ID returns a 404', function () {
    $this->get('/brands/999999')
        ->assertNotFound();
});
