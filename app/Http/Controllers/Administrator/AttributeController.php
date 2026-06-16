<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attribute;
class AttributeController extends Controller
{
    public function index()
    {
        try {
            $attributes = Attribute::all();
            return view('administrator.attributes.index', compact('attributes'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function add()
    {
        try {
            return view('administrator.attributes.add');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($uuid)
    {
        try {
            $attribute = Attribute::where('uuid', $uuid)->first();
            return view('administrator.attributes.show', compact('attribute'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required|string',
            ]);
            if (!Attribute::create($data)) {
                return redirect()->back()->with('error', 'Attribute not created!');
            }
            return redirect()->back()->with('message', 'Attribute created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required|string',
                'uuid' => 'required|exists:attributes,uuid',
            ]);
            $attribute = Attribute::where('uuid', $data['uuid'])->first();
            if (!$attribute->update($data)) {
                return redirect()->back()->with('error', 'Record not updated!');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:attributes,uuid',
            ]);
            $attribute = Attribute::where('uuid', $request->input('uuid'))->first();
            if (!$attribute->delete()) {
                return redirect()->back()->with('error', 'Record not deleted!');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $attributes = Attribute::onlyTrashed()->get();
            return view('administrator.attributes.trash', compact('attributes'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:attributes,uuid',
            ]);
            $attribute = Attribute::onlyTrashed()->where('uuid', $request->input('uuid'))->first();
            if (!$attribute->restore()) {
                return redirect()->back()->with('error', 'Record not restored!');
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restoreAll(Request $request)
    {
        try {
            $attributes = Attribute::onlyTrashed()->get();
            foreach ($attributes as $item) {
                $item->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
