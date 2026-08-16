<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Device;
use App\Models\Configuration;
use Illuminate\Support\Facades\Cookie;

class DeviceController extends Controller
{
    public function index($slug)
    {
        try{
            $device = json_decode(Cookie::get('device'), true) ?? [];
            $brandId = Brand::where('slug', $slug)->first();
            if(!$brandId){
                abort(404);
            }
            $devicesQuery = Device::where('status', '1')->whereHas('item.brand', function ($query) use ($slug) {
                $query->where('slug', $slug);
            });

            if (!empty($device['category_id'])) {
                $devicesQuery->whereHas('item', function ($query) use ($device) {
                    $query->where('category_id', $device['category_id']);
                });
            }

            $devices = $devicesQuery->get();
            return view('sell.devices.index', compact('devices'));
        }catch(\Exception $e){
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
        }catch(\Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function setDeviceConfiguration(Request $request) {
        try{
            $device = json_decode(Cookie::get('device'), true) ?? [];
            $device['configuration'] = Configuration::where('id', $request->configuration_id)->first();
            $device['device'] = Device::where('id', $request->device_id)->first();
            Cookie::queue('device', json_encode($device), 600000);
            return response()->json(['success' => true, 'data' => $device]);
        }catch(\Exception $e){
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
