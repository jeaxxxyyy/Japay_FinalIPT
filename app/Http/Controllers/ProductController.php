<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('primaryImage')
            ->latest()
            ->paginate(10)
            ->through(fn (Product $product) => $this->productSummary($product));

        return Inertia::render('Products/Index', [
            'title' => 'Products',
            'products' => $products,
        ]);
    }

    public function create()
    {
        return Inertia::render('Products/Create', [
            'title' => 'Create Product',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'sku' => 'required|string|max:255|unique:products,sku',
            'category_id' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $product = Product::create(collect($validated)->except('images')->toArray());

        if ($request->hasFile('images')) {
            $this->uploadImages($product, $request->file('images'));
        }

        return redirect()
            ->route('products.show', $product)
            ->with('message', 'Product created successfully!');
    }

    public function show(Product $product)
    {
        $product->load(['images', 'primaryImage']);

        return Inertia::render('Products/Show', [
            'title' => 'Product Details',
            'product' => $this->productDetails($product),
        ]);
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'primaryImage']);

        return Inertia::render('Products/Edit', [
            'title' => 'Edit Product',
            'product' => $this->productDetails($product),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'category_id' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $product->update(collect($validated)->except('images')->toArray());

        if ($request->hasFile('images')) {
            $this->uploadImages($product, $request->file('images'));
        }

        return redirect()
            ->route('products.show', $product)
            ->with('message', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('message', 'Product deleted successfully!');
    }

    public function deleteImage(ProductImage $image)
    {
        $product = $image->product;

        Storage::disk('public')->delete($image->path);
        $image->delete();

        if (!$product->primaryImage && $product->images()->exists()) {
            $product->images()->oldest()->first()?->update(['is_primary' => true]);
        }

        return back()->with('message', 'Image deleted successfully!');
    }

    public function setPrimaryImage(ProductImage $image)
    {
        $image->product->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('message', 'Primary image updated!');
    }

    private function uploadImages(Product $product, array $images): void
    {
        $makePrimary = !$product->images()->where('is_primary', true)->exists();

        foreach ($images as $uploadedFile) {
            $filename = uniqid('product_', true) . '.' . $uploadedFile->getClientOriginalExtension();
            $path = $uploadedFile->storeAs("products/{$product->id}", $filename, 'public');

            ProductImage::create([
                'product_id' => $product->id,
                'path' => $path,
                'filename' => $filename,
                'is_primary' => $makePrimary,
                'alt_text' => $product->name,
            ]);

            $makePrimary = false;
        }
    }

    private function productSummary(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => (float) $product->price,
            'quantity' => (int) $product->quantity,
            'sku' => $product->sku,
            'category_id' => $product->category_id,
            'primary_image' => $product->primaryImage
                ? [
                    'id' => $product->primaryImage->id,
                    'path' => $product->primaryImage->path,
                    'alt_text' => $product->primaryImage->alt_text,
                    'is_primary' => (bool) $product->primaryImage->is_primary,
                ]
                : null,
            'created_at' => $product->created_at?->toISOString(),
            'updated_at' => $product->updated_at?->toISOString(),
        ];
    }

    private function productDetails(Product $product): array
    {
        return [
            ...$this->productSummary($product),
            'images' => $product->images->map(fn (ProductImage $image) => [
                'id' => $image->id,
                'path' => $image->path,
                'filename' => $image->filename,
                'alt_text' => $image->alt_text,
                'is_primary' => (bool) $image->is_primary,
            ])->values()->toArray(),
        ];
    }
}
