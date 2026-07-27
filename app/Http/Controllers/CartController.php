<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        try {
            $data = $request->all();      
            $carts = ($request->cookie('cartItems'))?json_decode($request->cookie('cartItems'),true):[];
            $carts[$data['product_id']] = $data;
            $carts = json_encode($carts);
            return response($carts)->cookie('cartItems', $carts, 600000);
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function carts(Request $request)
    {
       
        $carts = json_decode($request->cookie('cartItems'),true);
    }

    public function removeFromCart(Request $request) {
        try {
            $data = $request->all(); 
            $carts = ($request->cookie('cartItems'))?json_decode($request->cookie('cartItems'),true):[];
            unset($carts[$data['product_id']]);
            $carts = json_encode($carts);
            return response(true)->cookie('cartItems', $carts, 600000);
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function updateCart(Request $request)
    {
        try {
            $data = $request->all();
            $carts = ($request->cookie('cartItems')) ? json_decode($request->cookie('cartItems'), true) : [];
            if (isset($carts[$data['product_id']])) {
                $carts[$data['product_id']]['quantity'] = (int)$data['quantity'];
            }
            $carts = json_encode($carts);
            return response($carts)->cookie('cartItems', $carts, 600000);
        } catch (\Exception $e) {
            return response()->json(['success' => false], 500);
        }
    }
}
