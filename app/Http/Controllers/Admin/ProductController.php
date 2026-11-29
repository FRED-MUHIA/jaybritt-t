<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminUploads;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use HandlesAdminUploads;

    public function index() { return view('admin.resources.index', ['items' => Product::latest()->paginate(20), 'resource' => 'products', 'title' => 'Products']); }
    public function create() { return view('admin.resources.form', ['item' => new Product, 'resource' => 'products', 'title' => 'Product', 'fields' => $this->fields(), 'gallery' => true]); }
    public function edit(Product $product) { return view('admin.resources.form', ['item' => $product, 'resource' => 'products', 'title' => 'Product', 'fields' => $this->fields(), 'gallery' => true]); }

    public function store(Request $request) { Product::create($this->payload($request, new Product)); return redirect()->route('admin.products.index')->with('success', 'Product saved.'); }
    public function update(Request $request, Product $product) { $product->update($this->payload($request, $product)); return redirect()->route('admin.products.index')->with('success', 'Product updated.'); }
    public function destroy(Product $product) { $product->delete(); return back()->with('success', 'Product deleted.'); }

    private function payload(Request $request, Product $product): array
    {
        $data = $request->validate([
            'name' => ['required', 'max:255'], 'category' => ['nullable', 'max:255'], 'image' => ['nullable', 'image', 'max:4096'], 'gallery.*' => ['nullable', 'image', 'max:4096'],
            'excerpt' => ['nullable', 'max:500'], 'description' => ['nullable'], 'meta_title' => ['nullable', 'max:255'], 'meta_description' => ['nullable', 'max:500'],
            'sort_order' => ['nullable', 'integer'], 'is_featured' => ['nullable'], 'is_active' => ['nullable'],
        ]);
        $data['slug'] = $this->slugFrom($request, 'name', $product->id, 'products');
        $data['image'] = $this->imagePath($request, 'image', 'products', $product->image);
        $data['gallery'] = $this->galleryPaths($request, 'gallery', 'products', $product->gallery ?? []);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);
        return $data;
    }

    private function fields(): array
    {
        return ['name' => 'text', 'category' => 'text', 'excerpt' => 'textarea', 'description' => 'textarea', 'meta_title' => 'text', 'meta_description' => 'textarea', 'sort_order' => 'number'];
    }
}
