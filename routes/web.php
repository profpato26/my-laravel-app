<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register.post')->middleware('throttle:5,1');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');

Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/deposit', [\App\Http\Controllers\DepositController::class, 'index'])->name('deposit');
    Route::post('/deposit', [\App\Http\Controllers\DepositController::class, 'store'])->name('deposit.store');
    
    Route::get('/services', [\App\Http\Controllers\ServiceController::class, 'index'])->name('services');
    Route::post('/order', [\App\Http\Controllers\OrderController::class, 'store'])->name('order.store');
    
    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders');
    
    Route::get('/referral', [\App\Http\Controllers\ReferralController::class, 'index'])->name('referral');
    Route::post('/referral/transfer', [\App\Http\Controllers\ReferralController::class, 'transferToMain'])->name('referral.transfer');
    
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    
    Route::get('/support', [\App\Http\Controllers\SupportController::class, 'index'])->name('support');
    Route::get('/support/create', [\App\Http\Controllers\SupportController::class, 'create'])->name('support.create');
    Route::post('/support', [\App\Http\Controllers\SupportController::class, 'store'])->name('support.store');
    Route::get('/support/{ticket}', [\App\Http\Controllers\SupportController::class, 'show'])->name('support.show');
    Route::post('/support/{ticket}/reply', [\App\Http\Controllers\SupportController::class, 'reply'])->name('support.reply');
    Route::post('/support/{ticket}/close', [\App\Http\Controllers\SupportController::class, 'close'])->name('support.close');
    
    Route::get('/virtual-numbers', [\App\Http\Controllers\VirtualNumberController::class, 'index'])->name('virtual-numbers');
    Route::get('/virtual-numbers/order', [\App\Http\Controllers\VirtualNumberController::class, 'order'])->name('virtual.order');
    Route::post('/virtual-numbers/order', [\App\Http\Controllers\VirtualNumberController::class, 'order'])->name('virtual.order.post');
    Route::get('/virtual-numbers/{order}', [\App\Http\Controllers\VirtualNumberController::class, 'show'])->name('virtual.show');
    Route::post('/virtual-numbers/{order}/check-otp', [\App\Http\Controllers\VirtualNumberController::class, 'checkOtp'])->name('virtual.check-otp');
    Route::post('/virtual-numbers/{order}/cancel', [\App\Http\Controllers\VirtualNumberController::class, 'cancel'])->name('virtual.cancel');
    Route::post('/virtual-numbers/{order}/complete', [\App\Http\Controllers\VirtualNumberController::class, 'complete'])->name('virtual.complete');
    Route::get('/virtual-numbers/api/countries', [\App\Http\Controllers\VirtualNumberController::class, 'getCountries'])->name('virtual.api.countries');
    Route::get('/virtual-numbers/api/platforms', [\App\Http\Controllers\VirtualNumberController::class, 'getPlatformsByCountry'])->name('virtual.api.platforms');
    Route::get('/virtual-numbers/api/price', [\App\Http\Controllers\VirtualNumberController::class, 'getPrice'])->name('virtual.api.price');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/services', [\App\Http\Controllers\Admin\ServiceController::class, 'index'])->name('admin.services');
    Route::post('/admin/services', [\App\Http\Controllers\Admin\ServiceController::class, 'store'])->name('admin.services.store');
    Route::put('/admin/services/{service}', [\App\Http\Controllers\Admin\ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/admin/services/{service}', [\App\Http\Controllers\Admin\ServiceController::class, 'destroy'])->name('admin.services.destroy');
    
    Route::get('/admin/deposits', [\App\Http\Controllers\Admin\DepositController::class, 'index'])->name('admin.deposits');
    Route::put('/admin/deposits/{deposit}/approve', [\App\Http\Controllers\Admin\DepositController::class, 'approve'])->name('admin.deposits.approve');
    Route::put('/admin/deposits/{deposit}/reject', [\App\Http\Controllers\Admin\DepositController::class, 'reject'])->name('admin.deposits.reject');
    
    Route::get('/admin/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users');
    Route::get('/admin/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('admin.users.show');
    Route::post('/admin/users/{user}/add-funds', [\App\Http\Controllers\Admin\UserController::class, 'addFunds'])->name('admin.users.add-funds');
    Route::post('/admin/users/{user}/deduct-funds', [\App\Http\Controllers\Admin\UserController::class, 'deductFunds'])->name('admin.users.deduct-funds');
    Route::post('/admin/users/{user}/login-as', [\App\Http\Controllers\Admin\UserController::class, 'loginAsUser'])->name('admin.users.login-as');
    Route::get('/admin/switch-back', [\App\Http\Controllers\Admin\UserController::class, 'switchBackToAdmin'])->name('admin.switch-back');
    
    Route::get('/admin/payment-settings', [\App\Http\Controllers\Admin\PaymentSettingController::class, 'index'])->name('admin.payment-settings');
    Route::post('/admin/payment-settings', [\App\Http\Controllers\Admin\PaymentSettingController::class, 'store'])->name('admin.payment-settings.store');
    Route::put('/admin/payment-settings/{paymentSetting}', [\App\Http\Controllers\Admin\PaymentSettingController::class, 'update'])->name('admin.payment-settings.update');
    Route::delete('/admin/payment-settings/{paymentSetting}', [\App\Http\Controllers\Admin\PaymentSettingController::class, 'destroy'])->name('admin.payment-settings.destroy');
    
    Route::get('/admin/referral-settings', [\App\Http\Controllers\Admin\ReferralSettingsController::class, 'index'])->name('admin.referral-settings');
    Route::post('/admin/referral-settings', [\App\Http\Controllers\Admin\ReferralSettingsController::class, 'store'])->name('admin.referral-settings.store');
    
    Route::get('/admin/api-settings', [\App\Http\Controllers\Admin\ApiSettingsController::class, 'index'])->name('admin.api-settings');
    Route::post('/admin/api-settings', [\App\Http\Controllers\Admin\ApiSettingsController::class, 'store'])->name('admin.api-settings.store');
    
    Route::get('/admin/referrals', [\App\Http\Controllers\Admin\ReferralController::class, 'index'])->name('admin.referrals');
    
    Route::get('/admin/support', [\App\Http\Controllers\Admin\SupportController::class, 'index'])->name('admin.support');
    Route::get('/admin/support/{ticket}', [\App\Http\Controllers\Admin\SupportController::class, 'show'])->name('admin.support.show');
    Route::post('/admin/support/{ticket}/reply', [\App\Http\Controllers\Admin\SupportController::class, 'reply'])->name('admin.support.reply');
    Route::post('/admin/support/{ticket}/close', [\App\Http\Controllers\Admin\SupportController::class, 'close'])->name('admin.support.close');
    Route::post('/admin/support/{ticket}/open', [\App\Http\Controllers\Admin\SupportController::class, 'open'])->name('admin.support.open');
    
    Route::get('/admin/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'show'])->name('admin.profile');
    Route::post('/admin/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'updateProfile'])->name('admin.profile.update');
    Route::post('/admin/profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('admin.profile.password');
    
    Route::get('/admin/site-settings', [\App\Http\Controllers\Admin\SiteSettingsController::class, 'index'])->name('admin.site-settings');
    Route::post('/admin/site-settings', [\App\Http\Controllers\Admin\SiteSettingsController::class, 'update'])->name('admin.site-settings.update');
    
    Route::get('/admin/banners', [\App\Http\Controllers\Admin\BannerController::class, 'index'])->name('admin.banners');
    Route::get('/admin/banners/create', [\App\Http\Controllers\Admin\BannerController::class, 'create'])->name('admin.banner.create');
    Route::get('/admin/banners/{banner}/edit', [\App\Http\Controllers\Admin\BannerController::class, 'edit'])->name('admin.banner.edit');
    Route::post('/admin/banners', [\App\Http\Controllers\Admin\BannerController::class, 'store'])->name('admin.banner.store');
    Route::put('/admin/banners/{banner}', [\App\Http\Controllers\Admin\BannerController::class, 'update'])->name('admin.banner.update');
    Route::delete('/admin/banners/{banner}', [\App\Http\Controllers\Admin\BannerController::class, 'destroy'])->name('admin.banner.destroy');
    Route::get('/admin/banners/{banner}/toggle', [\App\Http\Controllers\Admin\BannerController::class, 'toggle'])->name('admin.banner.toggle');
    
    Route::get('/admin/page-sections', [\App\Http\Controllers\Admin\PageSectionController::class, 'index'])->name('admin.page-sections');
    Route::post('/admin/page-sections/{section}', [\App\Http\Controllers\Admin\PageSectionController::class, 'update'])->name('admin.page-sections.update');
});
