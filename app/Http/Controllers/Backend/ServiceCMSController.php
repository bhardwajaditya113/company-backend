<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ServiceModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ServiceCMSController extends Controller
{
    public function index()
    {
        $services = ServiceModel::orderBy('order')->get();
        return view('admin.cms_services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.cms_services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $data = $request->all();
        $data['slug'] = $request->slug ?: Str::slug($request->name);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['display_order'] = $request->display_order ?? 0;
        
        // Handle JSON fields
        $data['offerings'] = $request->offerings ? (is_string($request->offerings) ? json_decode($request->offerings, true) : $request->offerings) : [];
        $data['benefits'] = $request->benefits ? (is_string($request->benefits) ? json_decode($request->benefits, true) : $request->benefits) : [];
        $data['case_studies'] = $request->case_studies ? (is_string($request->case_studies) ? json_decode($request->case_studies, true) : $request->case_studies) : [];
        $data['meta_data'] = $request->meta_data ? (is_string($request->meta_data) ? json_decode($request->meta_data, true) : $request->meta_data) : [];

        ServiceModel::create($data);

        return redirect()->route('cms.services.index')
            ->with('success', 'Service created successfully');
    }

    public function edit($id)
    {
        $service = ServiceModel::findOrFail($id);
        return view('admin.cms_services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $service = ServiceModel::findOrFail($id);
        
        $data = $request->all();
        $data['slug'] = $request->slug ?: Str::slug($request->name);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['display_order'] = $request->display_order ?? 0;
        
        // Handle JSON fields
        $data['offerings'] = $request->offerings ? (is_string($request->offerings) ? json_decode($request->offerings, true) : $request->offerings) : [];
        $data['benefits'] = $request->benefits ? (is_string($request->benefits) ? json_decode($request->benefits, true) : $request->benefits) : [];
        $data['case_studies'] = $request->case_studies ? (is_string($request->case_studies) ? json_decode($request->case_studies, true) : $request->case_studies) : [];
        $data['meta_data'] = $request->meta_data ? (is_string($request->meta_data) ? json_decode($request->meta_data, true) : $request->meta_data) : [];

        $service->update($data);

        return redirect()->route('cms.services.index')
            ->with('success', 'Service updated successfully');
    }

    public function destroy($id)
    {
        $service = ServiceModel::findOrFail($id);
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully');
    }

    public function updateOrder(Request $request)
    {
        $orders = $request->orders;
        
        foreach ($orders as $order) {
            ServiceModel::where('id', $order['id'])
                ->update(['order' => $order['order']]);
        }

        return response()->json(['success' => true]);
    }

    public function toggleActive($id)
    {
        $service = ServiceModel::findOrFail($id);
        $service->is_active = !$service->is_active;
        $service->save();

        return response()->json(['success' => true, 'is_active' => $service->is_active]);
    }
}
