<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tool;
use App\Models\Category;
class ToolsListeningController extends Controller
{
    public function index()
{
    $tools = Tool::where('status', 1)
        ->latest()
        ->paginate(12);

    $categories = Category::where('status', 1)->get();

    return view('public.pages.toolslistening', compact('tools', 'categories'));
}
public function show($slug)
{
    $tool = Tool::where('slug', $slug)
        ->where('status', 1)
        ->firstOrFail();

    $relatedTools = Tool::where('category_id', $tool->category_id)
        ->where('id', '!=', $tool->id)
        ->where('status', 1)
        ->take(6)
        ->get();

    return view('public.pages.tooldetails', compact('tool', 'relatedTools'));
}
public function search(Request $request)
{
    $query = $request->input('q');

    $tools = Tool::where('status', 1)
        ->where(function ($qBuilder) use ($query) {
            $qBuilder->where('name', 'like', "%{$query}%")
                ->orWhere('short_description', 'like', "%{$query}%")
                ->orWhere('long_description', 'like', "%{$query}%");
        })
        ->latest()
        ->get();

    $categories = Category::where('status', 1)->get();

    return view('public.pages.searchtools', compact('tools', 'categories', 'query'));
}
}
