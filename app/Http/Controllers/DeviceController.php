<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        try{
            $brandId = Brand::where('slug', $slug)->first();
            if(!$brandId){
                abort(404);
            }
            $devices = Device::where('brand_id', $brandId->id)->get();
            return view('sell.devices.index', compact('devices'));
        }catch(Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
