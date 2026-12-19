<?php

use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FintarWebhookController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceBookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserNotificationController;
use App\Http\Controllers\SuperAdmin\SalesReportController;
use App\Http\Controllers\SuperAdmin\SuperAdminAdminController;
use App\Http\Controllers\SuperAdmin\SuperAdminBookingController;
use App\Http\Controllers\SuperAdmin\SuperAdminCategoryController;
use App\Http\Controllers\SuperAdmin\SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\SuperAdminOrderController;
use App\Http\Controllers\SuperAdmin\SuperAdminPaymentController;
use App\Http\Controllers\SuperAdmin\SuperAdminProductController;
use App\Http\Controllers\SuperAdmin\SuperAdminReviewController;
use App\Http\Controllers\SuperAdmin\SuperAdminServiceController;
use App\Http\Controllers\SuperAdmin\SuperAdminUserController;
use App\Http\Controllers\SuperAdmin\SystemSettingController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
Route::get('/produk/{produk}', [ProductController::class, 'show'])->name('produk.show');
Route::get('/kategori/{kategori}', [CategoryController::class, 'show'])->name('kategori.show');

Route::get('/jasa', [ServiceController::class, 'index'])->name('jasa.index');
Route::get('/jasa/{jasa}', [ServiceController::class, 'show'])->name('jasa.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,60')->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| EMAIL VERIFICATION
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email-notice');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (Request $request, string $id, string $hash) {
        if (! $request->hasValidSignature()) {
            abort(401, 'Tautan verifikasi tidak valid atau sudah kadaluarsa.');
        }

        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(401, 'Tautan verifikasi tidak valid.');
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new \Illuminate\Auth\Events\Verified($user));
        }

        return redirect()->route('user.dashboard')->with('success', 'Email Anda telah diverifikasi. Selamat berbelanja!');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Link verifikasi email telah dikirim ulang ke ' . $request->user()->email . '.');
    })->middleware('throttle:6,1')->name('verification.send');
});

Route::post('/profile/password-otp', [ProfileController::class, 'sendPasswordOtp'])->middleware(['auth', 'throttle:5,1'])->name('profile.password.otp');
Route::post('/profile/password-otp/verify', [ProfileController::class, 'verifyPasswordOtp'])->middleware(['auth', 'throttle:10,1'])->name('profile.password.otp.verify');
Route::post('/fintar/webhook', [FintarWebhookController::class, 'handle'])->name('fintar.webhook');
Route::post('/midtrans/notification', [MidtransNotificationController::class, 'handle'])->name('midtrans.notification');

