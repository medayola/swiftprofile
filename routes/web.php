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

    //$string = '​Sim-only 500 ​| Internet 2500';
    // $pieces = explode(' ', $string);
    // $last_word = array_pop($pieces);
    // echo $last_word;
    //echo (10/100) * 909.5;

    // $fake = "2022-04-16";
    // $date = date('Y-m-d');

    // if ($fake == $date) {
    //     echo 'active';
    // }else if ($fake > $date) {
    //         echo 'active';
    // }else{
    //     echo 'due';
    // }

    //echo 450 - 360;


    // $word = ".";
    // $mystring = "The quick brown fox jumps over the lazy dog..";

    // // Test if string contains the word 
    // if (strpos($mystring, $word) !== false) {
    //     echo "Word Found!";
    // } else {
    //     echo "Word Not Found!";
    // }

    // $ip = getRealIpAddr();
    // $xml = json_decode(file_get_contents("http://ipinfo.io/{$ip}/json"));
    // return $xml->ip;

    // // $foo = 10;
    // // $bar = (bool)$foo;
    // // echo $bar;
    // $myString = "Africa/Lagos";

    // $strArray = explode('/', $myString);
    // echo $strArray[0];


    $ip = '102.89.47.116';
    $xml = json_decode(file_get_contents("https://api.ipgeolocation.io/ipgeo?apiKey=f5db6cd118f649c0978d737c6c1f4fbe&ip=$ip"));
    //echo $xml->country_code2;
    //print_r($xml);

    echo $base_url = config('app.url');

    // $strArray = explode('/', $xml->timezone);
    // $systems = PaymentSystem::where('abbr', $xml->country)->get();


    // $items = array("https://spbrintvideos.s3.eu-west-1.amazonaws.com/SP_IMAGES/01.png", "https://spbrintvideos.s3.eu-west-1.amazonaws.com/SP_IMAGES/02.png", "https://spbrintvideos.s3.eu-west-1.amazonaws.com/SP_IMAGES/03.png");
    // echo $items[array_rand($items)];

    //return 'h <br> e';
    // $char = (2.90 / 100) * 1.0 + 0.5;
    // return $charge = ceil($char);
});



Route::get('/nepa', function () {

    // $nepa_amount = 108200;
    // $cleaner_amount = 10000;
    // $full_payment_people = 19;
    // $half_payment_people = 4;
    // $additional_people = 4;

    // $nepa_division = $nepa_amount / $full_payment_people;
    // $cleaner_division = ceil($cleaner_amount / ($full_payment_people + $half_payment_people + $additional_people));
    // $half_division = $nepa_division / 2;
    // $half_multiply = $half_division * $half_payment_people;
    // $main_full_bill = $nepa_amount - $half_multiply;
    // $new_full_divition = $main_full_bill / $full_payment_people;


    // $our_bill = round($new_full_divition + $cleaner_division);
    // $their_bill = round($half_division + $cleaner_division);
    // $thier_division = round($their_bill / $half_payment_people);
    // $their_final_payment = $their_bill + $thier_division;


    // echo 'Our Bill: <s>N</s>' . number_format($our_bill) . '<br/>';
    // echo 'Their Bill: <s>N</s>' . number_format($their_final_payment) . '<br/>';
});






function getRealIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }

      if($ip != '127.0.0.1'){
        return $ip;
      }else{
        return '102.89.24.56';
      }
    //return $ip;
}








Route::get('/', 'MainController@index')->name('main.home');
Route::get('/home', 'MainController@index')->name('main.home');
Route::get('/packages', 'MainController@packages')->name('main.packages');
Route::get('/package/{name}', 'MainController@package')->name('main.package');
Route::post('/fetchPackages_page', 'MainController@fetchPackages_page')->name('main.fetchPackages_page');
Route::post('/contactuspost', 'MainController@contactuspost')->name('main.contactuspost');
Route::get('/contactus', 'MainController@contactus')->name('main.contactus');
Route::get('/aboutus', 'MainController@aboutus')->name('main.aboutus');
Route::get('/search/{name}', 'MainController@search')->name('main.search');

//Services
Route::get('/Career Consulting', 'MainController@Career')->name('main.Career');
Route::get('/Interview Preparation', 'MainController@Interview')->name('main.Interview');
Route::get('/Break into Tech', 'MainController@Tech')->name('main.Tech');

Route::post('/signup', 'MainController@signup')->name('main.signup');



Route::get('/under', 'MainController@under')->name('main.under');
Route::post('/fetchPackages', 'MainController@fetchPackages')->name('main.fetchPackages');
Route::post('/addTocart', 'MainController@addTocart')->name('main.addTocart');
Route::post('/removeFromcart', 'MainController@removeFromcart')->name('main.removeFromcart');
Route::post('/logMeIn', 'MainController@logMeIn')->name('main.logMeIn');
Route::post('/RegisterMe', 'MainController@RegisterMe')->name('main.RegisterMe');
Route::post('/Calculate', 'MainController@Calculate')->name('main.Calculate');
Route::post('/fetchcountries', 'MainController@fetchcountries')->name('main.fetchcountries');
Route::post('/isOnline', 'MainController@isOnline')->name('main.isOnline');
//Route::post('/user/isOnline', ['as' => 'user.isOnline', 'uses' => 'UserPackagesController@isOnline']);
Route::get('/survey/form/{link}', 'UserSurveyFormController@index')->name('main.survey.form.index');
Route::post('/survey/form/post', 'UserSurveyFormController@post')->name('main.survey.form.post');
Route::get('/trtg/event', 'MainController@trtgEvent')->name('main.trtg.event');
Route::post('/trtg/eventForm', 'MainController@eventForm')->name('main.trtg.eventForm');
Route::post('/locationChanger', 'MainController@locationChanger')->name('main.locationChanger');

Route::post('/resetPassword', 'MainController@resetPassword')->name('main.resetPassword');
Route::get('/reset/password/{token}', 'MainController@resetPasswordGet')->name('main.resetPasswordGet');
Route::post('/reset/passwordPost', 'MainController@passwordPost')->name('main.passwordPost');


///////////////////////////////////////Careers Sections///////////////////////////////////////////////
Route::get('/job-search', 'MainCareerController@jobSearch')->name('main.jobSearch');
Route::post('/job-search-list', 'MainCareerController@jobSearchList')->name('main.jobSearchList');
Route::get('/job-details/{title}/{id}', 'MainCareerController@jobDetails')->name('main.jobDetails');
Route::post('/job-apply', 'MainCareerController@jobApply')->name('main.jobApply');


////////////////////////Main Event///////////////////////////////////////////////////////////////////////////////////////////////////

Route::get('/event', 'MainEventController@event')->name('main.event');
Route::get('/event/{name}', 'MainEventController@events')->name('main.event.details');
Route::post('/event/registration', 'MainEventController@registration')->name('main.event.registration');
Route::post('/event/makeComment', 'MainEventController@makeComment')->name('main.event.makeComment');
Route::post('/event/getComments', 'MainEventController@getComments')->name('main.event.getComments');

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//Core Manaul Payment Email
Route::post('/core/manual/payment/email', 'MainController@coreManualPaymentEmail')->name('main.core.manual.payment.email');



///////////////////////



//User
//Dashboard

Auth::routes();

Route::get('/home', 'DashboardController@index')->name('home');
Route::get('/user/dashboard', ['as' => 'user.dashboard', 'uses' => 'DashboardController@index']);
Route::get('/user/mybrintvideos', ['as' => 'user.mybrintvideos', 'uses' => 'DashboardController@mybrintvideos']);
Route::get('/user/watch/{name}/{video_id}', ['as' => 'user.watch', 'uses' => 'DashboardController@watch']);

Route::get('/user/alt/brintvideos/{id}/{calender_id}', ['as' => 'user.alt.brintvideos', 'uses' => 'DashboardController@AltbrintVideos']);
Route::get('/user/brint/brintvideos/{id}/{calender_id}', ['as' => 'user.brint.brintvideos', 'uses' => 'DashboardController@BrintbrintVideos']);

