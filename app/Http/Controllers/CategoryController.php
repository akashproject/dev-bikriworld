<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Facades\Cookie;

class CategoryController extends Controller
{
    public function view($slug)
    {
        return response()->json(['message' => 'Category view placeholder', 'slug' => $slug]);
    }

    public function sell()
    {
        return response()->json(['message' => 'Category sell placeholder']);
    }

    public function buy()
    {
        return response()->json(['message' => 'Category buy placeholder']);
    }

    public function sellBrands($slug){
        try {
            $contentMain = Category::where('slug',$slug)->first();

            $device = json_decode(Cookie::get('device'), true) ?? [];
            $device['category_id'] = $contentMain->id;
            Cookie::queue('device', json_encode($device), 43200);

            $brands = Brand::where('status', '1')->where('category_id', 'like', '%"' . $contentMain->id . '"%')->get();
            return view('sell.brands.index', compact('contentMain','brands'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
