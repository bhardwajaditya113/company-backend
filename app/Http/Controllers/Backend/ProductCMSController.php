<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ProductCMSController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('order')->get();
        return view('admin.cms_products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.cms_products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
        ]);

        $data = $request->all();
        $data['slug'] = $request->slug ?: Str::slug($request->name);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['display_order'] = $request->display_order ?? 0;
        
        // Handle JSON fields
        $data['features'] = $request->features ? (is_string($request->features) ? json_decode($request->features, true) : $request->features) : [];
        $data['attached_services'] = $request->attached_services ? (is_string($request->attached_services) ? json_decode($request->attached_services, true) : $request->attached_services) : [];
        $data['pricing_tiers'] = $request->pricing_tiers ? (is_string($request->pricing_tiers) ? json_decode($request->pricing_tiers, true) : $request->pricing_tiers) : [];
        $data['target_segments'] = $request->target_segments ? (is_string($request->target_segments) ? json_decode($request->target_segments, true) : $request->target_segments) : [];
        $data['competitors'] = $request->competitors ? (is_string($request->competitors) ? json_decode($request->competitors, true) : $request->competitors) : [];
        $data['meta_data'] = $request->meta_data ? (is_string($request->meta_data) ? json_decode($request->meta_data, true) : $request->meta_data) : [];

        Product::create($data);

        return redirect()->route('cms.products.index')
            ->with('success', 'Product created successfully');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.cms_products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'required|string|max:500',
            'description' => 'required|string',
            'category' => 'required|string',
        ]);

        $product = Product::findOrFail($id);
        
        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        
        // Handle image upload
        if ($request->hasFile('hero_image')) {
            // Delete old image
            if ($product->hero_image && file_exists(public_path($product->hero_image))) {
                unlink(public_path($product->hero_image));
            }
            
            $image = $request->file('hero_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/products'), $imageName);
            $data['hero_image'] = '/uploads/products/' . $imageName;
        }
        
        // Handle JSON fields
        $data['features'] = $request->has('features') ? json_decode($request->features, true) : [];
        $data['services'] = $request->has('services') ? json_decode($request->services, true) : [];
        $data['pricing'] = $request->has('pricing') ? json_decode($request->pricing, true) : [];
        $data['segments'] = $request->has('segments') ? json_decode($request->segments, true) : [];
        $data['competitors'] = $request->has('competitors') ? json_decode($request->competitors, true) : [];
        $data['meta_data'] = [
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
        ];

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete image
        if ($product->hero_image && file_exists(public_path($product->hero_image))) {
            unlink(public_path($product->hero_image));
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully');
    }

    public function toggleActive($id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = !$product->is_active;
        $product->save();

        return response()->json(['success' => true, 'is_active' => $product->is_active]);
    }
}