Route::get('/user/package/login/{name}', ['as' => 'user.package.login', 'uses' => 'DashboardController@packageLogin']);

Route::get('/user/interviewprepvideos/{cohort_id}', ['as' => 'user.interviewprepvideos', 'uses' => 'DashboardController@interviewPrepVideos']);
Route::get('/user/interviewprepvideos/watch/{prep_id}/{cohort_id}', ['as' => 'user.interviewprepvideos.watch', 'uses' => 'DashboardController@interviewPrepVideosWatch']);

//Verify

Route::get('user/verification/{code}/{id}', ['as' => 'user.verify', 'uses' => 'DashboardController@verify']);

//Password Reset
Route::get('/user/passwordreset', ['as' => 'user.passwordreset', 'uses' => 'DashboardController@passwordreset']);
Route::post('/user/resetpassword', ['as' => 'user.resetpassword', 'uses' => 'DashboardController@resetpassword']);

Route::get('/user/profilesettings', ['as' => 'user.profilesettings', 'uses' => 'DashboardController@profilesettings']);
Route::post('/user/updateprofile', ['as' => 'user.updateprofile', 'uses' => 'DashboardController@updateprofile']);
Route::get('/user/profile', ['as' => 'user.profile', 'uses' => 'DashboardController@profile']);
Route::post('/user/changeavatar', ['as' => 'user.changeavatar', 'uses' => 'DashboardController@changeavatar']);

//My coupon
Route::get('/user/mycoupons', ['as' => 'user.mycoupons', 'uses' => 'DashboardController@mycoupons']);


//Packages

Route::post('/user/registerbrint', ['as' => 'user.registerbrint', 'uses' => 'BrintPaymentController@registerbrint']);
Route::get('/user/registerbrintstatus', ['as' => 'user.registerbrintstatus', 'uses' => 'BrintPaymentController@registerbrintstatus']);
Route::post('/user/freebtntregistration', ['as' => 'user.freebtntregistration', 'uses' => 'BrintPaymentController@freeBrintRegistration']);



Route::get('/user/packages', ['as' => 'user.packages', 'uses' => 'UserPackagesController@index']);
Route::get('/user/package/{name}', ['as' => 'user.package', 'uses' => 'UserPackagesController@package']);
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

Route::get('/user/secondpayment/{order_id}', ['as' => 'user.secondpayment', 'uses' => 'UserPackagesController@secondpayment']);
Route::post('/user/secondpaymentpay', ['as' => 'user.secondpaymentpay', 'uses' => 'UserPackagesController@secondpaymentpay']);

Route::get('/user/thirdpayment/{order_id}', ['as' => 'user.thirdpayment', 'uses' => 'UserPackagesController@thirdpayment']);

Route::post('/user/thirdpaymentpay', ['as' => 'user.thirdpaymentpay', 'uses' => 'UserPackagesController@thirdpaymentpay']);

////////////////////////////////////////////////////

Route::get('/user/brint/v1/{category_id}/{order_id}', ['as' => 'user.brint.v1', 'uses' => 'UserPackagesController@brint_v1']);
Route::post('/user/fetchcalender', ['as' => 'user.fetchcalender', 'uses' => 'UserPackagesController@fetchcalender']);

Route::post('/user/fetchtime', ['as' => 'user.fetchtime', 'uses' => 'UserPackagesController@fetchtime']);
Route::post('/user/brintsetup', ['as' => 'user.brintsetup', 'uses' => 'UserPackagesController@brintsetup']);


Route::get('/user/brint/v2/{package_id}/{category_id}/{order_id}', ['as' => 'user.brint.v2', 'uses' => 'UserBrintController@brint_v2']);

////////////////////////////////////////////////////////



Route::post('/user/balanceup', ['as' => 'user.balanceup', 'uses' => 'UserPackagesController@balanceup']);
Route::get('/user/cv/{category_id}/{order_id}', ['as' => 'user.cv', 'uses' => 'UserPackagesController@cv']);
Route::post('/user/uploadcvfile', ['as' => 'user.uploadcvfile', 'uses' => 'UserPackagesController@uploadcvfile']);
Route::post('/user/deleteuploadcvfile', ['as' => 'user.deleteuploadcvfile', 'uses' => 'UserPackagesController@deleteuploadcvfile']);






//Payment paypal
Route::post('/user/paypal', ['as' => 'user.paypal', 'uses' => 'PaymentController@paypal']);
Route::get('/user/status', ['as' => 'user.status', 'uses' => 'PaymentController@getPaymentStatus']);


Route::post('/user/halfpaypal', ['as' => 'user.halfpaypal', 'uses' => 'HalfPaymentController@halfpaypal']);
Route::get('/user/halfstatus', ['as' => 'user.halfstatus', 'uses' => 'HalfPaymentController@getPaymentStatus']);

Route::post('/user/secondpaypal', ['as' => 'user.secondpaypal', 'uses' => 'SecondPaymentController@secondpaypal']);
Route::get('/user/secondstatus', ['as' => 'user.secondstatus', 'uses' => 'SecondPaymentController@getPaymentStatus']);

Route::post('/user/thirdpaypal', ['as' => 'user.thirdpaypal', 'uses' => 'ThirdPaymentController@thirdpaypal']);
Route::get('/user/thirdstatus', ['as' => 'user.thirdstatus', 'uses' => 'ThirdPaymentController@getPaymentStatus']);


//////////////////////////////////

Route::post('/user/brintuploadfiles', ['as' => 'user.brintuploadfiles', 'uses' => 'UserBrintController@brintuploadfiles']);
Route::post('/user/deletebrintuploadfiles', ['as' => 'user.deletebrintuploadfiles', 'uses' => 'UserBrintController@deletebrintuploadfiles']);
Route::post('/user/resetsetup', ['as' => 'user.resetsetup', 'uses' => 'UserBrintController@resetsetup']);
Route::get('/user/brint/watch/{name}/{video_id}/{order_id}', ['as' => 'user.brint.watch', 'uses' => 'UserBrintController@watch']);


/////////////////////////////////////////////////////////////////////////////////////////////////


Route::post('/user/placement/create', ['as' => 'user.placement.create', 'uses' => 'UserPlacementController@create']);
Route::get('/user/placement/view', ['as' => 'user.placement.view', 'uses' => 'UserPlacementController@index']);
Route::get('/user/placement/index', ['as' => 'user.placement.index', 'uses' => 'UserPlacementController@indexCreate']);
Route::get('/user/placement/payment/{id}', ['as' => 'user.placement.payment', 'uses' => 'UserPlacementController@payment']);
Route::get('/user/placement/payment2/{id}', ['as' => 'user.placement.payment2', 'uses' => 'UserPlacementController@payment2']);
Route::get('/user/placement/payment3/{id}', ['as' => 'user.placement.payment3', 'uses' => 'UserPlacementController@payment3']);
Route::get('/user/placement/payment4/{id}', ['as' => 'user.placement.payment4', 'uses' => 'UserPlacementController@payment4']);
Route::get('/user/placement/payment5/{id}', ['as' => 'user.placement.payment5', 'uses' => 'UserPlacementController@payment5']);
Route::get('/user/placement/details/{id}', ['as' => 'user.placement.details', 'uses' => 'UserPlacementController@details']);
Route::post('/user/placement/package/add', ['as' => 'user.placement.package.add', 'uses' => 'UserPlacementController@add']);
Route::post('/user/placement/package/fetch', ['as' => 'user.placement.package.fetch', 'uses' => 'UserPlacementController@fetch']);
Route::post('/user/placement/package/remove', ['as' => 'user.placement.package.remove', 'uses' => 'UserPlacementController@remove']);
Route::post('/user/placement/package/submit', ['as' => 'user.placement.package.submit', 'uses' => 'UserPlacementController@submit']);
Route::post('/user/placement/package/upload', ['as' => 'user.placement.package.upload', 'uses' => 'UserPlacementController@upload']);
Route::post('/user/placement/package/delete', ['as' => 'user.placement.package.delete', 'uses' => 'UserPlacementController@delete']);



