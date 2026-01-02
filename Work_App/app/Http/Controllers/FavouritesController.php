<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FavouritesController extends Controller
{
    public function index()
{
    $favourites = session('favourites', []);
    return view('dashboard.favourites', compact('favourites'));
}


    public function add($id)
{
    $favourites = session('favourites', []);
    $product = Product::find($id);

    if($product) {
        $favourites[$id] = $product->toArray();
        session(['favourites' => $favourites]);
        return back()->with('success', 'Product added to favourites!');
    }

    return back();
}


public function remove($id)
{
    $favourites = session('favourites', []);
    if(isset($favourites[$id])) {
        unset($favourites[$id]);
        session(['favourites' => $favourites]);
        return back()->with('success', 'Product removed from favourites!');
    }

    return back();
}



}
