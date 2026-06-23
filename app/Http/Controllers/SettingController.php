<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('admin.settings.index', compact('settings'));
    }

    public function create()
    {
        return view('admin.settings.create');
    }

    /* -------------------------
       URL CLEANER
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

    /* -------------------------
       STORE
    --------------------------*/
    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'favicon' => 'nullable|image|mimes:jpg,jpeg,png,webp,ico|max:1024',
            'facebook' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        // LOGO UPLOAD
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('settings', 'public');
        }

        // FAVICON UPLOAD
        if ($request->hasFile('favicon')) {
            $validated['favicon'] = $request->file('favicon')->store('settings', 'public');
        }

        // URL CLEANING
        foreach (['facebook', 'linkedin', 'twitter'] as $field) {
            $validated[$field] = $this->cleanUrl($request->$field);
        }

        Setting::create($validated);

        return redirect()->route('settings.index')
            ->with('success', 'Setting created successfully.');
    }

    /* -------------------------
       SHOW
    --------------------------*/
    public function show(Setting $setting)
    {
        $setting = Setting::first();
        return view('admin.settings.show', compact('setting'));
    }

    /* -------------------------
       EDIT
    --------------------------*/
    public function edit(Setting $setting)
    {
        $setting = Setting::first();
        return view('admin.settings.edit', compact('setting'));
    }

    /* -------------------------
       UPDATE
    --------------------------*/
    public function update(Request $request, Setting $setting)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'favicon' => 'nullable|image|mimes:jpg,jpeg,png,webp,ico|max:1024',
            'facebook' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        // LOGO UPDATE
        if ($request->hasFile('logo')) {
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }

            $validated['logo'] = $request->file('logo')->store('settings', 'public');
        }

        // FAVICON UPDATE
        if ($request->hasFile('favicon')) {
            if ($setting->favicon && Storage::disk('public')->exists($setting->favicon)) {
                Storage::disk('public')->delete($setting->favicon);
            }

            $validated['favicon'] = $request->file('favicon')->store('settings', 'public');
        }

        // URL CLEANING
        foreach (['facebook', 'linkedin', 'twitter'] as $field) {
            $validated[$field] = $this->cleanUrl($request->$field);
        }

        $setting->update($validated);

        return redirect()->route('settings.index')
            ->with('success', 'Setting updated successfully.');
    }

    /* -------------------------
       DELETE
    --------------------------*/
    public function destroy(Setting $setting)
    {
        if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
            Storage::disk('public')->delete($setting->logo);
        }

        if ($setting->favicon && Storage::disk('public')->exists($setting->favicon)) {
            Storage::disk('public')->delete($setting->favicon);
        }

        $setting->delete();

        return redirect()->route('settings.index')
            ->with('success', 'Setting deleted successfully.');
    }
}