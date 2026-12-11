<?php

namespace App\Http\Controllers;

use App\Models\Sneaker;
use Illuminate\Contracts\View\View;

class SneakerController extends Controller
{
    public function index(): View
    {
        $sneakers = Sneaker::query()
            ->with('brand')
            ->orderBy('name')
            ->get();

        return view('Sneakers.index', ['sneakers' => $sneakers]);
    }

    public function show(Sneaker $sneaker): View
    {
        $sneaker->load('brand');

        return view('Sneakers.show', ['sneaker' => $sneaker]);
    }
}
