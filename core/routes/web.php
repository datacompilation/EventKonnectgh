<?php

use Illuminate\Support\Facades\Route;

Route::get('/clear', function(){
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
});


// User Support Ticket
Route::controller('TicketController')->prefix('ticket')->name('ticket.')->group(function () {
    Route::get('/', 'supportTicket')->name('index');
    Route::get('new', 'openSupportTicket')->name('open');
    Route::post('create', 'storeSupportTicket')->name('store');
    Route::get('view/{ticket}', 'viewTicket')->name('view');
    Route::post('reply/{id}', 'replyTicket')->name('reply');
    Route::post('close/{id}', 'closeTicket')->name('close');
    Route::get('download/{attachment_id}', 'ticketDownload')->name('download');
});

Route::get('app/deposit/confirm/{hash}', 'Gateway\PaymentController@appDepositConfirm')->name('deposit.app.confirm');

Route::controller('SiteController')->group(function () {
    Route::post('/subscribe', 'addSubscriber')->name('subscribe');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit');
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');

    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');

    Route::get('blog', 'blogs')->name('blog');
    Route::get('blog/{slug}', 'blogDetails')->name('blog.details');

    Route::get('policy/{slug}', 'policyPages')->name('policy.pages');

    Route::get('placeholder-image/{size}', 'placeholderImage')->withoutMiddleware('maintenance')->name('placeholder.image');
    Route::get('maintenance-mode','maintenance')->withoutMiddleware('maintenance')->name('maintenance');

    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');
    Route::get('/gig/{id}/overview', [GigController::class, 'showGigOverview'])->name('gig.overview');
});

Route::controller('GigController')->prefix('gig')->name('gig.')->group(function () {
    Route::get('index', 'index')->name('index');
    Route::get('explore/{id}', 'details')->name('explore');
    Route::get('owner-profile/{id}', 'profile')->name('owner.profile');
    Route::get('owner-portfolio/{id}', 'portfolio')->name('owner.portfolio');
    Route::get('portfolio-details/{id}', 'portfolioDetails')->name('owner.portfolio.details');
    Route::get('sub2category/{id}', 'sub2categoryWise')->name('sub2categories');
    Route::get('subcategory/{id}', 'subcategoryWise')->name('subcategories');
    Route::get('category/{id}', 'categoryWise')->name('categories');
    Route::get('review/{id}', 'reviews')->name('reviews');
    Route::get('my-gig-review/{id}', 'gigsReviews')->name('my.reviews');
    Route::get('/gig/{id}/overview', [GigController::class, 'showGigOverview'])->name('gig.overview');
});

Route::middleware('admin')->group(function () {
    // Users Manager
    Route::controller(ManageUsersController::class)->name('admin.users.')->prefix('users')->group(function () {
        Route::get('/', 'allUsers')->name('user'); // This defines the index route
        // Other user routes...
    });
});

Route::get('/verification', function () {
    return view('verification');
})->name('verification.page');


use App\Http\Controllers\ManageUsersController;

// Other routes...

Route::post('/users/{id}/verify', [ManageUsersController::class, 'verifyUser '])->name('users.verify');


Route::group(['middleware' => ['auth', 'check.kyc']], function () {
    Route::get('/verification', [UserController::class, 'home'])->name('verification.page');
    // Add other routes that require KYC verification here
});
