<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Address;
use App\Models\Order;

class UserController extends Controller
{
    public function dashboard() {
        try {
            $user = auth()->user();
            if (!$user) {
                return redirect()->route('login');
            }
            
            $orders = Order::with(['orderItems.product', 'address'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
                
            $addresses = Address::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            return view('customer.dashboard', compact('user', 'orders', 'addresses'));
        } catch(\Illuminate\Database\QueryException $e){
            var_dump($e->getMessage());
        }
    }

    public function orders() {
        return redirect()->route('dashboard', ['tab' => 'orders']);
    }

    public function addresses() {
        return redirect()->route('dashboard', ['tab' => 'addresses']);
    }

    public function addAddress(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:15',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'zipcode' => 'required|string|max:10',
        ]);

        try {
            $user = auth()->user();
            if (!$user) {
                return redirect()->back()->with('error', 'Please login to add an address.');
            }

            Address::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'mobile' => $request->mobile,
                'address' => $request->address,
                'city' => $request->city,
                'zipcode' => $request->zipcode,
                'state' => $request->state ?? '',
                'country' => $request->country ?? 'India',
            ]);

            return redirect()->back()->with('message', 'Address saved successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Failed to save address: ' . $e->getMessage());
        }
    }
}
 