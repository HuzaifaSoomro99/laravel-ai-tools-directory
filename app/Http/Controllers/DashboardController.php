<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tool;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Cta;
class DashboardController extends Controller
{
     public function index()
    {
        return view('dashboard', [
            'toolsCount' => Tool::count(),
            'blogsCount' => BlogPost::count(),
            'categoriesCount' => Category::count(),
            'pendingCtaCount' => Cta::where('status', 0)->count(),
        ]);
    }
}
