<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Saeedvir\ShoppingCart\Facades\Cart;

class cartController extends Controller
{
    public function index(){
        $cart_items = Cart::items();
        // dd($cart_items);
        dd(session());

        // return view('cart', ['cart_items' => $cart_items]);
    }


    public function addToCart(){

        $product = Product::findOrFail(request('id'));

        $quantity = request()->validate([
            'quantity_' . $product->id => ['required', 'numeric', 'min:1']
        ]);

        if($product->stock === 0){
            return back()->with([
                'error' => 'This product is not currently available for export from home country.',
                'error_id' => $product->id
            ]);
        }else{

            $cart = Cart::add($product, $quantity['quantity_'.$product->id],[
                'name' => $product->title,
                'price' => $product->price
            ] );

            // dd($cart);
            // return back()->with('status', 'Item added to cart.');
            return back()->with([
                'success' => 'Item added to cart',
                'success_id' => $product->id,
            ]);

            // if($quantity['quantity_'.$product->id] < 2){
            //     return back()->with(['qty' => $product->id,'quantity', 'note that shipping fee for 1 - 2 kg cost the same amount',
            //         'qty_id' => $product->id
            //     ]);
            // }
        }
    }

    public function show(){

    }
}
