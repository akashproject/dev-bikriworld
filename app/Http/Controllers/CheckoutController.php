<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $user = Auth::user();
        $addresses = $user ? Address::where('user_id', $user->id)->get() : collect([]);

        return view('checkout.index', compact('addresses'));
    }
}
