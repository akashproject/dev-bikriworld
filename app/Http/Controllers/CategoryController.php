<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;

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
            $contentMain = Category::select()->where('slug',$slug)->first();
            $brands = Brand::where('status', '1')->orWhere('category_id', 'like', '%"' . $contentMain->id . '"%')->get();
            return view('sell.brands.index', compact('contentMain','brands'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
