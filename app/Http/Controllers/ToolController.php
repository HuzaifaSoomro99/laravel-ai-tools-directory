<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ToolController extends Controller
{
    public function index()
    {
        $tools = Tool::with('category')->latest()->get();
        return view('admin.tools.index', compact('tools'));
    }

    public function create()
    {
        $categories = Category::latest()->get();
        return view('admin.tools.create', compact('categories'));
    }

    /* -------------------------
       URL CLEANER (LOCAL METHOD)
    --------------------------*/
    private function cleanUrl($url)
    {
        if (empty($url)) return null;

        // Convert [text](url) → url
        if (preg_match('/\[(.*?)\]\((.*?)\)/', $url, $matches)) {
            $url = $matches[2];
        }

        $url = trim($url);

        // Add https if missing
        if (!Str::startsWith($url, 'http')) {
            $url = 'https://' . $url;
        }

        return $url;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tools,slug',
            'category_id' => 'required|exists:categories,id',
            'website_url' => 'required|string|max:255',
            'pricing_type' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'short_description' => 'required|string',
            'long_description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'featured' => 'nullable|boolean',
            'status' => 'nullable|boolean',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($request->name);

        $validated['featured'] = $request->has('featured') ? 1 : 0;
        $validated['status'] = $request->input('status');

        // 🔥 URL CLEANING FIX
        $validated['website_url'] = $this->cleanUrl($request->website_url);

        // IMAGE UPLOAD
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('tools', 'public');
        }

        Tool::create($validated);

        return redirect()->route('tools.index')
            ->with('success', 'Tool created successfully.');
    }

    public function show(Tool $tool)
    {
        $tool->load('category');
        return view('admin.tools.show', compact('tool'));
    }

    public function edit(Tool $tool)
    {
        $categories = Category::latest()->get();
        return view('admin.tools.edit', compact('tool', 'categories'));
    }

    public function update(Request $request, Tool $tool)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tools,slug,' . $tool->id,
            'category_id' => 'required|exists:categories,id',
            'website_url' => 'required|string|max:255',
            'pricing_type' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'short_description' => 'required|string',
            'long_description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'featured' => 'nullable|boolean',
            'status' => 'nullable|boolean',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($request->name);

        $validated['featured'] = $request->has('featured') ? 1 : 0;
        $validated['status'] = $request->input('status');

        // 🔥 URL CLEANING FIX
        $validated['website_url'] = $this->cleanUrl($request->website_url);

        // IMAGE UPDATE
        if ($request->hasFile('logo')) {

            if ($tool->logo && Storage::disk('public')->exists($tool->logo)) {
                Storage::disk('public')->delete($tool->logo);
            }

            $validated['logo'] = $request->file('logo')->store('tools', 'public');
        }

        $tool->update($validated);

        return redirect()->route('tools.index')
            ->with('success', 'Tool updated successfully.');
    }

    public function destroy(Tool $tool)
    {
        if ($tool->logo && Storage::disk('public')->exists($tool->logo)) {
            Storage::disk('public')->delete($tool->logo);
        }

        $tool->delete();

        return redirect()->route('tools.index')
            ->with('success', 'Tool deleted successfully.');
    }
}