<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ToolsListeningController;
use App\Http\Controllers\Frontend\CategoryDetailsController;
use App\Http\Controllers\Frontend\BlogPostingController;
use App\Http\Controllers\Frontend\PublicPageController;
use App\Http\Controllers\CtaController;




/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.submit');
/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/
// For pubic
Route::get('', [HomeController::class, 'index']);
Route::get('tools', [ToolsListeningController::class, 'index']);
Route::get('/tools/{slug}', [ToolsListeningController::class, 'show']);
Route::get('/categories/{slug}', [CategoryDetailsController::class, 'show']);
Route::get('/search', [ToolsListeningController::class, 'search']);
Route::get('/blog', [BlogPostingController::class, 'index']);
Route::get('/blog/{slug}', [BlogPostingController::class, 'show']);
Route::get('/contact', [ContactController::class, 'publicindex']);
Route::post('/contact', [ContactController::class, 'store']);
Route::get('/about', [PublicPageController::class, 'about']);
Route::get('/privacy-policy', [PublicPageController::class, 'privacy']);
Route::get('/terms-and-conditions', [PublicPageController::class, 'terms']);
Route::get('/disclaimer', [PublicPageController::class, 'disclaimer']);
Route::post('/cta-submit', [CtaController::class, 'store']);

Route::prefix('admin')
    ->middleware('auth')
    ->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('Dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::resource('settings', SettingController::class);
        Route::resource('menus', MenuController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('tools', ToolController::class);
        Route::resource('tags', TagController::class);
        Route::resource('blog-posts', BlogPostController::class);
        Route::resource('pages', PageController::class);
        Route::get('cta', [CtaController::class, 'index'])->name('cta.index');
        Route::get('cta-edit/{id}', [CtaController::class, 'edit'])->name('cta.edit');
        Route::put('cta-update/{id}', [CtaController::class, 'update'])->name('cta.update');

        Route::resource('contacts', ContactController::class)->only([
            'index', 'show', 'destroy'
        ]);
    });