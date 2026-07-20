<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
    //
    public function index()
    {
        try {
            $pages = Page::all();
            return view('administrator.pages.index',compact('pages'));

        } catch(\Illuminate\Database\QueryException $e){
            //throw $th;
        }        
    }

    public function add() {
        try {
            return view('administrator.pages.add');
        } catch(\Illuminate\Database\QueryException $e){
            //throw $th;
        }
        
    }

    public function show($id)
    {
        try {
            $page = Page::findorFail($id);
            return view('administrator.pages.show',compact('page'));
        } catch(\Illuminate\Database\QueryException $e){
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'name' => 'required|string',
                'slug' => 'required|string',
                'status' => 'required|string',
            ]);
            if (!Page::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Page not created!']);
            }
            return redirect()->back()->with('message', 'Page created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'item_id' => 'required|exists:items,id',
                'title' => 'required|string',
                'slug' => 'required|string',
                'status' => 'required|string',
                'uuid' => 'required|exists:pages,uuid',
            ]);
            $page = Page::where('uuid', $data['uuid'])->first();
            if (!$page->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Record not updated!']);
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:pages,uuid',
            ]);
            $page = Page::where('uuid', $request->input('uuid'))->first();
            if (!$page->delete()) {
                return redirect()->back()->withErrors(['error' => 'Record not deleted!']);
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $pages = Page::onlyTrashed()->get();
            return view('administrator.pages.trash', compact('pages'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:pages,uuid',
            ]);
            $page = Page::onlyTrashed()->where('uuid', $request->input('uuid'))->first();
            if (!$page->restore()) {
                return redirect()->back()->with('error', 'Record not restored!');
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restoreAll(Request $request)
    {
        try {
            $pages = Product::onlyTrashed()->get();
            foreach ($pages as $page) {
                $page->restore();
            }
            return redirect()->back()->with('message', 'Records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
