<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogPost;

class BlogPostingController extends Controller
{

    public function index()
    {
        $blogs = BlogPost::where('status', 1)
            ->latest('published_at')
            ->paginate(10);

        return view('public.pages.blog-posting', compact('blogs'));
    }
    public function show($slug)
{
    $blog = BlogPost::where('slug', $slug)
        ->where('status', 1)
        ->firstOrFail();

    $relatedBlogs = BlogPost::where('id', '!=', $blog->id)
        ->where('status', 1)
        ->latest('published_at')
        ->take(5)
        ->get();

    return view('public.pages.blog-details', compact(
        'blog',
        'relatedBlogs'
    ));
}
}
