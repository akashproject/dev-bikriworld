<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Item;
use App\Models\Product;
use App\Models\Configuration;
use App\Models\Variation;
use App\Models\Variant;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $products = Product::with('item')->paginate(50);
            return view('administrator.products.index', compact('products'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        try {
            $items = Item::select('id', 'name')->orderBy('name', 'asc')->get();
            return view('administrator.products.add', compact('items'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $product = Product::with(['item', 'variants'])->where('uuid', $uuid)->first();
            $items = Item::select('id', 'name')->orderBy('name', 'asc')->get();
            $configuration = Configuration::with('variations')->get();
            return view('administrator.products.show', compact('product', 'items', 'configuration'));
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
            if (!Product::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Product not created!']);
            }
            return redirect()->back()->with('message', 'Product created successfully!');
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
                'uuid' => 'required|exists:products,uuid',
            ]);
            $product = Product::where('uuid', $data['uuid'])->first();
            if (!$product->update($data)) {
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
                'uuid' => 'required|exists:products,uuid',
            ]);
            $product = Product::where('uuid', $request->input('uuid'))->first();
            if (!$product->delete()) {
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
            $products = Product::onlyTrashed()->get();
            return view('administrator.products.trash', compact('products'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:products,uuid',
            ]);
            $product = Product::onlyTrashed()->where('uuid', $request->input('uuid'))->first();
            if (!$product->restore()) {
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
            $products = Product::onlyTrashed()->get();
            foreach ($products as $product) {
                $product->restore();
            }
            return redirect()->back()->with('message', 'Records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getVariationsByConfigId(Request $request)
    {
        try {
            $variations = getVariationsByConfigId($request->config_id);
            return response()->json(['success' => true, 'variations' => $variations]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function saveProductVeriation(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:products,id',
                'price' => 'required|numeric|min:0',
                'quantity' => 'required|integer|min:0',
                'configuration_id' => 'required|array',
                'variation_id' => 'required|array',
            ]);

            $attributes = [];
            foreach ($request->configuration_id as $key => $configId) {
                if (empty($configId) || empty($request->variation_id[$key])) {
                    continue;
                }
                $config = Configuration::find($configId);
                $variation = Variation::find($request->variation_id[$key]);
                if ($config && $variation) {
                    $attributes[$config->name] = $variation->name;
                }
            }

            if (empty($attributes)) {
                return redirect()->back()->withErrors(['error' => 'Please select at least one valid configuration and variation.']);
            }

            // Sort attributes by key to ensure order consistency
            ksort($attributes);

            // Check if variant combination already exists for this product
            $existingVariants = Variant::where('product_id', $request->id)->get();
            foreach ($existingVariants as $existing) {
                $existingAttributes = $existing->attributes;
                if (is_array($existingAttributes)) {
                    ksort($existingAttributes);
                    if ($existingAttributes === $attributes) {
                        return redirect()->back()->withErrors(['error' => 'A variant with these attributes already exists for this product.']);
                    }
                }
            }

            // Save variant
            $variant = new Variant();
            $variant->product_id = $request->id;
            $variant->attributes = $attributes;
            $variant->price = $request->price;
            $variant->stock = $request->quantity;
            $variant->status = '1';
            $variant->save();

            return redirect()->back()->with('message', 'Product variant created successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function deleteProductVariant(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:variants,uuid',
            ]);
            $variant = Variant::where('uuid', $request->uuid)->first();
            if ($variant && $variant->delete()) {
                return redirect()->back()->with('message', 'Product variant deleted successfully.');
            }
            return redirect()->back()->withErrors(['error' => 'Variant could not be deleted.']);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function bulkUpdateVariants(Request $request)
    {
        try {
            $request->validate([
                'variants' => 'required|array',
                'variants.*.id' => 'required|exists:variants,id',
                'variants.*.price' => 'required|numeric|min:0',
                'variants.*.sale_price' => 'required|numeric|min:0',
                'variants.*.stock' => 'required|integer|min:0',
            ]);

            foreach ($request->variants as $variantData) {
                $variant = Variant::find($variantData['id']);
                if ($variant) {
                    $variant->update([
                        'price' => $variantData['price'],
                        'sale_price' => $variantData['sale_price'],
                        'stock' => $variantData['stock'],
                    ]);
                }
            }

            return redirect()->back()->with('message', 'All variants updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function generateProductVariants(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'configs' => 'required|array',
                'config_variations' => 'required|array',
            ]);

            $product = Product::findOrFail($request->product_id);

            // Build the input for cartesian product: we need configuration names and variation names
            $input = [];
            foreach ($request->configs as $configId) {
                if (empty($request->config_variations[$configId])) {
                    continue;
                }
                $config = Configuration::find($configId);
                if ($config) {
                    // Filter out any empty values
                    $variations = array_filter($request->config_variations[$configId]);
                    if (!empty($variations)) {
                        $input[$config->name] = $variations;
                    }
                }
            }

            if (empty($input)) {
                return redirect()->back()->withErrors(['error' => 'Please select at least one configuration and choose variation values.']);
            }

            // Generate Cartesian product
            $combinations = $this->cartesianProduct($input);

            $generatedCount = 0;
            $skippedCount = 0;

            // Get existing variants to check duplicates
            $existingVariants = Variant::where('product_id', $product->id)->get();
            $existingAttributesList = $existingVariants->map(function ($variant) {
                $attrs = $variant->attributes;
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

                // Create new Variant
                $variant = new Variant();
                $variant->product_id = $product->id;
                $variant->attributes = $combo;
                $variant->price = 0;
                $variant->stock = 0;
                $variant->status = '1';
                $variant->save();

                $generatedCount++;
            }

            $message = "{$generatedCount} variant(s) generated successfully.";
            if ($skippedCount > 0) {
                $message .= " ({$skippedCount} variant(s) already existed and were skipped)";
            }

            return redirect()->back()->with('message', $message);

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function deleteAllProductVariants(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
            ]);

            Variant::where('product_id', $request->product_id)->delete();

            return redirect()->back()->with('message', 'All product variants deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    private function cartesianProduct($input)
    {
        $result = [[]];
        foreach ($input as $key => $values) {
            $append = [];
            foreach ($result as $product) {
                foreach ($values as $value) {
                    $product[$key] = $value;
                    $append[] = $product;
                }
            }
            $result = $append;
        }
        return $result;
    }

}
