<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PageSection;

class PageSectionController extends Controller
{
    public function index()
    {
        $sections = PageSection::orderBy('sort_order')->get();
        return view('admin.page-sections', compact('sections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'section_key' => 'required|string|max:100|unique:page_sections',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'settings' => 'nullable|json',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->only(['section_key', 'title', 'content', 'settings', 'is_active', 'sort_order']);
        $data['is_active'] = $request->has('is_active');
        
        if ($request->has('settings') && $request->settings) {
            $data['settings'] = json_decode($request->settings, true);
        }

        PageSection::create($data);

        return back()->with('success', 'Section created successfully!');
    }

    public function update(Request $request, $id)
    {
        $section = PageSection::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'settings' => 'nullable|json',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->only(['title', 'content', 'settings', 'is_active', 'sort_order']);
        $data['is_active'] = $request->has('is_active');
        
        if ($request->has('settings') && $request->settings) {
            $data['settings'] = json_decode($request->settings, true);
        }

        $section->update($data);

        return back()->with('success', 'Section updated successfully!');
    }

    public function destroy($id)
    {
        $section = PageSection::findOrFail($id);
        $section->delete();

        return back()->with('success', 'Section deleted successfully!');
    }
}