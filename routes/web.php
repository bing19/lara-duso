<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/'. App\Http\Middleware\LocaleMiddleware::$mainLanguage);
});

Route::get('/in/{city}', function () {
    return redirect('/' . App\Http\Middleware\LocaleMiddleware::$mainLanguage, 301);
});

Route::group(['prefix' => App\Http\Middleware\LocaleMiddleware::getLocale()], function(){
	Auth::routes();
	Route::get('/', 'MainController@main');
	Route::get('/in/{city}', function () {
		return redirect('/' . App::getLocale(), 301);
	});
	Route::get('/product/{slug}', 'MainController@product');
	Route::get('/brands', 'MainController@brands');
	Route::get('/brands/{brand}', 'MainController@brand');
	Route::get('/embed/{slug}', 'MainController@product');
	Route::get('/products/{category}/{child}/{lvl3}', 'MainController@catalog');
	Route::get('/products/{category}/{child}', 'MainController@catalog');
	Route::get('/products/{category}', 'MainController@catalog');
	Route::get('/products', 'MainController@catalog');
	Route::get('/search/{request}', 'MainController@search');
	Route::get('/outlet', 'MainController@outlet');

	Route::get('/blog', 'PagesController@blog');
	Route::get('/blog/{post}', 'PagesController@blogPost');
	Route::get('/posts/search', 'PagesController@search');
	Route::get('/posts/tagged/{tag}', 'PagesController@tagged');
	
	Route::get('/about-us', 'PagesController@page');
	Route::get('/learning', 'PagesController@page');
	Route::get('/service', 'PagesController@page');
	Route::get('/work', 'PagesController@page');
	Route::get('/consulting', 'PagesController@consulting');
	Route::get('/consulting/salon-krasotyi-pod-klyuch', 'PagesController@key');
	Route::get('/consulting/spa-salon-pod-klyuch', 'PagesController@spa');
	Route::get('/consulting/kosmetologicheskij-czentr-pod-klyuch', 'PagesController@center');

	Route::get('/sign-in', 'MainController@signIn');
	Route::get('/sign-up', 'MainController@signIn');
	Route::get('/password-reset', 'MainController@resetPass');

	Route::get('/cart', 'MainController@cartPage');
	Route::get('/cart/checkout', 'MainController@checkout');
	Route::get('/wishlist', 'MainController@wishlist');
	Route::get('/compare', 'MainController@compare');
	Route::get('/order/thank-you/{id}', 'MainController@orderThanx');
	Route::get('/contact-us', 'MainController@contactUs');
	Route::get('/promo', 'MainController@promo');
	Route::get('/promo/{link}', 'MainController@promo');

	Route::post('/service/new-request', 'MainController@requestForm');
	Route::post('/contact-us', 'MainController@contactUsForm');
	Route::post('/contact-us-review', 'MainController@contactUsFormReview');
	Route::post('/callback', 'MainController@callbackForm');
	Route::post('/sub-categories', 'MainController@getSubCategories');
	Route::post('/cart/{quantity}/{link}/{tkn}', 'MainController@cart');
	Route::post('/cart-update/{tkn}', 'MainController@cartUpdate');
	Route::post('/cart-modal-update/{tkn}', 'MainController@cartModalUpdates');
	Route::post('/cart-page-update/{tkn}', 'MainController@cartPageUpdates');
	Route::post('/cart-quantity/{tkn}', 'MainController@cartQuantity');
	Route::post('/cart-remove/{tkn}', 'MainController@cartRemove');
	Route::post('/wishes/{tkn}', 'MainController@wishCount');
	Route::post('/wishlist/{tkn}', 'MainController@wishes');
	Route::post('/get-wishes/{tkn}', 'MainController@getWishes');
	Route::post('/check-wishes/{tkn}', 'MainController@checkWishes');
	Route::post('/remove-wish/{tkn}', 'MainController@wishRemove');
	Route::post('/move-wish-to-cart/{tkn}', 'MainController@wishMove');
	Route::post('/check-compare/{tkn}', 'MainController@checkCompares');
	Route::post('/compare/{tkn}', 'MainController@prodCompare');
	Route::post('/deals/new', 'MainController@newDeal');
	Route::post('/add-comment', 'MainController@newComment')->middleware('throttle:5,10');
	Route::post('/rate', 'MainController@newRate')->middleware('throttle:10,10');
	Route::post('/subscribe', 'MainController@subscribe');
	Route::post('/get-sub-cats-mobile', 'MainController@getSubCatsById');
	Route::post('/live-search/{request}', 'MainController@liveSearch');

	Route::group(['prefix' => 'account'], function(){
		Route::get('/profile/{token}', 'MainController@prepareAccount');
		Route::get('/my-profile', 'MainController@account');
		Route::get('/order-history', 'MainController@orderHistory');
		Route::get('/order/{id}', 'MainController@orderEdit');
		Route::get('/edit-profile', 'MainController@profileEdit');
		Route::get('/password-change', 'MainController@passwordChange');
		Route::get('/addresses', 'MainController@addresses');
		Route::get('/addresses/edit/{id}', 'MainController@editAddress');

		Route::post('/edit-profile', 'MainController@editProfileForm');
		Route::post('/password-change', 'MainController@passwordChangeForm');
		
	});
});

Route::get('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/password/reset', function () {
	if (Auth::check()) {
		return redirect('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/account/my-profile');
	}
	return redirect('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/password-reset');
});

Route::get('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/login', function () {
	if (Auth::check()) {
		return redirect('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/account/my-profile');
	}
	return redirect('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/sign-in');
});

Route::get('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/register', function () {
	if (Auth::check()) {
		return redirect('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/account/my-profile');
	}
	return redirect('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/sign-up');
});

Route::get('/home', function () {
	if (Auth::check()) {
		return redirect('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/account/my-profile');
	}
	return redirect('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/sign-in');
});

Route::get('/' . App\Http\Middleware\LocaleMiddleware::getLocale() . '/in', function () {
	return redirect('/' . App\Http\Middleware\LocaleMiddleware::getLocale(), 301);
});

Route::get('/locale/{lang}', 'LanguageController@locale');
Route::get('/currency/{cur}', 'MainController@setCookieCur');
Route::get('/quick/{slug}', 'MainController@quick');
Route::post('/actions', 'MainController@actions');
