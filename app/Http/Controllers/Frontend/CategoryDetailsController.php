<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Tool;

class CategoryDetailsController extends Controller
{
    public function show($slug)
{
    $category = Category::where('slug', $slug)
        ->where('status', 1)
        ->firstOrFail();

    $tools = Tool::where('category_id', $category->id)
        ->where('status', 1)
        ->latest()
        ->paginate(12);

    return view('public.pages.categorydetails', compact('category', 'tools'));
}
}
