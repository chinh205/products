<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Product;
use App\Models\Admin\Category;
use App\Models\Admin\ProductVariant;
use App\Models\Admin\Attribute;
use App\Models\Admin\AttributeValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with(['variants', 'categories'])->orderBy('created_at', 'desc')->get();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $attributes = Attribute::with('attributeValues')->where('is_active', 1)->get();
        return view('admin.products.create', compact('attributes', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'type' => 'required|in:simple,variable,digital',
            'sku' => 'nullable|string|max:255|unique:products,sku',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'thumbnail' => 'required|image',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'sale_price_start_at' => 'nullable|date',
            'sale_price_end_at' => 'nullable|date|after_or_equal:sale_price_start_at',
            'is_sale' => 'boolean',
            'is_featured' => 'boolean',
            'is_trending' => 'boolean',
            'is_active' => 'boolean',
            'variants' => 'nullable|array',
            'variants.*.attribute_id' => 'nullable|exists:attributes,id',
            'variants.*.attribute_value_id' => 'nullable|exists:attribute_values,id',
            'variants.*.price' => 'nullable|numeric',
            'variants.*.sku' => 'nullable|string|max:255',
            'variants.*.thumbnail' => 'nullable|image',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        // Xử lý checkbox
        $data['is_sale'] = $request->has('is_sale');
        $data['is_featured'] = $request->has('is_featured');
        $data['is_trending'] = $request->has('is_trending');
        $data['is_active'] = $request->has('is_active');

        // Xử lý slug không trùng
        $baseSlug = $data['slug'] ?? Str::slug($data['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $data['slug'] = $slug;

        // Xử lý SKU nếu không nhập
        $data['sku'] = $data['sku'] ?? strtoupper(Str::random(8));

        // Upload ảnh chính
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('uploads/products', 'public');
        }

        // Tạo sản phẩm
        $product = Product::create($data);

        // Gán danh mục
        $product->categories()->sync($request->categories);

        // Xử lý ảnh chi tiết nếu có
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads/product_galleries', 'public');

                $product->galleries()->create([
                    'image' => $path
                ]);
            }
        }

        // Xử lý biến thể nếu có
        if ($request->has('variants')) {
            foreach ($request->variants as $variantData) {
                $variant = new ProductVariant([
                    'price' => $variantData['price'] ?? $data['price'],
                    'sku' => $variantData['sku'] ?? strtoupper(Str::random(8)),
                ]);

                // Upload ảnh biến thể nếu có
                if (isset($variantData['thumbnail']) && $variantData['thumbnail'] instanceof \Illuminate\Http\UploadedFile && $variantData['thumbnail']->isValid()) {
                    $variant->thumbnail = $variantData['thumbnail']->store('uploads/variants', 'public');
                } else {
                    $variant->thumbnail = $product->thumbnail;
                }

                $product->variants()->save($variant);

                if (isset($variantData['attribute_value_id'])) {
                    $variant->attributeValues()->attach($variantData['attribute_value_id']);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Thêm sản phẩm thành công.');
    }


    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load(['variants.attributeValues', 'categories']);
        $colors = AttributeValue::whereHas('attribute', function ($q) {
            $q->where('slug', 'color');
        })->get();

        $sizes = AttributeValue::whereHas('attribute', function ($q) {
            $q->where('slug', 'size');
        })->get();

        return view('admin.products.edit', compact('product', 'colors', 'sizes', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'brand_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'type' => 'required|in:simple,variable,digital',
            'sku' => 'nullable|string|max:255|unique:products,sku,' . $product->id,
            'short_description' => 'required|string',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'sale_price_start_at' => 'nullable|date',
            'sale_price_end_at' => 'nullable|date|after_or_equal:sale_price_start_at',
            'is_sale' => 'boolean',
            'is_featured' => 'boolean',
            'is_trending' => 'boolean',
            'is_active' => 'boolean',
            'variants' => 'nullable|array',
            'variants.*.price' => 'nullable|numeric',
            'variants.*.sku' => 'nullable|string|max:255',
            'variants.*.thumbnail' => 'nullable|image',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        // Xử lý checkbox
        $data['is_sale'] = $request->has('is_sale');
        $data['is_featured'] = $request->has('is_featured');
        $data['is_trending'] = $request->has('is_trending');
        $data['is_active'] = $request->has('is_active');

        // Xử lý slug không trùng
        $baseSlug = $data['slug'] ?? Str::slug($data['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $data['slug'] = $slug;

        // Xử lý SKU nếu không nhập
        $data['sku'] = $data['sku'] ?? $product->sku ?? strtoupper(Str::random(8));

        // Upload ảnh chính nếu có
        if ($request->hasFile('thumbnail')) {
            if ($product->thumbnail) {
                Storage::disk('public')->delete($product->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('uploads/products', 'public');
        }

        // Cập nhật sản phẩm
        $product->update($data);

        // Gán lại danh mục
        $product->categories()->sync($request->categories);

        // Xóa ảnh chi tiết được chọn
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $galleryId) {
                $gallery = $product->galleries()->find($galleryId);
                if ($gallery && $gallery->image) {
                    Storage::disk('public')->delete($gallery->image);
                    $gallery->delete();
                }
            }
        }

        // Thêm ảnh chi tiết mới nếu có
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads/product_galleries', 'public');

                $product->galleries()->create([
                    'image' => $path
                ]);
            }
        }

        // Xử lý biến thể nếu có
        if ($request->has('variants')) {
            $existingVariantIds = [];

            foreach ($request->variants as $variantData) {
                if (isset($variantData['id'])) {
                    $variant = ProductVariant::find($variantData['id']);
                    $variant->update([
                        'price' => $variantData['price'] ?? $variant->price,
                        'sku' => $variantData['sku'] ?? $variant->sku ?? strtoupper(Str::random(8)),
                    ]);

                    if (isset($variantData['thumbnail']) && $variantData['thumbnail'] instanceof \Illuminate\Http\UploadedFile && $variantData['thumbnail']->isValid()) {
                        if ($variant->thumbnail) {
                            Storage::disk('public')->delete($variant->thumbnail);
                        }
                        $variant->thumbnail = $variantData['thumbnail']->store('uploads/variants', 'public');
                        $variant->save();
                    }

                    if (isset($variantData['attribute_value_id'])) {
                        $variant->attributeValues()->sync($variantData['attribute_value_id']);
                    }

                    $existingVariantIds[] = $variantData['id'];
                } else {
                    $variant = new ProductVariant([
                        'sku' => $variantData['sku'] ?? strtoupper(Str::random(8)),
                        'price' => $variantData['price'] ?? $product->price,
                    ]);

                    if (isset($variantData['thumbnail']) && $variantData['thumbnail'] instanceof \Illuminate\Http\UploadedFile && $variantData['thumbnail']->isValid()) {
                        $variant->thumbnail = $variantData['thumbnail']->store('uploads/variants', 'public');
                    } else {
                        $variant->thumbnail = $product->thumbnail;
                    }

                    $product->variants()->save($variant);

                    if (isset($variantData['attribute_value_id'])) {
                        $variant->attributeValues()->attach($variantData['attribute_value_id']);
                    }

                    $existingVariantIds[] = $variant->id;
                }
            }

            // Xóa các biến thể không còn tồn tại
            $product->variants()->whereNotIn('id', $existingVariantIds)->delete();
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }


    public function show(Product $product)
    {
        $product->load(['variants.attributeValues.attribute', 'galleries']);
        return view('admin.products.show', compact('product'));
    }

    public function destroy(Product $product)
    {
        if ($product->thumbnail) {
            Storage::disk('public')->delete($product->thumbnail);
        }

        foreach ($product->variants as $variant) {
            if ($variant->thumbnail && $variant->thumbnail != $product->thumbnail) {
                Storage::disk('public')->delete($variant->thumbnail);
            }
        }

        // Xóa ảnh chi tiết
        foreach ($product->galleries as $gallery) {
            if ($gallery->image) {
                Storage::disk('public')->delete($gallery->image);
            }
        }

        $product->galleries()->delete();
        $product->variants()->delete();
        $product->forceDelete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}
