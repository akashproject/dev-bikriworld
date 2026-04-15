<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $products = Product::with('brand', 'category')->paginate(50);
            return view('administrator.products.index', compact('products'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add() {
        try {
            $categories = Category::all();
            $brands = Brand::all();
            return view('administrator.products.add', compact('categories', 'brands'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $categories = Category::all();
            $brands = Brand::all();
            $product = Product::where('uuid', $uuid)->first();
            return view('administrator.products.show', compact('product', 'categories', 'brands'));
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
                'name'   => 'required',
                'slug'   => 'required',
                'status' => 'required',
                'uuid'   => 'required|exists:products,uuid',
                'category_id' => 'required|exists:categories,id',
                'brand_id' => 'required|exists:brands,id',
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

    public function import() {
        try {
            return view('administrator.products.import');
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
            while(($productArray = fgetcsv($file, 10000, ",")) !== FALSE) {
                $data['id']             = $productArray[0];
                $data['brand_id']       = $productArray[2];
                $data['category_id']    = $productArray[3];
                $data['name']           = $productArray[4];
                $data['slug']           = strtolower(str_replace(' ', '-', $productArray[4]));
                $data['featured_image'] = 'public/' . $productArray[6];
                $data['created_at']     = $productArray[11];
                $data['updated_at']     = $productArray[12];
                if(!Product::create($data)){
                    echo "<br> Product not created!-" . $productArray[0];
                }
            }
            fclose($file);

        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
