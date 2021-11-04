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

Route::get('/test', function () {
    return view('welcome');
});

Route::get('/', 'MainController@index')->name('main.home');
Route::get('/home', 'MainController@index')->name('main.home');
Route::post('/contactuspost', 'MainController@contactuspost')->name('main.contactuspost');

Route::get('/under', 'MainController@under')->name('main.under');
Route::post('/fetchPackages', 'MainController@fetchPackages')->name('main.fetchPackages');
Route::post('/addTocart', 'MainController@addTocart')->name('main.addTocart');
Route::post('/removeFromcart', 'MainController@removeFromcart')->name('main.removeFromcart');
Route::post('/logMeIn', 'MainController@logMeIn')->name('main.logMeIn');
Route::post('/RegisterMe', 'MainController@RegisterMe')->name('main.RegisterMe');
Route::post('/Calculate', 'MainController@Calculate')->name('main.Calculate');



//User
//Dashboard

Auth::routes();

Route::get('/home', 'DashboardController@index')->name('home');
Route::get('/user/dashboard', ['as' => 'user.dashboard', 'uses' => 'DashboardController@index']);

//Verify

Route::get('user/verification/{code}/{id}', ['as' => 'user.verify', 'uses' => 'DashboardController@verify']);

//Password Reset
Route::get('/user/passwordreset', ['as' => 'user.passwordreset', 'uses' => 'DashboardController@passwordreset']);
Route::post('/user/resetpassword', ['as' => 'user.resetpassword', 'uses' => 'DashboardController@resetpassword']);

Route::get('/user/profilesettings', ['as' => 'user.profilesettings', 'uses' => 'DashboardController@profilesettings']);
Route::post('/user/updateprofile', ['as' => 'user.updateprofile', 'uses' => 'DashboardController@updateprofile']);
Route::get('/user/profile', ['as' => 'user.profile', 'uses' => 'DashboardController@profile']);

//Packages
Route::get('/user/packages', ['as' => 'user.packages', 'uses' => 'UserPackagesController@index']);
Route::post('/user/fetchpackages', ['as' => 'user.fetchpackages', 'uses' => 'UserPackagesController@fetch']);
Route::post('/user/addTocart', ['as' => 'user.addTocart', 'uses' => 'UserPackagesController@addTocart']);
Route::post('/user/removeFromcart', ['as' => 'user.removeFromcart', 'uses' => 'UserPackagesController@removeFromcart']);
Route::post('/user/Calculate', ['as' => 'user.Calculate', 'uses' => 'UserPackagesController@Calculate']);
Route::get('/user/cart', ['as' => 'user.cart', 'uses' => 'UserPackagesController@cart']);
Route::get('/user/checkout', ['as' => 'user.checkout', 'uses' => 'UserPackagesController@checkout']);
Route::post('/user/pay', ['as' => 'user.pay', 'uses' => 'UserPackagesController@pay']);
Route::get('/user/record', ['as' => 'user.record', 'uses' => 'UserPackagesController@record']);
Route::get('/user/transactions', ['as' => 'user.transactions', 'uses' => 'UserPackagesController@transactions']);
Route::get('/user/transactions', ['as' => 'user.transactions', 'uses' => 'UserPackagesController@transactions']);
Route::get('/user/invoice/{order_id}', ['as' => 'user.invoice', 'uses' => 'UserPackagesController@invoice']);
Route::get('/user/start/{order_id}', ['as' => 'user.start', 'uses' => 'UserPackagesController@start']);
Route::get('/user/balance/{order_id}', ['as' => 'user.balance', 'uses' => 'UserPackagesController@balance']);
Route::post('/user/balanceup', ['as' => 'user.balanceup', 'uses' => 'UserPackagesController@balanceup']);
Route::get('/user/cv/{category_id}/{order_id}', ['as' => 'user.cv', 'uses' => 'UserPackagesController@cv']);
Route::post('/user/uploadcvfile', ['as' => 'user.uploadcvfile', 'uses' => 'UserPackagesController@uploadcvfile']);
Route::post('/user/deleteuploadcvfile', ['as' => 'user.deleteuploadcvfile', 'uses' => 'UserPackagesController@deleteuploadcvfile']);























