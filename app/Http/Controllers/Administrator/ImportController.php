<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attribute;
use App\Models\Variation;

class ImportController extends Controller
{
    //
    public function import($action)
    {
        try {
            return view('administrator.import.import', compact('action'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function importAttributeSave(Request $request)
    {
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
            while(($row = fgetcsv($file, 10000, ",")) !== FALSE) {
                $data['name'] = ucwords(strtolower($row[2]));
                if(!Attribute::create($data)){
                    echo "<br> Attribute not created!-" . $row[2];
                }
            }
            fclose($file);
            return response()->json([
                'status'  => 'success',
                'message' => 'Attribute imported successfully!',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function importVariationSave(Request $request)
    {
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
            while(($row = fgetcsv($file, 10000, ",")) !== FALSE) {
                
                $attribute_id = Attribute::where('name', $row[2])->first()->id;
                $variationData['attribute_id'] = $attribute_id;
                $variationData['name'] = ucwords(strtolower($row[3]));
                if(!Variation::create($variationData)){
                    echo "<br> Variation not created!-" . $row[3];
                }
            }
            fclose($file);
            return response()->json([
                'status'  => 'success',
                'message' => 'Variation imported successfully!',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
