<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    //
    public function index()
    {
        try {

            $category = Category::all();
            $listCategory = Category::all();
            return view('administrator.categories.index',compact('category','listCategory'));

        } catch(\Illuminate\Database\QueryException $e){
            throw $e;
        }
    }

    public function show($uuid)
    {
        try {
            $category = Category::where('uuid',$uuid)->first();
            $listCategory = Category::all();
            return view('administrator.categories.show',compact('category','listCategory'));
        } catch(\Illuminate\Database\QueryException $e){
            var_dump($e->getMessage()); 
        }        
    }

    public function create(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'icon' => 'required|string',
                'name' => 'required|string',
                'slug' => 'required|string',
                'status' => 'required|string',
            ]);
            if(!Category::create($data)){
                return redirect()->back()->with('error', 'Category not created!');
            }
            return redirect()->back()->with('message', 'Category created successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required',
                'uuid' => 'required|exists:categories,uuid',
            ]);
            $category = Category::where('uuid',$data['uuid'])->first();
            if(!$category->update($data)){
                return redirect()->back()->with('error', 'Record not updated!');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    
    public function delete(Request $request) {
        try {
            $request->validate([
                'uuid' => 'required|exists:categories,uuid',
            ]);
            $category = Category::where('uuid',$request->input('uuid'))->first();
            if(!$category->delete()){
                return redirect()->back()->with('error', 'Record not deleted!');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function trash()
    {
        try {
            $category = Category::onlyTrashed()->get();
            return view('administrator.categories.trash',compact('category'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }        
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:categories,uuid',
            ]);
            $category = Category::where('uuid',$request->input('uuid'))->first();
            if(!$category->restore()){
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
            $category = Category::onlyTrashed()->get();
            foreach ($category as $key => $value) {
                $value->restore();
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
