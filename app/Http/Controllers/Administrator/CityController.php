<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;

class CityController extends Controller
{
    //
    public function import()
    {
        try {
            return view('administrator.cities.import');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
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
                $data['name']        = $row[1];
                $data['slug']        = strtolower(str_replace(' ', '-', $row[1]));
                $data['status']      = $row[2];
                if (!City::create($data)) {
                    echo "<br> City not created! - " . $row[0];
                }
            }
            fclose($file);
            return response()->json([
                'status'  => 'success',
                'message' => 'City imported successfully!',
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
