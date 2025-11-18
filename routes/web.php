<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;




// Đăng ký & đăng nhập
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);


Route::get('/admin/login', fn() => redirect()->route('login'))->name('admin.login.redirect');
Route::get('/admin/register', fn() => redirect()->route('register'))->name('admin.register.redirect');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {

        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard.view');

        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::resource('attributes', AttributeController::class);
        Route::resource('coupons', CouponController::class);
        Route::get('comments', [CommentController::class, 'index'])
            ->name('comments.index');
        // Toggle hiển thị bình luận
        Route::patch('comments/{comment}/toggle', [CommentController::class, 'toggle'])
            ->name('comments.toggle');

        // Route hiển thị danh sách phản hồi
        Route::get('comments/replies', [CommentController::class, 'replies'])
            ->name('comments.replies.index');

        // Route toggle phản hồi (bật/tắt)
        Route::patch('comments/replies/{reply}/toggle', [CommentController::class, 'toggleReply'])
            ->name('comments.toggleReply');

        Route::resource('brands', BrandController::class);
        Route::patch('brands/{brand}/toggle-active', [BrandController::class, 'toggleActive'])
            ->name('brands.toggleActive');

        Route::patch('categories/{category}/toggle', [CategoryController::class, 'toggle'])
            ->name('categories.toggle');

        Route::prefix('products/{product}')->name('products.')->group(function () {
            Route::resource('variants', ProductVariantController::class)->except(['show']);
        });

        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('/users/{user}/lock', [UserController::class, 'lock'])->name('users.lock');
        Route::get('/users/locked', [UserController::class, 'locked'])->name('users.locked');
        Route::patch('/users/{user}/unlock', [UserController::class, 'unlock'])->name('users.unlock');

        // Xác thực email
        Route::post('users/{user}/send-otp', [UserController::class, 'sendOtp'])->name('users.sendOtp');
        Route::get('users/{user}/verify', [UserController::class, 'showVerifyForm'])->name('users.verify.form');
        Route::post('users/{user}/verify', [UserController::class, 'verifyEmail'])->name('users.verifyEmail');

        // Xác thực ngay
        Route::post('users/{user}/verify-now', [UserController::class, 'verifyNow'])->name('users.verifyNow');
        Route::get('/users/{user}/lock', [UserController::class, 'showLockForm'])->name('users.lock.form');
        Route::patch('/users/{user}/lock', [UserController::class, 'lock'])->name('users.lock');
    });
});
