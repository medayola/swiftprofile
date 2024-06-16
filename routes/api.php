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
    //Auth
    Route::post('/v1/user/logout', 'Api\User\AuthController@logout');
    Route::get('/v1/user', 'Api\User\AuthController@getAuthUser');
    Route::get('/v1/user/sendverificationcode', 'Api\User\AuthController@sendverificationcode');

    //Categories
    Route::get('/v1/user/categories/list', 'Api\User\categoriesAndPackagesController@categoriesList');
    //Packages
    Route::post('/v1/user/packages/list', 'Api\User\categoriesAndPackagesController@packagesList');
    Route::get('/v1/user/packages/details/{id}', 'Api\User\categoriesAndPackagesController@getPackageDetails');
    Route::get('/v1/user/packages/category/{id}', 'Api\User\categoriesAndPackagesController@getPackagesByCatID');
    Route::get('/v1/user/packages/brint/courseoverview/{id}', 'Api\User\categoriesAndPackagesController@courseOverview');
    Route::get('/v1/user/packages/brint/course/cohorts/{id}', 'Api\User\categoriesAndPackagesController@courseCohorts');
    Route::get('/v1/user/packages/recommendedforyou', 'Api\User\categoriesAndPackagesController@recommendedforyou');
    Route::get('/v1/user/packages/popularcourses', 'Api\User\categoriesAndPackagesController@popularcourses');


    //Carts
    Route::post('/v1/user/cart/add', 'Api\User\cartAndPayment@addToCart');
    Route::post('/v1/user/cart/remove', 'Api\User\cartAndPayment@removeToCart');
    Route::get('/v1/user/cart/list', 'Api\User\cartAndPayment@cartList');


    //Record
    Route::get('/v1/user/order/record', 'Api\User\recordInvoiceTransactionHistoryController@record');
    Route::get('/v1/user/order/details/{id}', 'Api\User\recordInvoiceTransactionHistoryController@orderDetails');


    //Transaction
    Route::get('/v1/user/transaction/history', 'Api\User\recordInvoiceTransactionHistoryController@transactionHistory');
    Route::get('/v1/user/transaction/details/{id}', 'Api\User\recordInvoiceTransactionHistoryController@transactionDetails');


    //Videos
    Route::get('/v1/user/video/categories', 'Api\User\myCourseVideoandCertController@videoCategories');
    Route::get('/v1/user/video/list/{package_id}/{calender_id}', 'Api\User\myCourseVideoandCertController@videoList');
    Route::get('/v1/user/video/{video_id}/{order_id}', 'Api\User\myCourseVideoandCertController@video');

    //Alt Videos
    Route::get('/v1/user/altvideo/categories', 'Api\User\myCourseVideoandCertController@altvideoCategories');
    Route::get('/v1/user/altvideo/list/{package_id}/{calender_id}', 'Api\User\myCourseVideoandCertController@altvideoList');
    Route::get('/v1/user/altvideo/{video_id}', 'Api\User\myCourseVideoandCertController@altvideo');


    //Cert
    Route::get('/v1/user/certificateandbadges', 'Api\User\myCourseVideoandCertController@certificateandbadges');
    Route::get('/v1/user/certificateandbadges/generate/{order_id}/{package_id}', 'Api\User\myCourseVideoandCertController@certificateandbadgesGenerate');


    //My Courses
    Route::get('/v1/user/mycourses', 'Api\User\myCourseVideoandCertController@mycourses');
    Route::post('/v1/user/mycourses/setup', 'Api\User\myCourseVideoandCertController@courseSetup');



    //Account
    Route::post('/v1/user/account/update', 'Api\User\AccountController@update');
    Route::get('/v1/user/account/avatars', 'Api\User\AccountController@avatars');
    Route::post('/v1/user/account/profile/avatar/change', 'Api\User\AccountController@avatarChange');
    Route::post('/v1/user/account/profile/upload/picture', 'Api\User\AccountController@uploadPicture');
    Route::post('/v1/user/account/security/change/password', 'Api\User\AccountController@changePassword');



    //Resume
    Route::post('/v1/user/resume/upload', 'Api\User\ResumeController@uploadResume');
    Route::get('/v1/user/resume/uploaded/list', 'Api\User\ResumeController@listuploadedResume');
    Route::get('/v1/user/resume/downloadable/list', 'Api\User\ResumeController@listdownloadableResume');
    Route::post('/v1/user/resume/feedback/update', 'Api\User\ResumeController@feedbackUpdate');
    Route::post('/v1/user/resume/delete/uploded/resume', 'Api\User\ResumeController@deleteUploadedResume');
    //Manual resume



    //Community
    //Space

    Route::post('/v1/user/community/space/create', 'Api\User\CommunityController@create');
    Route::post('/v1/user/community/space/join', 'Api\User\CommunityController@join');
    Route::post('/v1/user/community/space/chat/send', 'Api\User\CommunityController@send');
    Route::get('/v1/user/community/space/chat/fetch/{id}', 'Api\User\CommunityController@fetchMessages');
    Route::post('/v1/user/community/space/chat/edit', 'Api\User\CommunityController@editMessage');
    Route::get('/v1/user/community/space/chat/delete/{id}', 'Api\User\CommunityController@deleteMessage');
    Route::get('/v1/user/community/space/members/{id}', 'Api\User\CommunityController@members');
    Route::get('/v1/user/community/space/single/{id}', 'Api\User\CommunityController@spaceSingle');
    Route::post('/v1/user/community/space/myspaces', 'Api\User\CommunityController@myspaces');
    Route::post('/v1/user/community/space/spaces', 'Api\User\CommunityController@spaces');
    Route::post('/v1/user/community/space/edit', 'Api\User\CommunityController@editSpace');
    Route::post('/v1/user/community/space/delete', 'Api\User\CommunityController@deleteSpace');
    Route::post('/v1/user/community/space/leave', 'Api\User\CommunityController@leaveSpace');
    Route::post('/v1/user/community/space/removemember', 'Api\User\CommunityController@removeMemberSpace');







    //Feeds
    Route::post('/v1/user/community/feed/create', 'Api\User\CommunityController@feedCreate');
    Route::get('/v1/user/community/feed/{id}', 'Api\User\CommunityController@feed');
    Route::post('/v1/user/community/feed/myfeeds', 'Api\User\CommunityController@myFeeds');
    Route::post('/v1/user/community/feeds', 'Api\User\CommunityController@feeds');
    Route::post('/v1/user/community/feed/edit', 'Api\User\CommunityController@editFeed');
    Route::post('/v1/user/community/feed/delete', 'Api\User\CommunityController@deleteFeed');
    //feed Comment
    Route::post('/v1/user/community/feed/comment/reply', 'Api\User\CommunityController@reply');
    Route::post('/v1/user/community/feed/comment/edit', 'Api\User\CommunityController@editReply');
    Route::post('/v1/user/community/feed/comment/delete', 'Api\User\CommunityController@deleteReply');
    Route::get('/v1/user/community/feed/comments/{id}', 'Api\User\CommunityController@fetchComments');
    Route::get('/v1/user/community/feed/nestedcomments/{id}', 'Api\User\CommunityController@fetchnestedComments');




    //Placement
    Route::post('/v1/user/placement/create', 'Api\User\PlacementController@create');
    Route::get('/v1/user/placement/record', 'Api\User\PlacementController@record');
    Route::get('/v1/user/placement/details/{id}', 'Api\User\PlacementController@details');
    Route::get('/v1/user/placement/courseselection/addablecourses', 'Api\User\PlacementController@addablecourses');
    Route::post('/v1/user/placement/courseselection/add', 'Api\User\PlacementController@add');
    Route::post('/v1/user/placement/courseselection/remove', 'Api\User\PlacementController@remove');
    Route::get('/v1/user/placement/courseselection/list', 'Api\User\PlacementController@list');
    Route::post('/v1/user/placement/courseselection/store', 'Api\User\PlacementController@store');


    //Placement Payments
    //First
    Route::post('/v1/user/payment/placement/create-first-payment', 'Api\User\PlacementFirstPaymentController@create')->name('api.user.payment.placement.create-first-payment');
    Route::get('/v1/user/payment/placement/cancel-first-payment', 'Api\User\PlacementFirstPaymentController@cancel')->name('api.user.payment.placement.cancel-first-payment');
    Route::post('/v1/user/payment/placement/execute-first-payment', 'Api\User\PlacementFirstPaymentController@execute')->name('api.user.payment.placement.execute-first-payment');
    Route::get('/v1/user/payment/placement/success-first-payment', 'Api\User\PlacementFirstPaymentController@success')->name('api.user.payment.placement.success-first-payment');
    Route::get('/v1/user/payment/placement/error-first-payment', 'Api\User\PlacementFirstPaymentController@error')->name('api.user.payment.placement.error-first-payment');
    Route::get('/v1/user/payment/placement/first-payment-checkout/{id}', 'Api\User\PlacementFirstPaymentController@checkout')->name('api.user.payment.placement.first-payment-checkout');
    Route::post('/v1/user/payment/placement/coupon', 'Api\User\PlacementFirstPaymentController@coupon')->name('api.user.payment.placement.coupon');


    //Second
    Route::post('/v1/user/payment/placement/create-second-payment', 'Api\User\PlacementSecondPaymentController@create')->name('api.user.payment.placement.create-second-payment');
    Route::get('/v1/user/payment/placement/cancel-second-payment', 'Api\User\PlacementSecondPaymentController@cancel')->name('api.user.payment.placement.cancel-second-payment');
    Route::post('/v1/user/payment/placement/execute-second-payment', 'Api\User\PlacementSecondPaymentController@execute')->name('api.user.payment.placement.execute-second-payment');
    Route::get('/v1/user/payment/placement/success-second-payment', 'Api\User\PlacementSecondPaymentController@success')->name('api.user.payment.placement.success-second-payment');
    Route::get('/v1/user/payment/placement/error-second-payment', 'Api\User\PlacementSecondPaymentController@error')->name('api.user.payment.placement.error-second-payment');
    Route::get('/v1/user/payment/placement/second-payment-checkout/{id}', 'Api\User\PlacementSecondPaymentController@checkout')->name('api.user.payment.placement.second-payment-checkout');


    //Third
    Route::post('/v1/user/payment/placement/create-third-payment', 'Api\User\PlacementThirdPaymentController@create')->name('api.user.payment.placement.create-third-payment');
    Route::get('/v1/user/payment/placement/cancel-third-payment', 'Api\User\PlacementThirdPaymentController@cancel')->name('api.user.payment.placement.cancel-third-payment');
    Route::post('/v1/user/payment/placement/execute-third-payment', 'Api\User\PlacementThirdPaymentController@execute')->name('api.user.payment.placement.execute-third-payment');
    Route::get('/v1/user/payment/placement/success-third-payment', 'Api\User\PlacementThirdPaymentController@success')->name('api.user.payment.placement.success-third-payment');
    Route::get('/v1/user/payment/placement/error-third-payment', 'Api\User\PlacementThirdPaymentController@error')->name('api.user.payment.placement.error-third-payment');
    Route::get('/v1/user/payment/placement/third-payment-checkout/{id}', 'Api\User\PlacementThirdPaymentController@checkout')->name('api.user.payment.placement.third-payment-checkout');

    //Fourth
    Route::post('/v1/user/payment/placement/create-fourth-payment', 'Api\User\PlacementFourthPaymentController@create')->name('api.user.payment.placement.create-fourth-payment');
    Route::get('/v1/user/payment/placement/cancel-fourth-payment', 'Api\User\PlacementFourthPaymentController@cancel')->name('api.user.payment.placement.cancel-fourth-payment');
    Route::post('/v1/user/payment/placement/execute-fourth-payment', 'Api\User\PlacementFourthPaymentController@execute')->name('api.user.payment.placement.execute-fourth-payment');
    Route::get('/v1/user/payment/placement/success-fourth-payment', 'Api\User\PlacementFourthPaymentController@success')->name('api.user.payment.placement.success-fourth-payment');
    Route::get('/v1/user/payment/placement/error-fourth-payment', 'Api\User\PlacementFourthPaymentController@error')->name('api.user.payment.placement.error-fourth-payment');
    Route::get('/v1/user/payment/placement/fourth-payment-checkout/{id}', 'Api\User\PlacementFourthPaymentController@checkout')->name('api.user.payment.placement.fourth-payment-checkout');

    //Order pyamnets
    //First Payment

    Route::post('/v1/user/payment/order/create-first-payment', 'Api\User\OrderFirstPaymentController@create')->name('api.user.payment.order.create-first-payment');
    Route::get('/v1/user/payment/order/cancel-first-payment', 'Api\User\OrderFirstPaymentController@cancel')->name('api.user.payment.order.cancel-first-payment');
    Route::post('/v1/user/payment/order/execute-first-payment', 'Api\User\OrderFirstPaymentController@execute')->name('api.user.payment.order.execute-first-payment');
    Route::get('/v1/user/payment/order/success-first-payment', 'Api\User\OrderFirstPaymentController@success')->name('api.user.payment.order.success-first-payment');
    Route::get('/v1/user/payment/order/error-first-payment', 'Api\User\OrderFirstPaymentController@error')->name('api.user.payment.order.error-first-payment');
    Route::get('/v1/user/payment/order/first-payment-checkout/{id}', 'Api\User\OrderFirstPaymentController@checkout')->name('api.user.payment.order.first-payment-checkout');
    Route::post('/v1/user/payment/order/coupon', 'Api\User\OrderFirstPaymentController@coupon')->name('api.user.payment.order.coupon');


    //Balance
    Route::post('/v1/user/payment/order/create-balance-payment', 'Api\User\OrderBalancePaymentController@create')->name('api.user.payment.order.create-balance-payment');
    Route::get('/v1/user/payment/order/cancel-balance-payment', 'Api\User\OrderBalancePaymentController@cancel')->name('api.user.payment.order.cancel-balance-payment');
    Route::post('/v1/user/payment/order/execute-balance-payment', 'Api\User\OrderBalancePaymentController@execute')->name('api.user.payment.order.execute-balance-payment');
    Route::get('/v1/user/payment/order/success-balance-payment', 'Api\User\OrderBalancePaymentController@success')->name('api.user.payment.order.success-balance-payment');
    Route::get('/v1/user/payment/order/error-balance-payment', 'Api\User\OrderBalancePaymentController@error')->name('api.user.payment.order.error-balance-payment');
    Route::get('/v1/user/payment/order/balance-payment-checkout/{id}', 'Api\User\OrderBalancePaymentController@checkout')->name('api.user.payment.order.balance-payment-checkout');



    //Second Payment
    Route::post('/v1/user/payment/order/create-second-payment', 'Api\User\OrderSecondPaymentController@create')->name('api.user.payment.order.create-second-payment');
    Route::get('/v1/user/payment/order/cancel-second-payment', 'Api\User\OrderSecondPaymentController@cancel')->name('api.user.payment.order.cancel-second-payment');
    Route::post('/v1/user/payment/order/execute-second-payment', 'Api\User\OrderSecondPaymentController@execute')->name('api.user.payment.order.execute-second-payment');
    Route::get('/v1/user/payment/order/success-second-payment', 'Api\User\OrderSecondPaymentController@success')->name('api.user.payment.order.success-second-payment');
    Route::get('/v1/user/payment/order/error-second-payment', 'Api\User\OrderSecondPaymentController@error')->name('api.user.payment.order.error-second-payment');
    Route::get('/v1/user/payment/order/second-payment-checkout/{id}', 'Api\User\OrderSecondPaymentController@checkout')->name('api.user.payment.order.second-payment-checkout');



    //Third Payment
    Route::post('/v1/user/payment/order/create-third-payment', 'Api\User\OrderThirdPaymentController@create')->name('api.user.payment.order.create-third-payment');
    Route::get('/v1/user/payment/order/cancel-third-payment', 'Api\User\OrderThirdPaymentController@cancel')->name('api.user.payment.order.cancel-third-payment');
    Route::post('/v1/user/payment/order/execute-third-payment', 'Api\User\OrderThirdPaymentController@execute')->name('api.user.payment.order.execute-third-payment');
    Route::get('/v1/user/payment/order/success-third-payment', 'Api\User\OrderThirdPaymentController@success')->name('api.user.payment.order.success-third-payment');
    Route::get('/v1/user/payment/order/error-third-payment', 'Api\User\OrderThirdPaymentController@error')->name('api.user.payment.order.error-third-payment');
    Route::get('/v1/user/payment/order/third-payment-checkout/{id}', 'Api\User\OrderThirdPaymentController@checkout')->name('api.user.payment.order.third-payment-checkout');



    //Brint Payment
    Route::post('/v1/user/payment/brint/create-payment', 'Api\User\BrintPaymentController@create')->name('api.user.payment.brint.create-payment');
    Route::get('/v1/user/payment/brint/cancel-payment', 'Api\User\BrintPaymentController@cancel')->name('api.user.payment.brint.cancel-payment');
    Route::post('/v1/user/payment/brint/execute-payment', 'Api\User\BrintPaymentController@execute')->name('api.user.payment.brint.execute-payment');
    Route::get('/v1/user/payment/brint/success-payment', 'Api\User\BrintPaymentController@success')->name('api.user.payment.brint.success-payment');
    Route::get('/v1/user/payment/brint/error-payment', 'Api\User\BrintPaymentController@error')->name('api.user.payment.brint.error-payment');
    Route::get('/v1/user/payment/brint-payment-checkout/{id}', 'Api\User\BrintPaymentController@checkout')->name('api.user.payment.brint-payment-checkout');




    ///
});