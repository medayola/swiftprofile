<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

//User
//Auth
Route::post('/v1/user/login', 'Api\User\AuthController@login');
Route::post('/v1/user/register', 'Api\User\AuthController@register');
Route::get('/v1/user/getcountries', 'Api\User\AuthController@getcountries');
Route::post('/v1/user/accountactivation', 'Api\User\AuthController@accountActivation');
Route::post('/v1/user/passwordresetrequest', 'Api\User\AuthController@passwordresetrequest');
Route::post('/v1/user/verifyforgetpasswordotp', 'Api\User\AuthController@verifyForgetpasswordotp');
Route::post('/v1/user/forgetpassword', 'Api\User\AuthController@forgetPassword');
Route::post('/v1/user/changeemailaddress', 'Api\User\AuthController@changeEmailAddress');



Route::group(['middleware' => 'auth.jwt'], function () {
    Route::post('/v1/user/logout', 'Api\User\AuthController@logout');
    Route::get('/v1/user', 'Api\User\AuthController@getAuthUser');
    Route::get('/v1/user/sendverificationcode', 'Api\User\AuthController@sendverificationcode');
    Route::get('/v1/user/categories/list', 'Api\User\categoriesAndPackagesController@categoriesList');
    Route::post('/v1/user/packages/list', 'Api\User\categoriesAndPackagesController@packagesList');


    ///





    ///
});