//Mybrintpackages
Route::post('/user/mybrintpackages/list', ['as' => 'user.mybrintpackages.list', 'uses' => 'MyBrintPackagesController@list']);
Route::get('/user/mybrintpackages', ['as' => 'user.mybrintpackages', 'uses' => 'MyBrintPackagesController@index']);
Route::get('/user/interviewprep/{id}', ['as' => 'user.interviewprep', 'uses' => 'MyBrintPackagesController@interviewprep']);
Route::post('/user/interviewprep/save', ['as' => 'user.interviewprep.save', 'uses' => 'MyBrintPackagesController@interviewprepSave']);



//My Resume Packages
Route::get('/user/myresumepackages', ['as' => 'user.myresumepackages', 'uses' => 'MyResumePackagesController@index']);




//placement Payment One
Route::post('/user/placement/paypal', ['as' => 'user.placement.paypal', 'uses' => 'UserPlacementPaymentOneController@paypal']);
Route::get('/user/placement/status', ['as' => 'user.placement.status', 'uses' => 'UserPlacementPaymentOneController@getPaymentStatus']);


//placement Payment Two
Route::post('/user/placement2/paypal', ['as' => 'user.placement2.paypal', 'uses' => 'UserPlacementPaymentTwoController@paypal']);
Route::get('/user/placement2/status', ['as' => 'user.placement2.status', 'uses' => 'UserPlacementPaymentTwoController@getPaymentStatus']);


//placement Payment Third
Route::post('/user/placement3/paypal', ['as' => 'user.placement3.paypal', 'uses' => 'UserPlacementPaymentThirdController@paypal']);
Route::get('/user/placement3/status', ['as' => 'user.placement3.status', 'uses' => 'UserPlacementPaymentThirdController@getPaymentStatus']);


//placement Payment Fourth
Route::post('/user/placement4/paypal', ['as' => 'user.placement4.paypal', 'uses' => 'UserPlacementPaymentFourthController@paypal']);
Route::get('/user/placement4/status', ['as' => 'user.placement4.status', 'uses' => 'UserPlacementPaymentFourthController@getPaymentStatus']);


//placement Payment Fifth
Route::post('/user/placement5/paypal', ['as' => 'user.placement5.paypal', 'uses' => 'UserPlacementPaymentFifthController@paypal']);
Route::get('/user/placement5/status', ['as' => 'user.placement5.status', 'uses' => 'UserPlacementPaymentFifthController@getPaymentStatus']);

//Badges 
Route::get('/user/brint/badges', ['as' => 'user.brint.badges', 'uses' => 'UserBrintController@badges']);
Route::get('/user/brint/badge/generate/{order_id}/{p_id}', ['as' => 'user.brint.badges.generate', 'uses' => 'UserGenerateCertController@generate']);





//Admin Area

