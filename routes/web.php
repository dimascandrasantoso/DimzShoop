<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentDashboardController;
use App\Http\Controllers\JokiDashboardController;
use App\Http\Controllers\TopupDashboardController;
use App\Http\Controllers\JokiController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| 1. Rute Autentikasi & Guest
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        return view('welcome');
    }
    return view('dasboardutama');
})->name('welcome');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| 2. Rute View Dashboard (Legacy/Direct View)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard/joki', function () {
    return redirect()->route('joki.dashboard');
})->name('joki.page');

Route::get('/dashboard/topup', function () {
    return redirect()->route('topup.dashboard');
})->name('topup.page');


/*
|--------------------------------------------------------------------------
| 3. Modul Utama Joki (Menggunakan Controller)
|--------------------------------------------------------------------------
*/
Route::prefix('joki')->name('joki.')->group(function () {
    Route::get('/', [JokiDashboardController::class, 'index'])->name('dashboard');
    Route::post('/order', [JokiDashboardController::class, 'store'])->name('order');
});


/*
|--------------------------------------------------------------------------
| 4. Modul Utama Top Up (Menggunakan Controller)
|--------------------------------------------------------------------------
*/
Route::prefix('topup')->name('topup.')->group(function () {
    Route::get('/', [TopupDashboardController::class, 'index'])->name('dashboard');
    Route::post('/order', [TopupDashboardController::class, 'store'])->name('order');
});


/*
|--------------------------------------------------------------------------
| 5. Ruang Pembayaran Terpusat & Rute Tambahan Pembayaran
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/payment/{invoice_id}', [PaymentDashboardController::class, 'show'])->name('payment.show');
    Route::post('/payment/{invoice_id}/upload-proof', [PaymentDashboardController::class, 'uploadProof'])->name('payment.upload-proof');
    Route::get('/joki/payment', [JokiController::class, 'paymentPage'])->name('joki.payment.page');
    Route::get('/dashboard/payment', [JokiDashboardController::class, 'paymentPage'])->name('dashboard.payment');
    Route::get('/joki/payment/{invoice_id}', [JokiController::class, 'paymentShow'])->name('joki.payment.show');
});


/*
|--------------------------------------------------------------------------
| 6. Dashboard Pesanan User
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{type}/{id}/upload-proof', [OrderController::class, 'uploadProof'])->name('orders.upload-proof');
    Route::get('/orders/{type}/{id}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');
});

/*
|--------------------------------------------------------------------------
| 6a. Profile User
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::post('/', [ProfileController::class, 'update'])->name('update');
    Route::post('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
});


/*
|--------------------------------------------------------------------------
| 7. Admin Dashboard
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/products/joki/create', [ProductController::class, 'createJoki'])->name('products.create-joki');
    Route::post('/products/joki', [ProductController::class, 'storeJoki'])->name('products.store-joki');
    Route::get('/products/joki/{jokiProduct}/edit', [ProductController::class, 'editJoki'])->name('products.edit-joki');
    Route::put('/products/joki/{jokiProduct}', [ProductController::class, 'updateJoki'])->name('products.update-joki');
    Route::delete('/products/joki/{jokiProduct}', [ProductController::class, 'destroyJoki'])->name('products.destroy-joki');

    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/{type}/{id}/status', [TransactionController::class, 'updateStatus'])->name('transactions.update-status');
    Route::delete('/transactions/{type}/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/testimonials', [App\Http\Controllers\Admin\TestimonialController::class, 'index'])->name('testimonials.index');
    Route::post('/testimonials/{testimonial}/reply', [App\Http\Controllers\Admin\TestimonialController::class, 'reply'])->name('testimonials.reply');
    Route::delete('/testimonials/{testimonial}', [App\Http\Controllers\Admin\TestimonialController::class, 'destroy'])->name('testimonials.destroy');

    Route::get('/notifications', function () {
        $notifications = Auth::user()->notifications()->latest()->take(20)->get();
        $unread = Auth::user()->unreadNotifications()->count();
        return response()->json(['notifications' => $notifications, 'unread' => $unread]);
    })->name('notifications.index');

    Route::post('/notifications/read-all', function () {
        Auth::user()->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    })->name('notifications.read-all');
});

/*
|--------------------------------------------------------------------------
| 8. Testimonial Submission (Auth Required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
});

Route::get('/testimonials/data', [TestimonialController::class, 'index'])->name('testimonials.data');
/*
|--------------------------------------------------------------------------
| 9. File Storage Serving (untuk hosting tanpa symlink)
|--------------------------------------------------------------------------
| Route /simg/{path} selalu melalui Laravel, tidak bergantung pada symlink.
| Route /storage/{path} dipertahankan untuk backward compatibility.
*/

Route::get('/storage/{path}', function (string $path) {
    try {
        if (str_contains($path, '..')) {
            abort(404);
        }
        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            return $disk->response($path);
        }
        // Try alternate directories with just the filename
        $filename = basename($path);
        if ($filename !== $path) {
            foreach (['product-images', 'joki-logos', 'payment-proofs', 'user-photos'] as $dir) {
                $alt = $dir . '/' . $filename;
                if ($disk->exists($alt)) {
                    return $disk->response($alt);
                }
            }
        }
        abort(404);
    } catch (\Exception $e) {
        abort(404);
    }
})->where('path', '.*');

Route::get('/simg/{path}', function (string $path) {
    try {
        if (str_contains($path, '..')) {
            abort(404);
        }
        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            return $disk->response($path);
        }
        // Try alternate directories with just the filename
        $filename = basename($path);
        if ($filename !== $path) {
            foreach (['product-images', 'joki-logos', 'payment-proofs', 'user-photos'] as $dir) {
                $alt = $dir . '/' . $filename;
                if ($disk->exists($alt)) {
                    return $disk->response($alt);
                }
            }
        }
        // Fallback: return placeholder SVG
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200">'
             . '<rect fill="#2a2a3d" width="200" height="200"/>'
             . '<text fill="#6b7280" font-family="Arial,sans-serif" font-size="14" x="100" y="100" text-anchor="middle" dominant-baseline="middle">Image Not Found</text>'
             . '</svg>';
        return response($svg, 200)->header('Content-Type', 'image/svg+xml');
    } catch (\Exception $e) {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200">'
             . '<rect fill="#2a2a3d" width="200" height="200"/>'
             . '<text fill="#6b7280" font-family="Arial,sans-serif" font-size="14" x="100" y="100" text-anchor="middle" dominant-baseline="middle">Image Not Found</text>'
             . '</svg>';
        return response($svg, 200)->header('Content-Type', 'image/svg+xml');
    }
})->where('path', '.*')->name('storage.serve');