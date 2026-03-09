<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class ShopController extends Controller
{
    public function index()
    {
        return Inertia::render('Shop/Index');
    }

    public function detailsProduct($id)
    {
        return Inertia::render('Shop/ProductDetail', [
            'id' => $id,
            'product' => null,
            'title' => 'Détails du parfum',
        ]);
    }
}
