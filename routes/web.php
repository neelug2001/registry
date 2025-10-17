<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Frontend\FHomeController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DomainSearchController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DnsController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/', [FHomeController::class, 'index'])->name('home');


Route::get('/home', [FHomeController::class, 'index'])->name('home');

Route::get('/signup', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/signup', [RegisterController::class, 'register'])->name('register.store');



Route::get('verify', [RegisterController::class,'showVerifyForm'])->name('verification.form');
Route::post('verify', [RegisterController::class,'verify'])->name('verification.verify');



Route::get('verification/resend', [RegisterController::class,'resend'])->name('verification.resend')->middleware('throttle:3,1');

Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('/admin/login', [AdminController::class, 'authenticate'])->name('admin.login.authenticate');

Route::middleware(['auth:admin'])->group(function () {
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/logs', [AdminController::class, 'showLog'])->name('admin.logs');
    Route::post('admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/documents', [DocumentController::class, 'index'])->name('admin.documents.index');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('admin.documents.create'); 
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store'); 
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('admin.documents.edit'); 
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('admin.documents.update'); 
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('admin.documents.destroy'); 
   
    Route::get('/admin/documents/pending', [DocumentController::class, 'pending'])->name('admin.documents.pending');
    Route::post('/admin/documents/verify/{id}', [DocumentController::class, 'verify'])->name('admin.documents.verify');
    
    Route::get('/admin/domain-details', [App\Http\Controllers\AdminController::class, 'showAllDomainsForAdmin'])->name('admin.domain.details');

});


Route::get('/login', [RegisterController::class, 'showLoginForm'])->name('login');
Route::post('/login', [RegisterController::class, 'login'])->name('login.authenticate');
Route::post('/logout', [RegisterController::class, 'logout'])->name('logout');




Route::get('auth/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);



Route::get('/forgot-password', [RegisterController::class, 'showLinkRequestForm'])
->name('password.request');

Route::post('/forgot-password', [RegisterController::class, 'sendResetLinkEmail'])
->name('password.email');

Route::get('/reset-password/{token}', [RegisterController::class, 'showResetForm'])
->name('password.reset');

Route::post('/reset-password', [RegisterController::class, 'reset'])
->name('password.update');


Route::middleware(['auth'])->group(function () {
Route::get('/2fa/setup', [TwoFactorController::class, 'show2FASetup'])->name('2fa.setup');
Route::post('/2fa/verify', [TwoFactorController::class, 'verify2FA'])->name('2fa.verify');
Route::post('/2fa/lost-phone/verify-email', [TwoFactorController::class, 'verifyEmailForLostPhone'])->name('verify.email');
Route::get('/otp', [TwoFactorController::class, 'showOTPPage'])->name('otp.enter');
Route::post('/verify-otp', [TwoFactorController::class, 'verifyOTP'])->name('otp.verify');
Route::get('/2fa/permission', [TwoFactorController::class, 'show'])->name('2fa.permission');
Route::post('/2fa/permission', [TwoFactorController::class, 'store'])->name('2fa.permission.store');

//domain related routes
Route::get('/search', [DomainSearchController::class, 'searchForm']);
Route::post('/search', [DomainSearchController::class, 'searchDomain'])->name('domain.search');
// Route::get('/payment/{domain}', [DomainSearchController::class, 'proceedToPayment'])->name('domain.payment');


Route::get('/domain/payment', [DomainSearchController::class, 'proceedToPayment'])->name('domain.payment');

Route::post('/domain/payment', [DomainSearchController::class, 'proceedToPayment'])->name('domain.payment');

Route::post('/domain/payment/complete', [PaymentController::class, 'completePayment'])->name('payment.complete');
Route::post('/razorpay/createOrder', [PaymentController::class, 'createRazorpayOrder'])->name('razorpay.createOrder');

Route::get('/thankyoupage', [PaymentController::class, 'thankyoupage'])->name('thankyoupage');

Route::get('/user/documents', [DocumentController::class, 'showDocumentsList'])->name('user.documents');
 Route::put('/documents/update/{id}', [DocumentController::class, 'userdocupdate'])->name('documents.update');
Route::post('/reuse-documents', [DocumentController::class, 'reuse'])->name('documents.reuse');

Route::post('/documents/upload', [DocumentController::class, 'uploadDocuments'])->name('documents.upload');
// Route to show all domain details
Route::get('/domain-details', [HomeController::class, 'showDomainDetails'])->name('domain.details');


Route::post('/documents/upload-or-reuse', [DocumentController::class, 'uploadOrReuse'])->name('documents.uploadOrReuse');
});


Route::middleware(['auth'])->group(function () {
Route::get('/index', [HomeController::class, 'index'])->name('index');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
Route::get('/profile/enable_authentication', [ProfileController::class, 'enable_authentication'])->name('enable_authentication');
Route::post('/toggle-2fa', [TwoFactorController::class, 'toggle2FA'])->name('toggle.2fa');

});


// Routes in web.php

Route::get('admin/add-offer', [PageController::class, 'index'])->name('admin.add-offer');
Route::post('admin/add-offer', [PageController::class, 'store']);
Route::get('admin/edit-offer/{id}', [PageController::class, 'edit'])->name('admin.edit-offer');

Route::put('admin/edit-offer/{id}', [PageController::class, 'update'])->name('admin.update-offer');

Route::delete('admin/delete-offer/{id}', [PageController::class, 'destroy'])->name('admin.delete-offer');



Route::prefix('admin')->middleware('auth:admin')->group(function() {
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::get('/edit-order/{id}', [OrderController::class, 'edit'])->name('admin.edit-order');
    Route::delete('/delete-order/{id}', [OrderController::class, 'destroy'])->name('admin.delete-order');
});

Route::get('/user/orders', [OrderController::class, 'showUserOrders'])->name('user.orders');

Route::post('documents/{uploadId}/new', [DocumentController::class, 'storeNewDocument'])->name('documents.storeNewDocument');




//Ernet routes

Route::post('checkDomainAvailability', [DomainSearchController::class, 'checkDomainAvailability'])->name('checkDomainAvailability');
Route::post('checkDomainAvailabilityuser', [DomainSearchController::class, 'checkDomainAvailabilityuser'])->name('checkDomainAvailabilityuser');

Route::post('/apply-domain-agreement', [DomainSearchController::class, 'applyDomainAgreement'])->name('apply-domain-agreement');
Route::post('/domain/payment', [DomainSearchController::class, 'proceedToPayment'])->name('domain.payment');
Route::post('/create-razorpay-order', [PaymentController::class, 'createOrder']);
Route::post('/verify-razorpay-payment', [PaymentController::class, 'verifyPayment']);


 Route::get('/dns/manage/{domain}', [DnsController::class, 'show'])->name('dns.manage');
    Route::post('/dns/manage/{domain}', [DnsController::class, 'save'])->name('dns.save');
