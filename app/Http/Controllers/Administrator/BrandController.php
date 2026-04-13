<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Category;

class BrandController extends Controller
{
    public function index()
    {
        try {
            $brands = Brand::all();
            return view('administrator.brands.index',compact('brands'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function add() {
        try {
            $categories = Category::all();
            return view('administrator.brands.add',compact('categories'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
        
    }

    public function show($uuid)
    {
        try {
            $categories = Category::all();
            $brand = Brand::where('uuid',$uuid)->first();
            return view('administrator.brands.show',compact('brand','categories'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }        
    }

    public function create(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'name' => 'required|string',
                'slug' => 'required|string',
                'status' => 'required|string',
            ]);
            if(!Brand::create($data)){
                return redirect()->back()->with('error', 'Brand not created!');
            }
            return redirect()->back()->with('message', 'Brand created successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required',
                'uuid' => 'required|exists:brands,uuid',
            ]);
            $brand = Brand::where('uuid',$data['uuid'])->first();
            if(!$brand->update($data)){
                return redirect()->back()->with('error', 'Record not updated!');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete(Request $request) {
        try {
            $request->validate([
                'uuid' => 'required|exists:brands,uuid',
            ]);
            $brand = Brand::where('uuid',$request->input('uuid'))->first();
            if(!$brand->delete()){
                return redirect()->back()->with('error', 'Record not deleted!');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $brand = Brand::onlyTrashed()->get();
            return view('administrator.brands.trash',compact('brand'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }        
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:brands,uuid',
            ]);
            $brand = Brand::where('uuid',$request->input('uuid'))->first();
            if(!$brand->restore()){
                return redirect()->back()->with('error', 'Record not restored!');
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restoreAll(Request $request)
    {
        try {
            $brand = Brand::onlyTrashed()->get();
            foreach ($brand as $key => $value) {
                $value->restore();
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
