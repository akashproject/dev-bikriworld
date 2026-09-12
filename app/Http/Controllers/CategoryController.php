<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Device;
use Illuminate\Support\Facades\Cookie;

class CategoryController extends Controller
{

    public function index($slug)
    {
        $contentMain = Category::where('slug',$slug)->first();
        if (!$contentMain) {
            abort(404);
        }
        $brands = Brand::where('status', '1')->where('category_id', 'like', '%"' . $contentMain->id . '"%')->limit(7)->get();

        $topDevices = Device::with('item')->whereHas('item', function($q) use ($contentMain) {
            $q->where('category_id', $contentMain->id);
        })->where('status', '1')->inRandomOrder()->limit(10)->get();

        if ($topDevices->isEmpty()) {
            $topDevices = Device::with('item')->where('status', '1')->inRandomOrder()->limit(10)->get();
        }

        return view('sell.category.index', compact('contentMain','brands', 'topDevices'));
    }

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

            $topDevices = Device::with('item')->whereHas('item', function($q) use ($contentMain) {
                $q->where('category_id', $contentMain->id);
            })->where('status', '1')->inRandomOrder()->limit(20)->get();

            if ($topDevices->isEmpty()) {
                $topDevices = Device::with('item')->where('status', '1')->inRandomOrder()->limit(20)->get();
            }

            return view('sell.brands.index', compact('contentMain','brands', 'topDevices'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
