<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Item;
use App\Models\Device;
use App\Models\Configuration;
use App\Models\Variation;
use App\Models\DeviceVariant;

class DeviceController extends Controller
{
    //
    public function index()
    {
        try {
            $devices = Device::with('item')->paginate(50);
            return view('administrator.devices.index', compact('devices'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        try {
            $items = Item::select('id', 'name')->orderBy('name', 'asc')->get();
            return view('administrator.devices.add', compact('items'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $device = Device::with(['item', 'variants'])->where('uuid', $uuid)->first();
            $items = Item::select('id', 'name')->orderBy('name', 'asc')->get();
            $configuration = Configuration::with('variations')->get();
            return view('administrator.devices.show', compact('device', 'items', 'configuration'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'item_id' => 'required|exists:items,id',
                'title' => 'required|string',
                'slug' => 'required|string',
                'status' => 'required|string',
            ]);
            if (!Device::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Device not created!']);
            }
            return redirect()->back()->with('message', 'Device created successfully!');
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
                'uuid' => 'required|exists:devices,uuid',
            ]);
            $device = Device::where('uuid', $data['uuid'])->first();
            if (!$device->update($data)) {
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
                'uuid' => 'required|exists:devices,uuid',
            ]);
            $device = Device::where('uuid', $request->input('uuid'))->first();
            if (!$device->delete()) {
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
            $devices = Device::onlyTrashed()->get();
            return view('administrator.devices.trash', compact('devices'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:devices,uuid',
            ]);
            $device = Device::onlyTrashed()->where('uuid', $request->input('uuid'))->first();
            if (!$device->restore()) {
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
            $devices = Device::onlyTrashed()->get();
            foreach ($devices as $device) {
                $device->restore();
            }
            return redirect()->back()->with('message', 'Records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

}
