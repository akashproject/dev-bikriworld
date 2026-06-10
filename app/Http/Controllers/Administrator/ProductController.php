<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Item;
use App\Models\Product;
use App\Models\Configuration;
use App\Models\Variation;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $products = Product::with('item')->paginate(50);
            return view('administrator.products.index', compact('products'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add() {
        try {
            $items = Item::select('id', 'name')->orderBy('name', 'asc')->get();
            return view('administrator.products.add', compact('items'));
        } catch(\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $product = Product::with('item')->where('uuid', $uuid)->first();
            $items = Item::select('id', 'name')->orderBy('name', 'asc')->get();
            $configuration = Configuration::all();
            return view('administrator.products.show', compact('product', 'items', 'configuration'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'item_id'   => 'required|exists:items,id',
                'title'   => 'required|string',
                'slug'   => 'required|string',
                'status' => 'required|string',
            ]);
            if(!Product::create($data)){
                return redirect()->back()->withErrors(['error' => 'Product not created!']);
            }
            return redirect()->back()->with('message', 'Product created successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'item_id'   => 'required|exists:items,id',
                'title'   => 'required|string',
                'slug'   => 'required|string',
                'status' => 'required|string',
                'uuid'   => 'required|exists:products,uuid',
            ]);
            $product = Product::where('uuid', $data['uuid'])->first();
            if(!$product->update($data)){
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
                'uuid' => 'required|exists:products,uuid',
            ]);
            $product = Product::where('uuid', $request->input('uuid'))->first();
            if(!$product->delete()){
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
            $products = Product::onlyTrashed()->get();
            return view('administrator.products.trash', compact('products'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:products,uuid',
            ]);
            $product = Product::onlyTrashed()->where('uuid', $request->input('uuid'))->first();
            if(!$product->restore()){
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
            $products = Product::onlyTrashed()->get();
            foreach ($products as $product) {
                $product->restore();
            }
            return redirect()->back()->with('message', 'Records restored successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getVariationsByConfigId(Request $request){
        try {
            $variations = getVariationsByConfigId($request->config_id);
            return response()->json(['success' => true, 'variations' => $variations]);
        } catch(\Illuminate\Database\QueryException $e){
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function saveProductVeriation(Request $request) {
        try {
            dd($request->all());
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

}
