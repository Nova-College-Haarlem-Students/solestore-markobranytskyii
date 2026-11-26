<?php

namespace App\Http\Controllers;

use App\Models\Sneaker;
use App\Models\Sneakers;

class SneakerController extends Controller
{
    // Overzicht van alle sneakers
    public function index()
    {
        $sneakers = Sneakers::all();
        return view('Sneakers.index', ['sneakers' => $sneakers]);
    }

    // Eén sneaker bekijken
   public function show($id)
{
    $sneakers = Sneakers::findOrFail($id);
    return view('Sneakers.show', compact('category'));
}
}