Route::group(['prefix' => 'admin'], function () {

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
    Route::get('overview', ['as' => 'admin.overview', 'uses' => 'AdminDashboardController@overview']);


    Route::get('account/passwordsettings', ['as' => 'admin.account.passwordsettings', 'uses' => 'AdminDashboardController@passwordsettings']);
    Route::post('account/passwordupdate', ['as' => 'admin.account.passwordupdate', 'uses' => 'AdminDashboardController@passwordupdate']);
    Route::get('account/settings', ['as' => 'admin.account.settings', 'uses' => 'AdminDashboardController@accountsettings']);
    Route::post('account/update', ['as' => 'admin.account.update', 'uses' => 'AdminDashboardController@accountupdate']);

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
    Route::post('coupon/assign', ['as' => 'admin.coupon.assign', 'uses' => 'CouponController@assign']);

    //-----------Placement Coupon---------------//

    Route::get('placementcoupon/create', ['as' => 'admin.placementcoupon.create', 'uses' => 'CouponController@createPlacementCoupon']);
    Route::post('placementcoupon/upload', ['as' => 'admin.placementcoupon.upload', 'uses' => 'CouponController@uploadPlacementCoupon']);
    Route::get('placementcoupon/view', ['as' => 'admin.placementcoupon.view', 'uses' => 'CouponController@viewPlacementCoupon']);
    Route::post('placementcoupon/assign', ['as' => 'admin.placementcoupon.assign', 'uses' => 'CouponController@assignPlacementCoupon']);





    //AdminUserPackagesController
    Route::get('packages/record', ['as' => 'admin.user.packages.record', 'uses' => 'AdminUserPackagesController@index']);
    Route::get('packages/invoice/{order_id}', ['as' => 'admin.user.packages.invoice', 'uses' => 'AdminUserPackagesController@invoice']);
    Route::get('packages/start/{order_id}', ['as' => 'admin.user.packages.start', 'uses' => 'AdminUserPackagesController@start']);
    Route::get('packages/start/cv/{category_id}/{order_id}', ['as' => 'admin.user.packages.cv', 'uses' => 'AdminUserPackagesController@cv']);
    Route::post('adminuploadfile', ['as' => 'admin.user.packages.adminuploadfile', 'uses' => 'AdminUserPackagesController@adminuploadfile']);
    Route::post('deleteadminuploadfile', ['as' => 'admin.user.packages.deleteadminuploadfile', 'uses' => 'AdminUserPackagesController@deleteadminuploadfile']);
    Route::post('orderstatusupdate', ['as' => 'admin.user.packages.orderstatusupdate', 'uses' => 'AdminUserPackagesController@orderstatusupdate']);
    Route::post('deleteAll', ['as' => 'admin.user.packages.deleteAll', 'uses' => 'AdminUserPackagesController@deleteAll']);



    //UserAdminRecord

    Route::get('user', ['as' => 'admin.user.list', 'uses' => 'AdminUserController@index']);
    Route::post('deleteuser', ['as' => 'admin.user.delete', 'uses' => 'AdminUserController@delete']);
    Route::get('account/{id}', ['as' => 'admin.user.account', 'uses' => 'AdminUserController@account']);
    Route::post('updateaccount', ['as' => 'admin.user.updateaccount', 'uses' => 'AdminUserController@updateaccount']);
    Route::post('fetchUsers', ['as' => 'admin.user.fetchUsers', 'uses' => 'AdminUserController@fetchUsers']);
    Route::get('noOrderRecordUsers', ['as' => 'admin.user.noOrderRecordUsers', 'uses' => 'AdminUserController@noOrderRecordUsers']);

    //Admin Payment System
    Route::get('paymentsystem/view', ['as' => 'admin.paymentsystem.view', 'uses' => 'PaymentSystemController@index']);
    Route::get('paymentsystem/create', ['as' => 'admin.paymentsystem.create', 'uses' => 'PaymentSystemController@create']);
    Route::post('paymentsystem/upload', ['as' => 'admin.paymentsystem.upload', 'uses' => 'PaymentSystemController@upload']);
    Route::get('paymentsystem/edit/{id}', ['as' => 'admin.paymentsystem.edit', 'uses' => 'PaymentSystemController@edit']);
    Route::post('paymentsystem/update', ['as' => 'admin.paymentsystem.update', 'uses' => 'PaymentSystemController@update']);


    //Content Overiew
    Route::get('contentoverview/view', ['as' => 'admin.contentoverview.view', 'uses' => 'ContentController@index']);
    Route::get('contentoverview/create', ['as' => 'admin.contentoverview.create', 'uses' => 'ContentController@create']);
    Route::post('contentoverview/upload', ['as' => 'admin.contentoverview.upload', 'uses' => 'ContentController@upload']);
    Route::get('contentoverview/edit/{id}', ['as' => 'admin.contentoverview.edit', 'uses' => 'ContentController@edit']);
    Route::post('contentoverview/update', ['as' => 'admin.contentoverview.update', 'uses' => 'ContentController@update']);






    ///CalenderController
    Route::get('calender/view', ['as' => 'admin.calender.view', 'uses' => 'CalenderController@index']);
    Route::get('calender/create', ['as' => 'admin.calender.create', 'uses' => 'CalenderController@create']);
    Route::post('calender/upload', ['as' => 'admin.calender.upload', 'uses' => 'CalenderController@upload']);
    Route::get('calender/edit/{id}', ['as' => 'admin.calender.edit', 'uses' => 'CalenderController@edit']);
    Route::post('calender/update', ['as' => 'admin.calender.update', 'uses' => 'CalenderController@update']);
    ///AddTime
    Route::post('calender/addtime', ['as' => 'admin.calender.addtime', 'uses' => 'CalenderController@addtime']);
    Route::get('calender/viewaddedtimes/{id}', ['as' => 'admin.calender.viewaddedtimes', 'uses' => 'CalenderController@viewaddedtimes']);
    Route::get('calender/editaddedtime/{id}', ['as' => 'admin.calender.editaddedtime', 'uses' => 'CalenderController@editaddedtime']);
    Route::post('calender/updateaddedtime', ['as' => 'admin.calender.updateaddedtime', 'uses' => 'CalenderController@updateaddedtime']);

    Route::post('calender/access', ['as' => 'admin.calender.access', 'uses' => 'CalenderController@access']);
    Route::get('calender/reg/{id}', ['as' => 'admin.calender.reg', 'uses' => 'CalenderController@Regs']);

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////

    Route::get('brint/videoupload', ['as' => 'admin.brint.videoupload', 'uses' => 'AdminBrintController@videoupload']);
    Route::get('brint/videoupload/file', ['as' => 'admin.brint.videoupload.file', 'uses' => 'AdminBrintController@videouploadfile']);
    Route::post('brint/videouploads', ['as' => 'admin.brint.videouploads', 'uses' => 'AdminBrintController@videouploads']);
    Route::post('brint/videofileuploads', ['as' => 'admin.brint.videofileuploads', 'uses' => 'AdminBrintController@videofileuploads']);
    Route::get('brint/uploadedvideos', ['as' => 'admin.brint.uploadedvideos', 'uses' => 'AdminBrintController@uploadedvideos']);
    Route::get('brint/video/access/{video_id}', ['as' => 'admin.brint.video.access', 'uses' => 'AdminBrintController@videoAccess']);
    Route::post('brint/access', ['as' => 'admin.brint.access', 'uses' => 'AdminBrintController@access']);
    Route::get('brint/video/alt/access/{video_id}', ['as' => 'admin.brint.video.alt.access', 'uses' => 'AdminBrintController@altVideoAccess']);

    Route::post('brint/video/alt/access/list', ['as' => 'admin.brint.video.alt.access.list', 'uses' => 'AdminBrintController@altVideoAccessList']);


    Route::post('brint/altaccess', ['as' => 'admin.brint.altaccess', 'uses' => 'AdminBrintController@altaccess']);

    Route::get('brint/videoupload/edit/{video_id}', ['as' => 'admin.brint.videoupload.edit', 'uses' => 'AdminBrintController@edit']);

    Route::get('brint/videofileupload/edit/{video_id}', ['as' => 'admin.brint.videofileuploadedit.edit', 'uses' => 'AdminBrintController@videofileuploadedit']);


    Route::post('brint/videoupdate', ['as' => 'admin.brint.videoupdate', 'uses' => 'AdminBrintController@videoupdate']);

    Route::post('brint/videofileupdate', ['as' => 'admin.brint.videofileupdate', 'uses' => 'AdminBrintController@videofileupdate']);

    Route::get('brint/video/views/{video_id}', ['as' => 'admin.brint.video.views', 'uses' => 'AdminBrintController@viewers']);

    ///////////////////////////////////////////////////////////////////////////////////////////////////
    Route::get('brint/v1/{category_id}/{order_id}', ['as' => 'admin.brint.v1', 'uses' => 'AdminBrintController@brint_v1']);
    Route::get('brint/v2/{package_id}/{category_id}/{order_id}', ['as' => 'admin.brint.v2', 'uses' => 'AdminBrintController@brint_v2']);
    Route::post('brint/generateaccess', ['as' => 'admin.brint.generateaccess', 'uses' => 'AdminBrintController@generateaccess']);

    Route::get('brint/allpackages', ['as' => 'admin.brint.allpackages', 'uses' => 'AdminBrintController@allpackages']);
    Route::get('brint/package/breakdown/{package_id}', ['as' => 'admin.brint.package.breakdown', 'uses' => 'AdminBrintController@breakdown']);
    Route::post('brint/package/breakdown/list', ['as' => 'admin.brint.package.breakdown.list', 'uses' => 'AdminBrintController@breakdownList']);
    Route::post('brint/package/fetchcalender', ['as' => 'admin.brint.package.fetchcalender', 'uses' => 'AdminBrintController@fetchcalender']);
    Route::post('brint/package/fetchtime', ['as' => 'admin.brint.package.fetchtime', 'uses' => 'AdminBrintController@fetchtime']);
    Route::post('brint/package/brintsetup', ['as' => 'admin.brint.package.brintsetup', 'uses' => 'AdminBrintController@brintsetup']);



    //////////////////////////////////////////
    Route::post('brint/uploadfiles', ['as' => 'admin.brint.uploadfiles', 'uses' => 'AdminBrintController@uploadfiles']);
    Route::post('brint/deleteuploadfiles', ['as' => 'admin.brint.deleteuploadfiles', 'uses' => 'AdminBrintController@deleteuploadfiles']);


    /////////////////////////////////////////////////////////////////////////////////////////////
    Route::post('brint/fetchbatches', ['as' => 'admin.brint.fetchbatches', 'uses' => 'AdminBrintController@fetchbatches']);
    Route::get('brint/videos/breakdown/{id}', ['as' => 'admin.brint.video.breakdown', 'uses' => 'AdminBrintController@videobreakdown']);
    Route::get('brint/videos/cohortbreakdown/{package_id}/{calender_id}', ['as' => 'admin.brint.video.cohortbreakdown', 'uses' => 'AdminBrintController@cohortbreakdown']);

    //Ads Controller
    Route::get('ads/view', ['as' => 'admin.ads.view', 'uses' => 'AdsController@index']);
    Route::get('ads/create', ['as' => 'admin.ads.create', 'uses' => 'AdsController@create']);
    Route::post('ads/upload', ['as' => 'admin.ads.upload', 'uses' => 'AdsController@upload']);
    Route::get('ads/edit/{id}', ['as' => 'admin.ads.edit', 'uses' => 'AdsController@edit']);
    Route::post('ads/update', ['as' => 'admin.ads.update', 'uses' => 'AdsController@update']);
    Route::post('ads/delete', ['as' => 'admin.ads.delete', 'uses' => 'AdsController@delete']);



    //Consultation

    Route::get('consultation/viewconsultation', ['as' => 'admin.consultation.view', 'uses' => 'ConsultationController@index']);
    Route::get('consultation/consulted', ['as' => 'admin.consultation.consulted', 'uses' => 'ConsultationController@consulted']);
    Route::post('consultation/consult', ['as' => 'admin.consultation.consult', 'uses' => 'ConsultationController@consult']);

    ///
    Route::post('surveyform/generate', ['as' => 'admin.surveyform.generate', 'uses' => 'AdminSurveyFormController@generate']);

    Route::get('surveyform/view/{id}', [
        'as' => 'admin.surveyform.view
    ',
        'uses' => 'AdminSurveyFormController@view'
    ]);
    Route::post('surveyform/sendlink', ['as' => 'admin.surveyform.sendlink', 'uses' => 'AdminSurveyFormController@sendlink']);


    ///CSV Controller
    Route::get('csv/index', ['as' => 'admin.csv.index', 'uses' => 'CSVController@index']);
    Route::get('csv/unconsultedusers', ['as' => 'admin.csv.unconsultedusers', 'uses' => 'CSVController@unconsultedusers']);
    Route::get('csv/users', ['as' => 'admin.csv.users', 'uses' => 'CSVController@users']);

    Route::get('csv/consulted', ['as' => 'admin.csv.consulted', 'uses' => 'CSVController@consulted']);

    Route::get('csv/noOrderRecordUsers', ['as' => 'admin.csv.noOrderRecordUsers', 'uses' => 'CSVController@noOrderRecordUsers']);


    // Route::get('csv/brint/package/breakdown/{package_id}', ['as' => 'admin.csv.brint.package.breakdown', 'uses' => 'CSVController@brintpackagebreakdown']);

    Route::get('csv/brint/package/breakdownNew/{package_id}/{country}/{cohort}/{payment}', ['as' => 'admin.csv.brint.package.breakdownNew', 'uses' => 'CSVController@brintpackagebreakdownNew']);

    Route::get('csv/resume/package/breakdownNew/{package_id}/{country}/{payment}', ['as' => 'admin.csv.resume.package.breakdownNew', 'uses' => 'CSVController@resumepackagebreakdownNew']);



    Route::get('csv/nocohortusers', ['as' => 'admin.csv.nocohortusers', 'uses' => 'CSVController@nocohortusers']);
    Route::get('csv/AllBrintPaymentRecord', ['as' => 'admin.csv.AllBrintPaymentRecord', 'uses' => 'CSVController@AllBrintPaymentRecord']);

    Route::get('csv/paymentLog', ['as' => 'admin.csv.paymentLog', 'uses' => 'CSVController@paymentLog']);
    Route::get('csv/trtg/event', ['as' => 'admin.csv.trtg.event', 'uses' => 'CSVController@trtgEvent']);

    Route::get('csv/free/brint/{id}', ['as' => 'admin.csv.free.brint', 'uses' => 'CSVController@exportFreeBrints']);

    // Route::post('csv/brint/package/breakdownPost', ['as' => 'admin.csv.brint.package.breakdownPost', 'uses' => 'CSVController@brintpackagebreakdownPost']);


    Route::get('paymentlog/logs', ['as' => 'admin.paymentlog.logs', 'uses' => 'PaymentLogController@index']);
    Route::get('paymentlog/log/breakdown/{order_id}', ['as' => 'admin.paymentlog.log.breakdown', 'uses' => 'PaymentLogController@breakdown']);


    //Resume Controller
    Route::get('resume/controller/index', ['as' => 'admin.resume.controller.index', 'uses' => 'AdminUserResumeController@index']);
    Route::get('resume/controller/package/breakdown/{id}', ['as' => 'admin.resume.controller.package.breakdown', 'uses' => 'AdminUserResumeController@breakdown']);

    Route::post('resume/controller/package/breakdown/list', ['as' => 'admin.resume.controller.package.breakdown.list', 'uses' => 'AdminUserResumeController@list']);

    //Cohort Controller
    Route::get('cohort/controller/index', ['as' => 'admin.cohort.controller.index', 'uses' => 'CohortController@index']);

    Route::get('cohort/controller/package/{id}', ['as' => 'admin.cohort.controller.package', 'uses' => 'CohortController@packageBreakdown']);

    Route::get('cohort/controller/create/packageCohort/{id}', ['as' => 'admin.cohort.controller.create.packageCohort', 'uses' => 'CohortController@createpackageCohort']);

    Route::get('cohort/controller/package/registeredusers/{package_id}/{cohort_id}', ['as' => 'admin.cohort.controller.package.registeredusers', 'uses' => 'CohortController@registeredusers']);


    //AdminPlacement

    Route::get('placement/index', ['as' => 'admin.placement.index', 'uses' => 'AdminPlacementController@index']);
    Route::post('placement/list', ['as' => 'admin.placement.list', 'uses' => 'AdminPlacementController@list']);
    Route::post('placement/approval', ['as' => 'admin.placement.approval', 'uses' => 'AdminPlacementController@approval']);
    Route::get('placement/details/{id}', ['as' => 'admin.placement.details', 'uses' => 'AdminPlacementController@details']);
    Route::post('placement/upload', ['as' => 'admin.placement.upload', 'uses' => 'AdminPlacementController@upload']);
    Route::post('placement/delete', ['as' => 'admin.placement.delete', 'uses' => 'AdminPlacementController@delete']);
    Route::post('placement/assign', ['as' => 'admin.placement.assign', 'uses' => 'AdminPlacementController@assign']);
    Route::post('placement/reject', ['as' => 'admin.placement.reject', 'uses' => 'AdminPlacementController@reject']);
    Route::post('placement/add_to_cart', ['as' => 'admin.placement.add_to_cart', 'uses' => 'AdminPlacementController@add_to_cart']);
    Route::post('placement/list_cart', ['as' => 'admin.placement.list_cart', 'uses' => 'AdminPlacementController@list_cart']);
    Route::post('placement/remove_from_cart', ['as' => 'admin.placement.remove_from_cart', 'uses' => 'AdminPlacementController@remove_from_cart']);
    Route::post('placement/submit_from_cart', ['as' => 'admin.placement.submit_from_cart', 'uses' => 'AdminPlacementController@submit_from_cart']);
    Route::get('placement/manualPayment/{unique_code}/{placement_id}/{user_id}', ['as' => 'admin.placement.manualPayment', 'uses' => 'AdminPlacementController@manualPayment']);
    Route::post('placement/fetchCoupon', ['as' => 'admin.placement.fetchCoupon', 'uses' => 'AdminPlacementController@fetchCoupon']);
    Route::post('placement/makeManualPayment', ['as' => 'admin.placement.makeManualPayment', 'uses' => 'AdminPlacementController@makeManualPayment']);
    Route::post('placement/makeManualPaymentTwo', ['as' => 'admin.placement.makeManualPaymentTwo', 'uses' => 'AdminPlacementController@makeManualPaymentTwo']);
    Route::get('placement/invoice/{id}', ['as' => 'admin.placement.invoice', 'uses' => 'AdminPlacementController@invoice']);










    //Company
    Route::get('company/index', ['as' => 'admin.company.index', 'uses' => 'CompanyController@index']);
    Route::get('company/create', ['as' => 'admin.company.create', 'uses' => 'CompanyController@create']);
    Route::post('company/upload', ['as' => 'admin.company.upload', 'uses' => 'CompanyController@upload']);
    Route::post('company/action', ['as' => 'admin.company.action', 'uses' => 'CompanyController@action']);
    Route::get('company/edit/{id}', ['as' => 'admin.company.edit', 'uses' => 'CompanyController@edit']);
    Route::post('company/update', ['as' => 'admin.company.update', 'uses' => 'CompanyController@update']);
    Route::get('company/assign/{id}', ['as' => 'admin.company.assign', 'uses' => 'CompanyController@assign']);




    //backend user Controller
    Route::get('backend/user/index', ['as' => 'admin.backend.user.index', 'uses' => 'BackendUserController@index']);
    Route::get('backend/user/create', ['as' => 'admin.backend.user.create', 'uses' => 'BackendUserController@create']);
    Route::post('backend/user/upload', ['as' => 'admin.backend.user.upload', 'uses' => 'BackendUserController@upload']);
    Route::get('backend/user/edit/{id}', ['as' => 'admin.backend.user.edit', 'uses' => 'BackendUserController@edit']);
    Route::post('backend/user/update', ['as' => 'admin.backend.user.update', 'uses' => 'BackendUserController@update']);




    //Badge and Cert
    Route::get('badge/index', ['as' => 'admin.badge.index', 'uses' => 'BadgeController@index']);
    Route::get('badge/create', ['as' => 'admin.badge.create', 'uses' => 'BadgeController@create']);
    Route::post('badge/fetchUsers', ['as' => 'admin.badge.fetchUsers', 'uses' => 'BadgeController@fetchUsers']);
    Route::post('badge/upload', ['as' => 'admin.badge.upload', 'uses' => 'BadgeController@upload']);
    Route::get('badge/cohorts/{id}', ['as' => 'admin.badge.cohorts', 'uses' => 'BadgeController@cohorts']);
    Route::get('badge/certificates/{id}', ['as' => 'admin.badge.certificates', 'uses' => 'BadgeController@certificates']);
    Route::post('badge/action', ['as' => 'admin.badge.action', 'uses' => 'BadgeController@action']);


    //Task Controller
    Route::get('task/create', ['as' => 'admin.task.create', 'uses' => 'TaskController@create']);
    Route::post('task/fetchPackages', ['as' => 'admin.task.fetchPackages', 'uses' => 'TaskController@fetchPackages']);
    Route::post('task/fetchPackages', ['as' => 'admin.task.fetchPackages', 'uses' => 'TaskController@fetchPackages']);
    Route::post('task/upload', ['as' => 'admin.task.upload', 'uses' => 'TaskController@upload']);
    Route::get('task/index', ['as' => 'admin.task.index', 'uses' => 'TaskController@index']);
    Route::get('task/mytask', ['as' => 'admin.task.mytask', 'uses' => 'TaskController@mytask']);
    Route::post('task/adminUpdateStatus', ['as' => 'admin.task.adminUpdateStatus', 'uses' => 'TaskController@adminUpdateStatus']);
    Route::get('task/adminFileUpload/{id}', ['as' => 'admin.task.adminFileUpload', 'uses' => 'TaskController@adminFileUpload']);
    Route::post('task/adminUploadFile', ['as' => 'admin.task.adminUploadFile', 'uses' => 'TaskController@adminUploadFile']);
    Route::get('task/fileUpload/{id}/{type}', ['as' => 'admin.task.fileUpload', 'uses' => 'TaskController@fileUpload']);
    Route::post('task/uploadFile', ['as' => 'admin.task.uploadFile', 'uses' => 'TaskController@uploadFile']);
    Route::post('task/updateStatus', ['as' => 'admin.task.updateStatus', 'uses' => 'TaskController@updateStatus']);
    Route::get('task/overall', ['as' => 'admin.task.overall', 'uses' => 'TaskController@overall']);
    Route::post('task/delete', ['as' => 'admin.task.delete', 'uses' => 'TaskController@delete']);




    ///////////////////////////////Manual Payment//////////////////////////////////////
    Route::post('manualpayment/manual', ['as' => 'admin.manualpayment.manual', 'uses' => 'ManualPaymentController@manual']);
    Route::get('manualpayment/brintmanual/{id}', ['as' => 'admin.manualpayment.brintmanual', 'uses' => 'ManualPaymentController@brintmanual']);
    Route::get('manualpayment/create', ['as' => 'admin.manualpayment.create', 'uses' => 'ManualPaymentController@create']);
    Route::post('manualpayment/fetchUser', ['as' => 'admin.manualpayment.fetchUser', 'uses' => 'ManualPaymentController@fetchUser']);
    Route::post('manualpayment/fetchPrice', ['as' => 'admin.manualpayment.fetchPrice', 'uses' => 'ManualPaymentController@fetchPrice']);
    Route::post('manualpayment/fetchCoupon', ['as' => 'admin.manualpayment.fetchCoupon', 'uses' => 'ManualPaymentController@fetchCoupon']);
    Route::post('manualpayment/makeOrder', ['as' => 'admin.manualpayment.makeOrder', 'uses' => 'ManualPaymentController@makeOrder']);



    ///////////////////////////////////////////TRTG/////////////////////////////////////////
    Route::get('trtg/event', ['as' => 'admin.trtg.event', 'uses' => 'TrtgController@event']);
    /////////////////////////////////////////////////////////////////////////////////////////////


    ////////////////////////////////Facilitator////////////////////////////////////////////////////

    Route::get('facilitator/account/create', ['as' => 'admin.facilitator.account.create', 'uses' => 'FacilitatorAccountController@create']);
    Route::post('facilitator/account/upload', ['as' => 'admin.facilitator.account.upload', 'uses' => 'FacilitatorAccountController@upload']);
    Route::get('facilitator/account/index', ['as' => 'admin.facilitator.account.index', 'uses' => 'FacilitatorAccountController@index']);
    Route::get('facilitator/account/edit/{id}', ['as' => 'admin.facilitator.account.edit', 'uses' => 'FacilitatorAccountController@edit']);
    Route::post('facilitator/account/update', ['as' => 'admin.facilitator.account.update', 'uses' => 'FacilitatorAccountController@update']);

    Route::get('facilitator/cohort/assign', ['as' => 'admin.facilitator.cohort.assign', 'uses' => 'FacilitatorCohortAssignController@cohortAssign']);
    Route::post('facilitator/fetch/cohort', ['as' => 'admin.facilitator.fetch.cohort', 'uses' => 'FacilitatorCohortAssignController@fetchCohorts']);
    Route::post('facilitator/cohort/assign/upload', ['as' => 'admin.facilitator.cohort.assign.upload', 'uses' => 'FacilitatorCohortAssignController@cohortAssignUpload']);
    Route::get('facilitator/assigned/cohort', ['as' => 'admin.facilitator.assigned.cohort', 'uses' => 'FacilitatorCohortAssignController@assignedCohort']);
    Route::get('facilitator/assigned/cohort/settings/{id}', ['as' => 'admin.facilitator.assigned.cohort.settings', 'uses' => 'FacilitatorCohortAssignController@assignedCohortSettings']);
    Route::post('facilitator/assigned/cohort/settings/add_coordinator', ['as' => 'admin.facilitator.assigned.cohort.settings.add_coordinator', 'uses' => 'FacilitatorCohortAssignController@add_coordinator']);
    Route::post('facilitator/assigned/cohort/settings/coordinator_list', ['as' => 'admin.facilitator.assigned.cohort.settings.coordinator_list', 'uses' => 'FacilitatorCohortAssignController@coordinator_list']);
    Route::post('facilitator/assigned/cohort/settings/delete_coordinator', ['as' => 'admin.facilitator.assigned.cohort.settings.delete_coordinator', 'uses' => 'FacilitatorCohortAssignController@delete_coordinator']);
    Route::post('facilitator/assigned/cohort/settings/add_money', ['as' => 'admin.facilitator.assigned.cohort.settings.add_money', 'uses' => 'FacilitatorCohortAssignController@add_money']);
    Route::post('facilitator/assigned/cohort/settings/fetch_money', ['as' => 'admin.facilitator.assigned.cohort.settings.fetch_money', 'uses' => 'FacilitatorCohortAssignController@fetch_money']);
    Route::post('facilitator/assigned/cohort/settings/delete_money', ['as' => 'admin.facilitator.assigned.cohort.settings.delete_money', 'uses' => 'FacilitatorCohortAssignController@delete_money']);
    Route::post('facilitator/assigned/cohort/settings/update_settings', ['as' => 'admin.facilitator.assigned.cohort.settings.update_settings', 'uses' => 'FacilitatorCohortAssignController@update_settings']);

    Route::get('cohort/assign', ['as' => 'admin.facilitator.admin.cohort.assign', 'uses' => 'FacilitatorCohortAssignController@adminCohortAssign']);

    Route::get('facilitator/cohort/transactions', ['as' => 'admin.facilitator.cohort.transactions', 'uses' => 'FacilitatorCohortAssignController@transactions']);



    ///////Careers

    Route::get('careers/category/create', ['as' => 'admin.careers.category.create', 'uses' => 'AdminCareersCategoryController@create']);
    Route::get('careers/category/view', ['as' => 'admin.careers.category.view', 'uses' => 'AdminCareersCategoryController@index']);
    Route::post('careers/category/upload', ['as' => 'admin.careers.category.upload', 'uses' => 'AdminCareersCategoryController@upload']);
    Route::post('careers/category/Action', ['as' => 'admin.careers.category.Action', 'uses' => 'AdminCareersCategoryController@Action']);
    Route::get('careers/category/edit/{id}', ['as' => 'admin.careers.category.edit', 'uses' => 'AdminCareersCategoryController@edit']);
    Route::post('careers/category/update', ['as' => 'admin.careers.category.update', 'uses' => 'AdminCareersCategoryController@update']);

    //Jobber Controller//
    Route::post('jobber/upload', ['as' => 'admin.jobber.upload', 'uses' => 'AdminJobberController@upload']);
    Route::post('jobber/delete', ['as' => 'admin.jobber.delete', 'uses' => 'AdminJobberController@delete']);
    Route::get('jobber/index', ['as' => 'admin.jobber.index', 'uses' => 'AdminJobberController@index']);

    // Logs Controller//
    Route::get('logs/index', ['as' => 'admin.logs.index', 'uses' => 'AdminLogController@index']);



    //AdminPaymentReminderController
    Route::get('payment/reminder/create', ['as' => 'admin.payment.reminder.create', 'uses' => 'AdminPaymentReminderController@create']);
    Route::post('payment/reminder/getCohorts', ['as' => 'admin.payment.reminder.getCohorts', 'uses' => 'AdminPaymentReminderController@getCohorts']);
    Route::post('payment/reminder/upload', ['as' => 'admin.payment.reminder.upload', 'uses' => 'AdminPaymentReminderController@upload']);
    Route::get('payment/reminder/index', ['as' => 'admin.payment.reminder.index', 'uses' => 'AdminPaymentReminderController@index']);
    Route::post('payment/reminder/list', ['as' => 'admin.payment.reminder.list', 'uses' => 'AdminPaymentReminderController@list']);
    Route::post('payment/reminder/actionBtn', ['as' => 'admin.payment.reminder.actionBtn', 'uses' => 'AdminPaymentReminderController@actionBtn']);
    Route::get('payment/reminder/view/{id}', ['as' => 'admin.payment.reminder.view', 'uses' => 'AdminPaymentReminderController@view']);
    Route::get('payment/reminder/all', ['as' => 'admin.payment.reminder.all', 'uses' => 'AdminPaymentReminderController@all']);

    /////////////////////////////JOB-COMPANY////////////////////////////////////////////////////////////////
    Route::get('job/company/create', ['as' => 'admin.job.company.create', 'uses' => 'Careers\JobCompanyController@create']);
    Route::post('job/company/createPost', ['as' => 'admin.job.company.createPost', 'uses' => 'Careers\JobCompanyController@createPost']);
    Route::get('job/company/view', ['as' => 'admin.job.company.view', 'uses' => 'Careers\JobCompanyController@view']);
    Route::get('job/company/edit/{id}', ['as' => 'admin.job.company.edit', 'uses' => 'Careers\JobCompanyController@edit']);
    Route::post('job/company/update', ['as' => 'admin.job.company.update', 'uses' => 'Careers\JobCompanyController@update']);

    ////////////////////////////////JOB-POST/////////////////////////////////////////////////////////////////
    Route::get('job/post/create', ['as' => 'admin.job.post.create', 'uses' => 'Careers\JobPostController@create']);
    Route::post('job/post/createPost', ['as' => 'admin.job.post.createPost', 'uses' => 'Careers\JobPostController@createPost']);
    Route::get('job/post/view', ['as' => 'admin.job.post.view', 'uses' => 'Careers\JobPostController@view']);
    Route::get('job/post/edit/{id}', ['as' => 'admin.job.post.edit', 'uses' => 'Careers\JobPostController@edit']);
    Route::post('job/post/update', ['as' => 'admin.job.post.update', 'uses' => 'Careers\JobPostController@update']);

    //////////////////////////////////JOB-POST-APPLYS////////////////////////////////////////////////////////
    Route::get('job/post/clicks', ['as' => 'admin.job.post.clicks', 'uses' => 'Careers\JobPostController@clicks']);






    /////////////////////////////////////////Event Controller////////////////////////////////////////

    Route::get('events/create', ['as' => 'admin.events.create', 'uses' => 'EventsController@create']);
    Route::get('events/view', ['as' => 'admin.events.view', 'uses' => 'EventsController@view']);
    Route::post('events/store', ['as' => 'admin.events.store', 'uses' => 'EventsController@store']);
    Route::get('events/edit/{id}', ['as' => 'admin.events.edit', 'uses' => 'EventsController@edit']);
    Route::post('events/update', ['as' => 'admin.events.update', 'uses' => 'EventsController@update']);
    Route::get('events/details/{id}', ['as' => 'admin.events.details', 'uses' => 'EventsController@details']);



    //Speakers
    Route::get('events/speakers/{id}', ['as' => 'admin.events.speakers', 'uses' => 'EventsController@speakers']);
    Route::post('events/speakers/store', ['as' => 'admin.events.speakers.store', 'uses' => 'EventsController@speakerStore']);
    Route::get('events/speakers/edit/{id}', ['as' => 'admin.events.speakers.edit', 'uses' => 'EventsController@speakersEdit']);
    Route::post('events/speakers/update', ['as' => 'admin.events.speakers.update', 'uses' => 'EventsController@updateSpeaker']);



    //Event Registration
    Route::get('events/registration/{id}', ['as' => 'admin.events.registration', 'uses' => 'EventsController@registration']);


    //Event Comment
    Route::get('events/comments/{id}', ['as' => 'admin.events.comments', 'uses' => 'EventsController@comments']);
    Route::post('events/comments/status', ['as' => 'admin.events.comments.status', 'uses' => 'EventsController@commentStatus']);


    /////////////////////////////////////////Event Controller////////////////////////////////////////



    //FreeBrintController
    Route::get('freebrints', ['as' => 'admin.freebrints', 'uses' => 'FreeBrintController@index']);
    Route::get('freebrints/package/breakdown/{id}', ['as' => 'admin.freebrints.package.breakdown', 'uses' => 'FreeBrintController@packageBreakdown']);
    Route::get('freebrints/cohort/breakdown/{id}', ['as' => 'admin.freebrints.cohort.breakdown', 'uses' => 'FreeBrintController@cohortBreakdown']);
    Route::post('freebrints/list', ['as' => 'admin.freebrints.cohort.list', 'uses' => 'FreeBrintController@list']);
    Route::post('freebrints/action', ['as' => 'admin.freebrints.cohort.action', 'uses' => 'FreeBrintController@action']);







    //Admin Interview Prep

    Route::get('interviewprep', ['as' => 'admin.interviewprep', 'uses' => 'AdminInterviewPrepController@index']);
    Route::post('interviewprep/action', ['as' => 'admin.interviewprep.action', 'uses' => 'AdminInterviewPrepController@action']);
    Route::get('interviewprep/add-a-course', ['as' => 'admin.interviewprep.add-a-course', 'uses' => 'AdminInterviewPrepController@addACourse']);
    Route::post('interviewprep/add-a-course-post', ['as' => 'admin.interviewprep.add-a-course-post', 'uses' => 'AdminInterviewPrepController@addACoursePost']);
    Route::get('interviewprep/cohort-access/{id}', ['as' => 'admin.interviewprep.cohort-access', 'uses' => 'AdminInterviewPrepController@cohortAccess']);
    Route::post('interviewprep/cohort-access/action', ['as' => 'admin.interviewprep.cohort-access.action', 'uses' => 'AdminInterviewPrepController@cohortAccessAction']);
    Route::get('interviewprep/cohort-student-access/{id}', ['as' => 'admin.interviewprep.cohort-student-access', 'uses' => 'AdminInterviewPrepController@cohortStudentAccess']);
    Route::post('interviewprep/cohort-student-access/action', ['as' => 'admin.interviewprep.cohort-student-access.action', 'uses' => 'AdminInterviewPrepController@cohortStudentAccessAction']);

    //Section

    Route::get('interviewprep/section/{id}', ['as' => 'admin.interviewprep.section', 'uses' => 'AdminInterviewPrepController@section']);
    Route::get('interviewprep/section/create/{id}', ['as' => 'admin.interviewprep.section.create', 'uses' => 'AdminInterviewPrepController@createSection']);
    Route::post('interviewprep/section/store', ['as' => 'admin.interviewprep.section.store', 'uses' => 'AdminInterviewPrepController@storeSection']);
    Route::get('interviewprep/section/edit/{id}', ['as' => 'admin.interviewprep.section.edit', 'uses' => 'AdminInterviewPrepController@editSection']);
    Route::post('interviewprep/section/update', ['as' => 'admin.interviewprep.section.update', 'uses' => 'AdminInterviewPrepController@updateSection']);


    //Questions

    Route::get('interviewprep/section/question/{id}', ['as' => 'admin.interviewprep.section.question', 'uses' => 'AdminInterviewPrepController@question']);
    Route::get('interviewprep/section/question/create/{id}', ['as' => 'admin.interviewprep.section.question.create', 'uses' => 'AdminInterviewPrepController@createQuestion']);
    Route::post('interviewprep/section/question/store', ['as' => 'admin.interviewprep.section.question.store', 'uses' => 'AdminInterviewPrepController@storeQuestion']);
    Route::get('interviewprep/section/question/edit/{id}', ['as' => 'admin.interviewprep.section.question.edit', 'uses' => 'AdminInterviewPrepController@editQuestion']);
    Route::post('interviewprep/section/question/update', ['as' => 'admin.interviewprep.section.question.update', 'uses' => 'AdminInterviewPrepController@updateQuestion']);


    //Answers

    Route::get('interviewprep/section/question/answer/{id}', ['as' => 'admin.interviewprep.section.question.answer', 'uses' => 'AdminInterviewPrepController@answer']);
    Route::get('interviewprep/section/question/answer/create/{id}', ['as' => 'admin.interviewprep.section.question.answer.create', 'uses' => 'AdminInterviewPrepController@createAnswer']);
    Route::post('interviewprep/section/question/answer/store', ['as' => 'admin.interviewprep.section.question.answer.store', 'uses' => 'AdminInterviewPrepController@storeAnswer']);
    Route::get('interviewprep/section/question/answer/edit/{id}', ['as' => 'admin.interviewprep.section.question.answer.edit', 'uses' => 'AdminInterviewPrepController@editAnswer']);
    Route::post('interviewprep/section/question/answer/update', ['as' => 'admin.interviewprep.section.question.answer.update', 'uses' => 'AdminInterviewPrepController@updateAnswer']);


    //Tags
    Route::get('interviewprep/tags', ['as' => 'admin.interviewprep.tags', 'uses' => 'AdminInterviewPrepController@tags']);
    Route::get('interviewprep/tags/create', ['as' => 'admin.interviewprep.tags.create', 'uses' => 'AdminInterviewPrepController@createTag']);
    Route::post('interviewprep/tags/store', ['as' => 'admin.interviewprep.tags.store', 'uses' => 'AdminInterviewPrepController@storeTag']);
    Route::get('interviewprep/tags/edit/{id}', ['as' => 'admin.interviewprep.tags.edit', 'uses' => 'AdminInterviewPrepController@editTag']);
    Route::post('interviewprep/tags/update', ['as' => 'admin.interviewprep.tags.update', 'uses' => 'AdminInterviewPrepController@updateTag']);





    ///Interview prep videos


 Route::get('interviewprepvideos/create', ['as' => 'admin.interviewprepvideos.create', 'uses' => 'AdminInterviewPrepVideos@create']);
    Route::get('interviewprepvideos/view', ['as' => 'admin.interviewprepvideos.view', 'uses' => 'AdminInterviewPrepVideos@view']);
    Route::post('interviewprepvideos/store', ['as' => 'admin.interviewprepvideos.store', 'uses' => 'AdminInterviewPrepVideos@store']);
    Route::get('interviewprepvideos/edit/{id}', ['as' => 'admin.interviewprepvideos.edit', 'uses' => 'AdminInterviewPrepVideos@edit']);
    Route::post('interviewprepvideos/update', ['as' => 'admin.interviewprepvideos.update', 'uses' => 'AdminInterviewPrepVideos@update']);

 Route::get('interviewprepvideos/cohortAccess/{id}', ['as' => 'admin.interviewprepvideos.cohortAccess', 'uses' => 'AdminInterviewPrepVideos@cohortAccess']);
   Route::post('interviewprepvideos/cohortAccessAction', ['as' => 'admin.interviewprepvideos.cohortAccessAction', 'uses' => 'AdminInterviewPrepVideos@cohortAccessAction']);
 Route::get('interviewprepvideos/studentCohortAccess/{id}/{cohort}', ['as' => 'admin.interviewprepvideos.studentCohortAccess', 'uses' => 'AdminInterviewPrepVideos@studentCohortAccess']);
   Route::post('interviewprepvideos/studentCohortAccessAction', ['as' => 'admin.interviewprepvideos.studentCohortAccessAction', 'uses' => 'AdminInterviewPrepVideos@studentCohortAccessAction']);


       Route::get('interviewprepvideos/views/{id}', ['as' => 'admin.interviewprepvideos.views', 'uses' => 'AdminInterviewPrepVideos@views']);


    //////////////////////////END///////////////////////////////
});


































