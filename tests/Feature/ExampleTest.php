<?php

use App\Models\Brand;
use App\Models\Sneakers;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the home page stays empty when sneakers exist', function () {
    $brand = Brand::create([
        'name' => 'Nike',
        'country' => 'Nederland',
        'description' => 'Comfortabele schoenen',
    ]);

    Sneakers::create([
        'brand_id' => $brand->id,
        'name' => 'Air Force 1',
        'colorway' => 'White',
        'release_year' => 1982,
        'description' => 'Klassieke sneaker',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('<body></body>', false)
        ->assertDontSee('Air Force 1');
});

test('the home page stays empty when no sneakers exist', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<body></body>', false)
        ->assertDontSee('Geen sneakers gevonden.');
});

test('the about and contact pages load', function () {
    $this->get('/over')->assertOk();
    $this->get('/contact')->assertOk();
});
