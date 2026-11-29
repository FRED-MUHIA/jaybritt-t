<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/destinations', [FrontendController::class, 'destinations'])->name('destinations.index');
Route::get('/airport-transfers', [FrontendController::class, 'airportTransfers'])->name('transfers.index');
Route::get('/safari-packages/{slug}', [FrontendController::class, 'safariPackage'])->name('safaris.show');
Route::view('/smart-homes', 'frontend.smart-homes')->name('smart-homes');
Route::view('/building-automation', 'frontend.building-automation')->name('building-automation');
Route::get('/services', [FrontendController::class, 'services'])->name('services.index');
Route::get('/services/{service:slug}', [FrontendController::class, 'service'])->name('services.show');
Route::get('/products', [FrontendController::class, 'products'])->name('products.index');
Route::get('/products/{product:slug}', [FrontendController::class, 'product'])->name('products.show');
Route::get('/solutions', [FrontendController::class, 'solutions'])->name('solutions.index');
Route::get('/solutions/{solution:slug}', [FrontendController::class, 'solution'])->name('solutions.show');
Route::get('/projects', [FrontendController::class, 'projects'])->name('projects.index');
Route::get('/projects/{project:slug}', [FrontendController::class, 'project'])->name('projects.show');
Route::get('/blog', [FrontendController::class, 'blog'])->name('blog.index');
Route::get('/blog/{post:slug}', [FrontendController::class, 'post'])->name('blog.show');
Route::view('/about-us', 'frontend.about')->name('about');
Route::view('/contact-us', 'frontend.contact')->name('contact');
Route::post('/contact-us', [FrontendController::class, 'storeContact'])->name('contact.store');
Route::get('/get-quote', [FrontendController::class, 'quote'])->name('quote');
Route::post('/get-quote', [FrontendController::class, 'storeQuote'])->name('quote.store');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.store');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('blog-posts', BlogPostController::class)->except('show');
    Route::resource('testimonials', TestimonialController::class)->except('show');
    Route::get('quotes', [MessageController::class, 'quotes'])->name('quotes.index');
    Route::delete('quotes/{quote}', [MessageController::class, 'destroyQuote'])->name('quotes.destroy');
    Route::get('messages', [MessageController::class, 'messages'])->name('messages.index');
    Route::delete('messages/{message}', [MessageController::class, 'destroyMessage'])->name('messages.destroy');
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::get('content', [SiteContentController::class, 'edit'])->name('content.edit');
    Route::put('content', [SiteContentController::class, 'update'])->name('content.update');
});
