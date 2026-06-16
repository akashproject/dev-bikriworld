<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Variation;
use App\Models\Attribute;

class VariationController extends Controller
{
    public function index()
    {
        try {
            $variations = Variation::with('attribute')->get();
            return view('administrator.variations.index', compact('variations'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        try {
            $attributes = Attribute::all();
            return view('administrator.variations.add', compact('attributes'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $attributes = Attribute::all();
            $variation = Variation::where('uuid', $uuid)->first();
            return view('administrator.variations.show', compact('variation', 'attributes'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required|string',
                'attribute_id' => 'required|exists:attributes,id',
            ]);
            if (!Variation::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Variation not created!']);
            }
            return redirect()->back()->with('message', 'Variation created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required|string',
                'attribute_id' => 'required|exists:attributes,id',
                'uuid' => 'required|exists:variations,uuid',
            ]);
            $variation = Variation::where('uuid', $data['uuid'])->first();
            if (!$variation->update($data)) {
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
                'uuid' => 'required|exists:variations,uuid',
            ]);
            $variation = Variation::where('uuid', $request->input('uuid'))->first();
            if (!$variation->delete()) {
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
            $variations = Variation::onlyTrashed()->with('attribute')->get();
            return view('administrator.variations.trash', compact('variations'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:variations,uuid',
            ]);
            $variation = Variation::onlyTrashed()->where('uuid', $request->input('uuid'))->first();
            if (!$variation->restore()) {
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
            $variations = Variation::onlyTrashed()->get();
            foreach ($variations as $item) {
                $item->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

}
