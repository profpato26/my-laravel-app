<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.services', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'service_type' => 'required|in:likes,comments,followers,bluetick,bulk_email',
            'price_per_unit' => 'required|numeric|min:0',
            'description' => 'nullable',
        ]);

        Service::create($request->all());

        return back()->with('success', 'Service created successfully!');
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'service_type' => 'required|in:likes,comments,followers,bluetick,bulk_email',
            'price_per_unit' => 'required|numeric|min:0',
            'description' => 'nullable',
            'is_active' => 'boolean',
        ]);

        $service->update($request->all());

        return back()->with('success', 'Service updated successfully!');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Service deleted successfully!');
    }
}