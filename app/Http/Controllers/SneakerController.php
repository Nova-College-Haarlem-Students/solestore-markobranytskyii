<?php

namespace App\Http\Controllers;

use App\Models\Sneakers;
use Illuminate\Contracts\View\View;

class SneakerController extends Controller
{
    public function index(): View
    {
        $sneakers = Sneakers::query()
            ->with('brand')
            ->orderBy('name')
            ->get();

        return view('Sneakers.index', ['sneakers' => $sneakers]);
    }

    public function show(Sneakers $sneaker): View
    {
        return view('Sneakers.show', ['sneaker' => $sneaker]);
    }
}
