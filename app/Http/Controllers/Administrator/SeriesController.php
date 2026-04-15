<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Series;
use App\Models\Brand;
use App\Models\Category;

class SeriesController extends Controller
{
    public function index()
    {
        try {
            $series = Series::all();
            return view('administrator.series.index', compact('series'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function add()
    {
        try {
            $brands = Brand::all();
            $categories = Category::all();
            return view('administrator.series.add', compact('brands', 'categories'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($uuid)
    {
        try {
            $brands = Brand::all();
            $categories = Category::all();
            $series = Series::where('uuid', $uuid)->first();
            return view('administrator.series.show', compact('series', 'brands', 'categories'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name'   => 'required|string',
                'slug'   => 'required|string',
                'status' => 'required|string',
            ]);
            if (!Series::create($data)) {
                return redirect()->back()->with('error', 'Series not created!');
            }
            return redirect()->back()->with('message', 'Series created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name'   => 'required',
                'slug'   => 'required',
                'status' => 'required',
                'uuid'   => 'required|exists:series,uuid',
            ]);
            $series = Series::where('uuid', $data['uuid'])->first();
            if (!$series->update($data)) {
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
                'uuid' => 'required|exists:series,uuid',
            ]);
            $series = Series::where('uuid', $request->input('uuid'))->first();
            if (!$series->delete()) {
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
            $series = Series::onlyTrashed()->get();
            return view('administrator.series.trash', compact('series'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:series,uuid',
            ]);
            $series = Series::onlyTrashed()->where('uuid', $request->input('uuid'))->first();
            if (!$series->restore()) {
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
            $series = Series::onlyTrashed()->get();
            foreach ($series as $item) {
                $item->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function import()
    {
        try {
            return view('administrator.series.import');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function importSave(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|mimes:csv,txt',
            ]);

            if (!$request->hasFile('file')) {
                return false;
            }

            $csv  = $request->file('file');
            $file = fopen($csv, "r");
            while (($row = fgetcsv($file, 10000, ",")) !== FALSE) {
                $data = [];
                $data['id']          = $row[0];
                $data['category_id'] = $row[1] ?? null;
                $data['brand_id']    = $row[2] ?? null;
                $data['name']        = $row[3];
                $data['slug']        = strtolower(str_replace(' ', '-', $row[3]));
                $data['created_at']  = $row[5] ?? now();
                $data['updated_at']  = $row[6] ?? now();
                if (!Series::create($data)) {
                    echo "<br> Series not created! - " . $row[0];
                }
            }
            fclose($file);
            return response()->json([
                'status'  => 'success',
                'message' => 'Series imported successfully!',
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back() ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }
}


