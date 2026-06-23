<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Tool;
use App\Models\BlogPost;

class HomeController extends Controller
{
    public function index()
{
    $categories = Category::where('status', 1)->get();

    $featuredTools = Tool::where('status', 1)
        ->where('featured', 1)
        ->get();

    $latestTools = Tool::where('status', 1)
        ->latest()
        ->take(10)
        ->get();

    $blogs = BlogPost::where('status', 1)
        ->latest()
        ->take(5)
        ->get();

    return view('public.pages.home', compact(
        'categories',
        'featuredTools',
        'latestTools',
        'blogs'
    ));
}

}
