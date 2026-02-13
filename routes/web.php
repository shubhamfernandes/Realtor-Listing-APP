<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ListingOfferController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NotificationSeenController;
use App\Http\Controllers\RealtorListingAcceptController;
use App\Http\Controllers\RealtorListingController;
use App\Http\Controllers\RealtorListingImageController;
use App\Http\Controllers\UserAccountController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

// Route::get('/', function () {
//     return inertia('Index/Index');
// });


Route::get('/',[IndexController::class,'index']);

Route::get('/hello',[IndexController::class,'show'])->name('show');



Route::resource('listing', ListingController::class)
  ->only(['index', 'show']);

Route::resource('listing.offer', ListingOfferController::class)
    ->only(['store'])
    ->middleware('auth');

Route::resource('notification',NotificationController::class)
->only(['index'])
->middleware('auth');

Route::put('notification/{notification}',NotificationSeenController::class)
->name('notification.seen')
->middleware('auth');

Route::get('login', [AuthController::class, 'create'])->name('login');

Route::post('login', [AuthController::class, 'store'])->name('login.store');

Route::delete('login', [AuthController::class, 'destroy'])->name('logout');


Route::get('/email/verify', function () {
    return inertia('Auth/VerifyEmail');
})->middleware('auth')->name('verification.notice');



Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
      return redirect()->route('listing.index')->with('success','Email was Verified');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('success', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');


Route::get('register', [UserAccountController::class, 'create'])->name('register');
Route::post('register', [UserAccountController::class, 'store'])->name('register.store');

Route::prefix('realtor')
->name('realtor.')
->middleware(['auth','verified'])
->group(function () {


     Route::name('listing.restore')
      ->put(
        'listing/{listing}/restore',
        [RealtorListingController::class, 'restore']
      )->withTrashed();

    Route::resource('listing', RealtorListingController::class)
      // ->only(['index', 'destroy', 'edit', 'update', 'create', 'store'])
      ->withTrashed();

   Route::put('offer/{offer}/accept', RealtorListingAcceptController::class)
    ->name('offer.accept');

  Route::resource('listing.image', RealtorListingImageController::class)
    ->only(['create', 'store','destroy']);
});
