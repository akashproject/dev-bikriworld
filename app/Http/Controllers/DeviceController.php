<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Device;
use App\Models\Configuration;

class DeviceController extends Controller
{
    public function index($slug)
    {
        try{
            $brandId = Brand::where('slug', $slug)->first();
            if(!$brandId){
                abort(404);
            }
            $devices = Device::where('status', '1')->whereHas('item.brand', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })->get();
            return view('sell.devices.index', compact('devices'));
        }catch(Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($slug) {
        try{
            $contentMain = Device::where('slug', $slug)->first();
            if(!$contentMain){
                abort(404);
            }
            return view('sell.devices.show', compact('contentMain'));
        }catch( Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
