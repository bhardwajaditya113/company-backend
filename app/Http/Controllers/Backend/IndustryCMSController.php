<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class IndustryCMSController extends Controller
{
    public function index()
    {
        $industries = Industry::orderBy('display_order')->get();
        return view('admin.cms_industries.index', compact('industries'));
    }

    public function create()
    {
        return view('admin.cms_industries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:cms_industries,slug',
            'tagline' => 'nullable|string',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'display_order' => 'nullable|integer',
            'is_active' => 'boolean',
            'challenges' => 'nullable|json',
            'solutions' => 'nullable|json',
            'related_services' => 'nullable|json',
            'related_products' => 'nullable|json',
            'meta_data' => 'nullable|json'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        Industry::create($validated);

        return redirect()->route('cms.industries.index')
            ->with('success', 'Industry created successfully');
    }

    public function edit($id)
    {
        $industry = Industry::findOrFail($id);
        return view('admin.cms_industries.edit', compact('industry'));
    }

    public function update(Request $request, $id)
    {
        $industry = Industry::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:cms_industries,slug,' . $id,
            'tagline' => 'nullable|string',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'display_order' => 'nullable|integer',
            'is_active' => 'boolean',
            'challenges' => 'nullable|json',
            'solutions' => 'nullable|json',
            'related_services' => 'nullable|json',
            'related_products' => 'nullable|json',
            'meta_data' => 'nullable|json'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $industry->update($validated);

        return redirect()->route('cms.industries.index')
            ->with('success', 'Industry updated successfully');
    }

    public function destroy($id)
    {
        $industry = Industry::findOrFail($id);
        $industry->delete();

        return response()->json(['success' => true]);
    }

    public function toggleActive($id)
    {
        $industry = Industry::findOrFail($id);
        $industry->is_active = !$industry->is_active;
        $industry->save();

        return response()->json([
            'success' => true,
            'is_active' => $industry->is_active
        ]);
    }
}