/*
|--------------------------------------------------------------------------
| USER (pelanggan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Keranjang
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Pesanan & pembayaran
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/status', [OrderController::class, 'status'])->name('orders.status');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/payment/{order}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{order}', [PaymentController::class, 'store'])->name('payment.store');
    Route::get('/payment/{order}/fintar-qris', [PaymentController::class, 'showFintarQris'])->name('payment.fintar.qris');
    Route::match(['get', 'post'], '/payment/{order}/fintar-check', [PaymentController::class, 'checkFintarStatus'])->name('payment.fintar.check');
    Route::match(['get', 'post'], '/payment/{order}/midtrans-check', [PaymentController::class, 'checkMidtransStatus'])->name('payment.midtrans.check');

    // Jasa pemasangan
    Route::get('/services', [ServiceBookingController::class, 'index'])->name('services.index');
    Route::get('/services/history', [ServiceBookingController::class, 'history'])->name('services.history');
    Route::get('/services/booking', [ServiceBookingController::class, 'create'])->name('services.booking');
    Route::post('/services/booking', [ServiceBookingController::class, 'store'])->name('services.booking.store');
    Route::get('/services/slots', [ServiceBookingController::class, 'slots'])->name('services.slots');

    // Ulasan & profil
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notifications/latest', [UserNotificationController::class, 'latest'])->name('notifications.latest');
    Route::get('/notifications/{notification}/open', [UserNotificationController::class, 'open'])->name('notifications.open');
Route::post('/notifications/{notification}/read', [UserNotificationController::class, 'read'])->name('notifications.read');
Route::delete('/notifications/{notification}/delete', [UserNotificationController::class, 'delete'])->name('notifications.delete');
Route::post('/notifications/read-all', [UserNotificationController::class, 'readAll'])->name('notifications.read_all');
Route::delete('/notifications/delete-all', [UserNotificationController::class, 'deleteAll'])->name('notifications.delete_all');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::patch('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
    Route::patch('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

    Route::get('/services', [AdminServiceController::class, 'index'])->name('services.index');
    Route::post('/services', [AdminServiceController::class, 'store'])->name('services.store');
    Route::put('/services/{service}', [AdminServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [AdminServiceController::class, 'destroy'])->name('services.destroy');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');

    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/reply', [AdminReviewController::class, 'reply'])->name('reviews.reply');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notifications/poll', [AdminNotificationController::class, 'poll'])->name('notifications.poll');
    Route::get('/notifications/{notification}/open', [AdminNotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/{notification}/read', [AdminNotificationController::class, 'read'])->name('notifications.read');
    Route::delete('/notifications/{notification}/delete', [AdminNotificationController::class, 'delete'])->name('notifications.delete');
    Route::post('/notifications/read-all', [AdminNotificationController::class, 'readAll'])->name('notifications.read_all');
Route::delete('/notifications/delete-all', [AdminNotificationController::class, 'deleteAll'])->name('notifications.delete_all');
});

/*
|--------------------------------------------------------------------------
| SUPER ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super_admin'])->prefix('super-admin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', SuperAdminProductController::class)->except(['show']);
    Route::resource('categories', SuperAdminCategoryController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('/orders', [SuperAdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [SuperAdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [SuperAdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/payments', [SuperAdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [SuperAdminPaymentController::class, 'show'])->name('payments.show');
    Route::patch('/payments/{payment}/verify', [SuperAdminPaymentController::class, 'verify'])->name('payments.verify');
    Route::patch('/payments/{payment}/reject', [SuperAdminPaymentController::class, 'reject'])->name('payments.reject');

    Route::get('/services', [SuperAdminServiceController::class, 'index'])->name('services.index');
    Route::post('/services', [SuperAdminServiceController::class, 'store'])->name('services.store');
    Route::put('/services/{service}', [SuperAdminServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [SuperAdminServiceController::class, 'destroy'])->name('services.destroy');

    Route::get('/bookings', [SuperAdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}', [SuperAdminBookingController::class, 'update'])->name('bookings.update');

    Route::get('/reviews', [SuperAdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/reply', [SuperAdminReviewController::class, 'reply'])->name('reviews.reply');
    Route::delete('/reviews/{review}', [SuperAdminReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/users', [SuperAdminUserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}', [SuperAdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [SuperAdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/admins', [SuperAdminAdminController::class, 'index'])->name('admins.index');
    Route::post('/admins', [SuperAdminAdminController::class, 'store'])->name('admins.store');
    Route::put('/admins/{admin}', [SuperAdminAdminController::class, 'update'])->name('admins.update');
    Route::delete('/admins/{admin}', [SuperAdminAdminController::class, 'destroy'])->name('admins.destroy');

    Route::get('/reports/pdf', [SalesReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('/reports', [SalesReportController::class, 'index'])->name('reports.index');
    Route::get('/settings', [SystemSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SystemSettingController::class, 'update'])->name('settings.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notifications/poll', [AdminNotificationController::class, 'poll'])->name('notifications.poll');
    Route::get('/notifications/{notification}/open', [AdminNotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/{notification}/read', [AdminNotificationController::class, 'read'])->name('notifications.read');
    Route::delete('/notifications/{notification}/delete', [AdminNotificationController::class, 'delete'])->name('notifications.delete');
    Route::post('/notifications/read-all', [AdminNotificationController::class, 'readAll'])->name('notifications.read_all');
Route::delete('/notifications/delete-all', [AdminNotificationController::class, 'deleteAll'])->name('notifications.delete_all');
});
