<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.banners', compact('banners'));
    }

    public function create()
    {
        // Pass a new, empty Banner instance to the view
        $banner = new Banner();
        return view('admin.banner-form', compact('banner'));
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banner-form', compact('banner'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'link' => 'nullable|url',
            'button_text' => 'nullable|string|max:50',
            'type' => 'required|in:popup,banner,announcement',
            'display_duration' => 'nullable|integer|min:1|max:300',
            'is_active' => 'nullable|boolean',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
        ]);

        $data = $request->only(['title', 'content', 'link', 'button_text', 'type', 'display_duration']);
        $data['is_active'] = $request->has('is_active');
        $data['starts_at'] = $request->starts_at ? now()->parse($request->starts_at) : null;
        $data['expires_at'] = $request->expires_at ? now()->parse($request->expires_at) : null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'banner_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/banners'), $filename);
            $data['image'] = 'uploads/banners/' . $filename;
        }

        Banner::create($data);

        return redirect()->route('admin.banners')->with('success', 'Banner created successfully!');
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'link' => 'nullable|url',
            'button_text' => 'nullable|string|max:50',
            'type' => 'required|in:popup,banner,announcement',
            'display_duration' => 'nullable|integer|min:1|max:300',
            'is_active' => 'nullable|boolean',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
        ]);

        $data = $request->only(['title', 'content', 'link', 'button_text', 'type', 'display_duration']);
        $data['is_active'] = $request->has('is_active');
        $data['starts_at'] = $request->starts_at ? now()->parse($request->starts_at) : null;
        $data['expires_at'] = $request->expires_at ? now()->parse($request->expires_at) : null;

        if ($request->hasFile('image')) {
            // Delete old image
            if ($banner->image && file_exists(public_path($banner->image))) {
                unlink(public_path($banner->image));
            }
            $file = $request->file('image');
            $filename = 'banner_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/banners'), $filename);
            $data['image'] = 'uploads/banners/' . $filename;
        }

        $banner->update($data);

        return redirect()->route('admin.banners')->with('success', 'Banner updated successfully!');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);
        
        if ($banner->image && file_exists(public_path($banner->image))) {
            unlink(public_path($banner->image));
        }
        
        $banner->delete();

        return redirect()->route('admin.banners')->with('success', 'Banner deleted successfully!');
    }

    public function toggle($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->update(['is_active' => !$banner->is_active]);

        return back()->with('success', $banner->is_active ? 'Banner activated!' : 'Banner deactivated!');
    }
}
