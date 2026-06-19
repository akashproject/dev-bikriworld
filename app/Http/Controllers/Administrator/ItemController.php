<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Series;
use App\Models\Item;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Item::with('brand', 'category', 'series');

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%");
                });
            }

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->input('category_id'));
            }

            if ($request->filled('brand_id')) {
                $query->where('brand_id', $request->input('brand_id'));
            }

            if ($request->filled('series_id')) {
                $query->where('series_id', $request->input('series_id'));
            }

            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            $items = $query->paginate(50)->withQueryString();

            $categories = Category::orderBy('name', 'asc')->get();
            $brands = Brand::orderBy('name', 'asc')->get();
            $series = Series::orderBy('name', 'asc')->get();

            return view('administrator.items.index', compact('items', 'categories', 'brands', 'series'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add() {
        try {
            $categories = Category::all();
            $brands = Brand::all();
            $series = Series::all();
            return view('administrator.items.add', compact('categories', 'brands', 'series'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $categories = Category::all();
            $brands = Brand::all();
            $series = Series::all();
            $item = Item::where('uuid', $uuid)->first();
            return view('administrator.items.show', compact('item', 'categories', 'brands', 'series'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'name'   => 'required|string',
                'slug'   => 'required|string',
                'status' => 'required|string',
                'category_id' => 'required|exists:categories,id',
                'brand_id' => 'required|exists:brands,id',
                'series_id' => 'required|exists:series,id',
            ]);
            if(!Item::create($data)){
                return redirect()->back()->withErrors(['error' => 'Item not created!']);
            }
            return redirect()->back()->with('message', 'Item created successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'name'   => 'required',
                'slug'   => 'required',
                'status' => 'required',
                'uuid'   => 'required|exists:items,uuid',
                'category_id' => 'required|exists:categories,id',
                'brand_id' => 'required|exists:brands,id',
            ]);
            $item = Item::where('uuid', $data['uuid'])->first();
            if(!$item->update($data)){
                return redirect()->back()->withErrors(['error' => 'Record not updated!']);
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request) {
        try {
            $request->validate([
                'uuid' => 'required|exists:items,uuid',
            ]);
            $item = Item::where('uuid', $request->input('uuid'))->first();
            if(!$item->delete()){
                return redirect()->back()->withErrors(['error' => 'Record not deleted!']);
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $items = Item::onlyTrashed()->get();
            return view('administrator.items.trash', compact('items'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:items,uuid',
            ]);
            $item = Item::onlyTrashed()->where('uuid', $request->input('uuid'))->first();
            if(!$item->restore()){
                return redirect()->back()->with('error', 'Record not restored!');
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restoreAll(Request $request)
    {
        try {
            $items = Item::onlyTrashed()->get();
            foreach ($items as $item) {
                $item->restore();
            }
            return redirect()->back()->with('message', 'Records restored successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function import() {
        try {
            return view('administrator.items.import');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function importSave(Request $request) {
        try {
            $data = $request->all();
            $request->validate([
                'file' => 'required|mimes:csv,txt',
            ]);

            // Check if file exists
            if (!$request->hasFile('file')) {
                return false;
            }

            $csv = $request->file('file');
            $file = fopen($csv, "r");
            while(($itemArray = fgetcsv($file, 10000, ",")) !== FALSE) {
                $data['id']             = $itemArray[0];
                $data['series_id']      = $itemArray[1];
                $data['brand_id']       = $itemArray[2];
                $data['category_id']    = $itemArray[3];
                $data['name']           = $itemArray[4];
                $data['slug']           = strtolower(str_replace(' ', '-', $itemArray[4]));
                $data['featured_image'] = 'public/' . $itemArray[6];
                $data['created_at']     = $itemArray[11];
                $data['updated_at']     = $itemArray[12];
                if(!Item::create($data)){
                    echo "<br> Item not created!-" . $itemArray[0];
                }
            }
            fclose($file);

        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
