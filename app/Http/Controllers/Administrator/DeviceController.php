<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Item;
use App\Models\Device;
use App\Models\Attribute;
use App\Models\Variation;
use App\Models\DeviceVariant;
use App\Models\Configuration;

class DeviceController extends Controller
{
    //
    public function index(Request $request)
    {
        try {
            $query = Device::with('item.category');

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%")
                      ->orWhereHas('item', function($iq) use ($search) {
                          $iq->where('name', 'like', "%{$search}%");
                      });
                });
            }

            if ($request->filled('category_id')) {
                $categoryId = $request->input('category_id');
                $query->whereHas('item', function($iq) use ($categoryId) {
                    $iq->where('category_id', $categoryId);
                });
            }

            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            $devices = $query->paginate(50)->withQueryString();
            $categories = Category::orderBy('name', 'asc')->get();

            return view('administrator.devices.index', compact('devices', 'categories'));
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
            $device = Device::with(['item', 'configurations'])->where('uuid', $uuid)->first();
            $items = Item::select('id', 'name')->orderBy('name', 'asc')->get();
            $attributes = Attribute::with('variations')->paginate(20);
            return view('administrator.devices.show', compact('device', 'items', 'attributes'));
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

    public function getVariationsByAttributeId(Request $request)
    {
        try {
            $variations = getVariationsByAttributeId($request->attribute_id);
            return response()->json(['success' => true, 'variations' => $variations]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function generateDeviceConfigurations(Request $request)
    {
        try {
            $request->validate([
                'device_id' => 'required|exists:devices,id',
                'attributes' => 'required|array',
                'attribute_variations' => 'required|array',
            ]);

            $device = Device::findOrFail($request->device_id);

            // Build the input for cartesian product: we need attribute names and variation names
            $input = [];
            foreach ($request->input('attributes') as $attributeId) {
                if (empty($request->attribute_variations[$attributeId])) {
                    continue;
                }
                $attribute = Attribute::find($attributeId);
                if ($attribute) {
                    // Filter out any empty values
                    $variations = array_filter($request->attribute_variations[$attributeId]);
                    if (!empty($variations)) {
                        $input[$attribute->name] = $variations;
                    }
                }
            }

            if (empty($input)) {
                return redirect()->back()->withErrors(['error' => 'Please select at least one attribute and choose variation values.']);
            }

            // Generate Cartesian product
            
            $combinations = $this->cartesianProduct($input);

            $generatedCount = 0;
            $skippedCount = 0;

            // Get existing configurations to check duplicates
            $existingConfigurations = Configuration::where('device_id', $device->id)->get();
            $existingAttributesList = $existingConfigurations->map(function ($config) {
                $attrs = $config->attributes;
                if (is_array($attrs)) {
                    ksort($attrs);
                    return json_encode($attrs);
                }
                return null;
            })->filter()->toArray();

            foreach ($combinations as $combo) {
                // Sort keys to ensure order consistency
                ksort($combo);
                $comboJson = json_encode($combo);

                if (in_array($comboJson, $existingAttributesList)) {
                    $skippedCount++;
                    continue;
                }
                // Create new Configuration
                $configuration = new Configuration();
                $configuration->device_id = $device->id;
                $configuration->attributes = $combo;
                $configuration->price = $device->max_price;
                $configuration->status = '1';
                $configuration->save();

                $generatedCount++;
            }

            $message = "{$generatedCount} configuration(s) generated successfully.";
            if ($skippedCount > 0) {
                $message .= " ({$skippedCount} configuration(s) already existed and were skipped)";
            }

            return redirect()->back()->with('message', $message);

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function deleteAllDeviceConfigurations(Request $request)
    {
        try {
            $request->validate([
                'device_id' => 'required|exists:devices,id',
            ]);

            $configurations = Configuration::where('device_id', $request->device_id)->get();
            foreach ($configurations as $configuration) {
                $configuration->delete();
            }

            return redirect()->back()->with('message', 'All device configurations deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function deleteDeviceConfiguration(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:configurations,uuid',
            ]);
            $configuration = Configuration::where('uuid', $request->uuid)->first();
            if ($configuration) {
                if ($configuration->delete()) {
                    return redirect()->back()->with('message', 'Device configuration deleted successfully.');
                }
            }
            return redirect()->back()->withErrors(['error' => 'Configuration could not be deleted.']);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function bulkUpdateConfigurations(Request $request)
    {
        try {
            $request->validate([
                'configurations' => 'required|array',
                'configurations.*.id' => 'required|exists:configurations,id',
                'configurations.*.price' => 'required|integer|min:0',
            ]);

            foreach ($request->configurations as $configId => $configData) {
                $config = Configuration::find($configId);
                if ($config) {
                    $config->update([
                        'price' => $configData['price']
                    ]);
                }
            }

            return redirect()->back()->with('message', 'All configurations updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    private function cartesianProduct($input)
    {
        $result = [[]];
        foreach ($input as $key => $values) {
            $append = [];
            foreach ($result as $device) {
                foreach ($values as $value) {
                    $device[$key] = $value;
                    $append[] = $device;
                }
            }
            $result = $append;
        }
        return $result;
    }

}