//Facilitator Area

Route::group(['prefix' => 'facilitator'], function () {

    // Login Routes...
    Route::get('login', ['as' => 'facilitator.login', 'uses' => 'FacilitatorAuth\LoginController@showLoginForm']);

    Route::post('login', ['uses' => 'FacilitatorAuth\LoginController@login']);

    Route::post('logout', ['as' => 'facilitator.logout', 'uses' => 'FacilitatorAuth\LoginController@logout']);


    // Password Reset Routes...
    Route::get('password/reset', ['as' => 'facilitator.password.request', 'uses' => 'FacilitatorAuth\ForgotPasswordController@showLinkRequestForm']);


    Route::post('password/email', ['as' => 'facilitator.password.email', 'uses' => 'FacilitatorAuth\ForgotPasswordController@sendResetLinkEmail']);


    Route::get('password/reset/{token}', ['as' => 'facilitator.password.reset', 'uses' => 'FacilitatorAuth\ResetPasswordController@showResetForm']);


    Route::post('password/reset', ['uses' => 'FacilitatorAuth\ResetPasswordController@reset']);


    //Dashboard
    Route::get('dashboard', ['as' => 'facilitator.dashboard', 'uses' => 'FacilitatorDashboardController@index']);
    Route::get('account/settings', ['as' => 'facilitator.account.settings', 'uses' => 'FacilitatorDashboardController@accountsettings']);
    Route::post('account/update', ['as' => 'facilitator.account.update', 'uses' => 'FacilitatorDashboardController@accountupdate']);
    Route::get('account/passwordsettings', ['as' => 'facilitator.account.passwordsettings', 'uses' => 'FacilitatorDashboardController@passwordsettings']);
    Route::post('account/passwordupdate', ['as' => 'facilitator.account.passwordupdate', 'uses' => 'FacilitatorDashboardController@passwordupdate']);
    Route::get('account/profile', ['as' => 'facilitator.account.profile', 'uses' => 'FacilitatorDashboardController@profile']);
    Route::post('account/changeavatar', ['as' => 'facilitator.account.changeavatar', 'uses' => 'FacilitatorDashboardController@changeavatar']);

    Route::get('packages', ['as' => 'facilitator.packages', 'uses' => 'FacilitatorCohortController@index']);
    Route::get('cohort/students/{id}/{cohort_id}', ['as' => 'facilitator.cohort.students', 'uses' => 'FacilitatorCohortController@Students']);

    Route::get('cohort/video/categories', ['as' => 'facilitator.cohort.video.categories', 'uses' => 'FacilitatorCohortController@videoCategories']);
    Route::get('cohort/videos/{id}/{cohort_id}', ['as' => 'facilitator.cohort.videos', 'uses' => 'FacilitatorCohortController@videos']);
    Route::get('cohort/videos/watch/{name}/{id}', ['as' => 'facilitator.cohort.videos.watch', 'uses' => 'FacilitatorCohortController@watchVideo']);

    Route::get('cohort/details/{id}', ['as' => 'facilitator.cohort.details', 'uses' => 'FacilitatorCohortController@details']);
    Route::get('cohort/transactions', ['as' => 'facilitator.cohort.transactions', 'uses' => 'FacilitatorCohortController@transactions']);
});