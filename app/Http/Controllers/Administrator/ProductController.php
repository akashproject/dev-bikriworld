<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Item;
use App\Models\Product;
use App\Models\Attribute;
use App\Models\Variation;
use App\Models\Variant;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Product::with('item.category');

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%")
                      ->orWhereHas('item', function ($iq) use ($search) {
                          $iq->where('name', 'like', "%{$search}%");
                      });
                });
            }

            if ($request->filled('category_id')) {
                $categoryId = $request->input('category_id');
                $query->whereHas('item', function ($iq) use ($categoryId) {
                    $iq->where('category_id', $categoryId);
                });
            }

            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            $products = $query->paginate(50)->withQueryString();
            $categories = Category::orderBy('name', 'asc')->get();

            return view('administrator.products.index', compact('products', 'categories'));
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
            $attributes = Attribute::with('variations')->get();
            return view('administrator.products.show', compact('product', 'items', 'attributes'));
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

    public function getVariationsByAttributeId(Request $request)
    {
        try {
            $variations = getVariationsByAttributeId($request->config_id);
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
                'attribute_id' => 'required|array',
                'variation_id' => 'required|array',
            ]);

            $attributes = [];
            foreach ($request->attribute_id as $key => $configId) {
                if (empty($configId) || empty($request->variation_id[$key])) {
                    continue;
                }
                $config = Attribute::find($configId);
                $variation = Variation::find($request->variation_id[$key]);
                if ($config && $variation) {
                    $attributes[$config->name] = $variation->name;
                }
            }

            if (empty($attributes)) {
                return redirect()->back()->withErrors(['error' => 'Please select at least one valid attribute and variation.']);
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
            if ($variant) {
                // Delete files from storage
                if ($variant->featured_image && file_exists(public_path($variant->featured_image))) {
                    @unlink(public_path($variant->featured_image));
                }
                if ($variant->video && file_exists(public_path($variant->video))) {
                    @unlink(public_path($variant->video));
                }

                if ($variant->delete()) {
                    return redirect()->back()->with('message', 'Product variant deleted successfully.');
                }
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
                'variants.*.featured_image' => 'nullable|image',
                'variants.*.video' => 'nullable|file',
                'variants.*.clear_image' => 'nullable',
                'variants.*.clear_video' => 'nullable',
            ]);

            foreach ($request->variants as $variantId => $variantData) {
                $variant = Variant::with('product')->find($variantId);
                if ($variant) {
                    $updateData = [
                        'price' => $variantData['price'],
                        'sale_price' => $variantData['sale_price'],
                        'stock' => $variantData['stock'],
                    ];

                    // Eagerly resolve paths
                    $productId = $variant->product_id;
                    $itemId = $variant->product->item_id ?? 'default';
                    $folderName = "{$itemId}_{$productId}";
                    $destinationPath = public_path("product/{$folderName}");

                    // Handle clearing/deletion of existing files
                    if (!empty($variantData['clear_image'])) {
                        if ($variant->featured_image && file_exists(public_path($variant->featured_image))) {
                            @unlink(public_path($variant->featured_image));
                        }
                        $updateData['featured_image'] = null;
                    }

                    if (!empty($variantData['clear_video'])) {
                        if ($variant->video && file_exists(public_path($variant->video))) {
                            @unlink(public_path($variant->video));
                        }
                        $updateData['video'] = null;
                    }

                    // Handle file uploads if present
                    if ($request->hasFile("variants.{$variantId}.featured_image")) {
                        // Create directory if it doesn't exist
                        if (!file_exists($destinationPath)) {
                            mkdir($destinationPath, 0755, true);
                        }

                        // Delete old file
                        if ($variant->featured_image && file_exists(public_path($variant->featured_image))) {
                            @unlink(public_path($variant->featured_image));
                        }

                        $file = $request->file("variants.{$variantId}.featured_image");
                        $extension = $file->getClientOriginalExtension();
                        $fileName = "{$variant->sku}_image_" . time() . ".{$extension}";
                        $file->move($destinationPath, $fileName);

                        $updateData['featured_image'] = "public/product/{$folderName}/{$fileName}";
                    }

                    if ($request->hasFile("variants.{$variantId}.video")) {
                        // Create directory if it doesn't exist
                        if (!file_exists($destinationPath)) {
                            mkdir($destinationPath, 0755, true);
                        }

                        // Delete old file
                        if ($variant->video && file_exists(public_path($variant->video))) {
                            @unlink(public_path($variant->video));
                        }

                        $file = $request->file("variants.{$variantId}.video");
                        $extension = $file->getClientOriginalExtension();
                        $fileName = "{$variant->sku}_video_" . time() . ".{$extension}";
                        $file->move($destinationPath, $fileName);

                        $updateData['video'] = "public/product/{$folderName}/{$fileName}";
                    }

                    $variant->update($updateData);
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
                'attributes' => 'required|array',
                'attribute_variations' => 'required|array',
            ]);
            $data = $request->all();

            $product = Product::findOrFail($request->product_id);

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
                $variant->price = $product->mrp;
                $variant->sale_price = 0;
                $variant->sale_price = 0;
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

            $variants = Variant::where('product_id', $request->product_id)->get();
            foreach ($variants as $variant) {
                if ($variant->featured_image && file_exists(public_path($variant->featured_image))) {
                    @unlink(public_path($variant->featured_image));
                }
                if ($variant->video && file_exists(public_path($variant->video))) {
                    @unlink(public_path($variant->video));
                }
                $variant->delete();
            }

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
