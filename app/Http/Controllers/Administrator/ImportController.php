<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attribute;
use App\Models\Variation;
use App\Models\Item;
use App\Models\Device;
use App\Models\Configuration;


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

    public function importDeviceSave(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'file' => 'required|mimes:csv,txt',
            ]);

            if (!$request->hasFile('file')) {
                return false;
            }

            $csv = $request->file('file');
            $file = fopen($csv, "r");
            while(($row = fgetcsv($file, 10000, ",")) !== FALSE) {
                $item = Item::select('id')->where('slug',strtolower(str_replace(' ', '-', $row[4])))->first();
                if($item == null) { 
                    echo "*".strtolower(str_replace(' ', '-', $row[4]))."*";
                    exit; 
                }
                $device = Device::select("id")->where("item_id", $item->id)->first();
                if($device){
                    echo "<br> Device already exists!-" . $device->id;
                    continue;
                }
                
                // exit;
                // Create Device
                $deviceData = [
                    'item_id' => $item->id,
                    'title' => "Sell Old ".$row[4],
                    'slug'=> $row[5],
                    'excerpt' => '<p>'.$row[4].'</p>',
                    'description' => '<p>'.$row[4].'</p>',
                    'max_price' => ($row[9] != "NULL")?$row[9]:500,
                    'meta_title' => "Sell Old ".$row[4],
                    'meta_description' => "Sell Old ".$row[4],            
                ];
                if(!$device = Device::create($deviceData)){
                    echo "<br> Device not created!-" . $row[0];
                    exit;
                }
                
                if($row['7'] != "NULL"){
                    foreach (json_decode($row[7],true) as $key => $value) {
                            
                        if(count(array_filter($value)) > 0) {
                            $attributes = [];
                            if(!empty($value['ram'])){
                                $ramProceceer = explode(" | ", $value['ram']);
                                $processor = $ramProceceer[0];
                                $processor = preg_replace(
                                    '/\b(i[3579])\s*GEN\b/i',
                                    'Intel Core $1',
                                    $processor
                                );
                                $variation = Variation::select('id')->where('name',$processor)->first();
                                if (!$variation) {
                                   echo "processor v -".$processor;
                                   $processorData = [
                                        'attribute_id' => 3,
                                        'name' => $processor
                                    ];
                                    // if(!Variation::create($ramData)){
                                    //     echo "<br> Variation not created!-" . $key;
                                    // }
                                }
                                $attributes['Processer'] = $processor;
                                
                                $ram = $ramProceceer[1];
                                $attributes['Ram'] = $ram;
                                $ramData = [
                                    'attribute_id' => 4,
                                    'name' => $ram
                                ];
                                $variation = Variation::select('id')->where('name',$ram)->first();
                                if (!$variation) {
                                   echo "ram v -".$ram;
                                    // if(!Variation::create($ramData)){
                                    //     echo "<br> Variation not created!-" . $key;
                                    // }
                                }
                                $processorData = [
                                    'attribute_id' => 3,
                                    'name' => $processor
                                ];
                                //print_r($processorData);
                                //print_r($ramData);
                            }
                            
                            if(!empty($value['storage'])){
                                $attributes['Storage'] = $value['storage'];
                                // $storageData = [
                                //     'attribute_id' => 10,
                                //     'name' => $value['storage']
                                // ];
                                //$variation = Variation::select('id')->where('name',$storageData['name'])->first();
                                //if (!$variation) {
                                 //   echo "storage v -".$value['storage'];
                                //     if(!Variation::create($storageData)){
                                //         echo "<br> Variation not created!-" . $key;
                                //     }
                                //}
                            }
                            // print_r($attributes);
                            // echo $value['price'];
                            $configuration = new Configuration();
                            $configuration->device_id = $device->id;
                            $configuration->attributes = $attributes;
                            $configuration->price = (!empty($value['price']))?$value['price']:$row[9];
                            $configuration->status = '1';
                            $configuration->save();
                            //dd($value);
                        }
                    }
                }
            }
            fclose($file);
            return response()->json([
                'status'  => 'success',
                'message' => 'Device imported successfully!',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
