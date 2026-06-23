<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cta;
use Illuminate\Support\Str;

class CtaController extends Controller
{
    public function index()
    {
        $suggestions = Cta::latest()->paginate(10);

        return view('admin.cta.index', compact('suggestions'));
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

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'link' => 'nullable|string|max:255',
            'desc' => 'nullable',
            'category' => 'nullable|max:255',
        ]);

        Cta::create([
            'name' => $request->name,
            'link' => $this->cleanUrl($request->link), // 🔥 FIXED
            'desc' => $request->desc,
            'category' => $request->category,
            'status' => 0,
        ]);

        return back()->with('success', 'Tool suggestion submitted successfully.');
    }

    public function edit($id)
    {
        $suggestion = Cta::findOrFail($id);

        return view('admin.cta.edit', compact('suggestion'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1'
        ]);

        $suggestion = Cta::findOrFail($id);

        $suggestion->update([
            'status' => $request->status
        ]);

        return redirect()
            ->route('cta.index')
            ->with('success', 'Suggestion updated successfully.');
    }
}