//Admin Area

Route::group(['prefix'=>'admin'], function() {

// Login Routes...
Route::get('login', ['as' => 'admin.login', 'uses' => 'AdminAuth\LoginController@showLoginForm']);

 Route::post('login', ['uses' => 'AdminAuth\LoginController@login']);

 Route::post('logout', ['as' => 'admin.logout', 'uses' => 'AdminAuth\LoginController@logout']);


// Password Reset Routes...
Route::get('password/reset', ['as' => 'admin.password.request', 'uses' => 'AdminAuth\ForgotPasswordController@showLinkRequestForm']);


Route::post('password/email', ['as' => 'admin.password.email', 'uses' => 'AdminAuth\ForgotPasswordController@sendResetLinkEmail']);


Route::get('password/reset/{token}', ['as' => 'admin.password.reset', 'uses' => 'AdminAuth\ResetPasswordController@showResetForm']);


Route::post('password/reset', ['uses' => 'AdminAuth\ResetPasswordController@reset']);


//Dashboard
Route::get('dashboard', ['as' => 'admin.dashboard', 'uses' => 'AdminDashboardController@index']);


//Testimony
Route::get('testimony/view', ['as' => 'admin.testimony.view', 'uses' => 'TestimonyController@index']);
Route::get('testimony/create', ['as' => 'admin.testimony.create', 'uses' => 'TestimonyController@create']);
Route::post('testimony/upload', ['as' => 'admin.testimony.upload', 'uses' => 'TestimonyController@upload']);
Route::post('testimony/delete', ['as' => 'admin.testimony.delete', 'uses' => 'TestimonyController@delete']);
Route::get('testimony/edit/{id}', ['as' => 'admin.testimony.edit', 'uses' => 'TestimonyController@edit']);
Route::post('testimony/update', ['as' => 'admin.testimony.update', 'uses' => 'TestimonyController@update']);



	//Category
Route::get('category/view', ['as' => 'admin.category.view', 'uses' => 'CategoryController@index']);
Route::get('category/create', ['as' => 'admin.category.create', 'uses' => 'CategoryController@create']);
Route::post('category/upload', ['as' => 'admin.category.upload', 'uses' => 'CategoryController@upload']);
Route::get('category/edit/{id}', ['as' => 'admin.category.edit', 'uses' => 'CategoryController@edit']);
Route::post('category/update', ['as' => 'admin.category.update', 'uses' => 'CategoryController@update']);
Route::post('category/deactivate', ['as' => 'admin.category.deactivate', 'uses' => 'CategoryController@deactivate']);
Route::post('category/activate', ['as' => 'admin.category.activate', 'uses' => 'CategoryController@activate']);


//Packages
Route::get('package/view', ['as' => 'admin.package.view', 'uses' => 'PackagesController@index']);
Route::get('package/create', ['as' => 'admin.package.create', 'uses' => 'PackagesController@create']);
Route::post('package/upload', ['as' => 'admin.package.upload', 'uses' => 'PackagesController@upload']);
Route::get('package/edit/{id}', ['as' => 'admin.package.edit', 'uses' => 'PackagesController@edit']);
Route::post('package/update', ['as' => 'admin.package.update', 'uses' => 'PackagesController@update']);
Route::post('package/deactivate', ['as' => 'admin.package.deactivate', 'uses' => 'PackagesController@deactivate']);
Route::post('package/activate', ['as' => 'admin.package.activate', 'uses' => 'PackagesController@activate']);


//Coupon
Route::get('coupon/view', ['as' => 'admin.coupon.view', 'uses' => 'CouponController@index']);
Route::get('coupon/create', ['as' => 'admin.coupon.create', 'uses' => 'CouponController@create']);
Route::post('coupon/upload', ['as' => 'admin.coupon.upload', 'uses' => 'CouponController@upload']);









});


