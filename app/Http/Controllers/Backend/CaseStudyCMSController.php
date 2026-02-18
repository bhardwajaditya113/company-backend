<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CaseStudyCMSController extends Controller
{
    public function index()
    {
        $caseStudies = CaseStudy::orderBy('created_at', 'desc')->get();
        return view('admin.cms_case_studies.index', compact('caseStudies'));
    }

    public function create()
    {
        return view('admin.cms_case_studies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:case_studies,slug',
            'client_name' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:100',
            'services_used' => 'nullable|json',
            'products_used' => 'nullable|json',
            'challenge' => 'required|string',
            'solution' => 'required|string',
            'results' => 'nullable|string',
            'metrics' => 'nullable|json',
            'testimonial' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'is_featured' => 'boolean',
            'meta_data' => 'nullable|json'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        CaseStudy::create($validated);

        return redirect()->route('cms.case-studies.index')
            ->with('success', 'Case study created successfully');
    }

    public function edit($id)
    {
        $caseStudy = CaseStudy::findOrFail($id);
        return view('admin.cms_case_studies.edit', compact('caseStudy'));
    }

    public function update(Request $request, $id)
    {
        $caseStudy = CaseStudy::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:case_studies,slug,' . $id,
            'client_name' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:100',
            'services_used' => 'nullable|json',
            'products_used' => 'nullable|json',
            'challenge' => 'required|string',
            'solution' => 'required|string',
            'results' => 'nullable|string',
            'metrics' => 'nullable|json',
            'testimonial' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'is_featured' => 'boolean',
            'meta_data' => 'nullable|json'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $caseStudy->update($validated);

        return redirect()->route('cms.case-studies.index')
            ->with('success', 'Case study updated successfully');
    }

    public function destroy($id)
    {
        $caseStudy = CaseStudy::findOrFail($id);
        $caseStudy->delete();

        return response()->json(['success' => true]);
    }

    public function toggleActive($id)
    {
        $caseStudy = CaseStudy::findOrFail($id);
        $caseStudy->is_featured = !$caseStudy->is_featured;
        $caseStudy->save();

        return response()->json([
            'success' => true,
            'is_featured' => $caseStudy->is_featured
        ]);
    }
}
