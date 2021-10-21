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



});
