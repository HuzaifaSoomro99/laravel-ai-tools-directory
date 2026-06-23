<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class PublicPageController extends Controller
{
    public function about()
{
    $page = Page::where('slug', 'about')
        ->where('status', 1)
        ->firstOrFail();

    return view('public.pages.page', compact('page'));
}
public function privacy()
{
    $page = Page::where('slug', 'privacy-policy')
        ->where('status', 1)
        ->firstOrFail();

    return view('public.pages.page', compact('page'));
}

public function terms()
{
    $page = Page::where('slug', 'terms-and-conditions')
        ->where('status', 1)
        ->firstOrFail();

    return view('public.pages.page', compact('page'));
}
public function disclaimer()
{
    $page = Page::where('slug', 'disclaimer')
        ->where('status', 1)
        ->firstOrFail();

    return view('public.pages.page', compact('page'));
}
}
