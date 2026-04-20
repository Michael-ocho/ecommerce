<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function upload(){
        // dd(request()->request);
        request()->validate([
            'title' => ['required'],
            'price' => ['required', 'numeric'],
            'description' => ['required'],
            'image' => ['required', 'image', 'mimes:jpg, jpeg, png', 'max:2048']
        ]);

        Product::create([
            'title' => ucfirst(request('title')),
            'price' => request('price'),
            'description' => request('description'),
            'stock' => 1,
            'image' => 'storage/'. request('image')->store('uploads', 'public')
        ]);

        return redirect('/')->with('success', 'product successfully uploaded');
    }
}
