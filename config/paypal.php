<?php
// return [
//     'client_id' => env('PAYPAL_CLIENT_ID', ''),
//     'secret' => env('PAYPAL_SECRET', ''),
//     'settings' => array(
//         'mode' => env('PAYPAL_MODE', 'live'),
//         'http.ConnectionTimeOut' => 30,
//         'log.LogEnabled' => true,
//         'log.FileName' => storage_path() . '/logs/paypal.log',
//         'log.LogLevel' => 'ERROR'
//     ),
// ];


// $whitelist = array(
//     '127.0.0.1',
//     '::1'
// );
// $mode = '';
// if (!in_array($_SERVER['REMOTE_ADDR'], $whitelist)) {
//     $mode = 'live';
// } else {
//     $mode = 'sandbox';
// }

// return [
//     'client_id' => env('PAYPAL_CLIENT_ID', ''),
//     'secret' => env('PAYPAL_SECRET', ''),
//     'settings' => array(
//         'mode' => env('PAYPAL_MODE', $mode),
//         'http.ConnectionTimeOut' => 30,
//         'log.LogEnabled' => true,
//         'log.FileName' => storage_path() . '/logs/paypal.log',
//         'log.LogLevel' => 'ERROR'
//     ),
// ];

$base_url = config('app.url');
//echo $base_url;
if ($base_url == 'http://localhost' || $base_url == 'http://swiftprofile.test' || $base_url == 'https://dev.swiftprofile.com' || $base_url == 'http://dev.swiftprofile.com') {

    return [
        'client_id' => env('PAYPAL_CLIENT_ID', ''),
        'secret' => env('PAYPAL_SECRET', ''),
        'settings' => array(
            'mode' => env('PAYPAL_MODE', 'sandbox'),
            'http.ConnectionTimeOut' => 30,
            'log.LogEnabled' => true,
            'log.FileName' => storage_path() . '/logs/paypal.log',
            'log.LogLevel' => 'ERROR'
        ),
    ];

} else {

    return [
        'client_id' => env('PAYPAL_CLIENT_ID', ''),
        'secret' => env('PAYPAL_SECRET', ''),
        'settings' => array(
            'mode' => env('PAYPAL_MODE', 'live'),
            'http.ConnectionTimeOut' => 30,
            'log.LogEnabled' => true,
            'log.FileName' => storage_path() . '/logs/paypal.log',
            'log.LogLevel' => 'ERROR'
        ),
    ];
}






// return [
//     'client_id' => env('PAYPAL_CLIENT_ID', ''),
//     'secret' => env('PAYPAL_SECRET', ''),
//     'settings' => array(
//         'mode' => env('PAYPAL_MODE', 'sandbox'),
//         'http.ConnectionTimeOut' => 30,
//         'log.LogEnabled' => true,
//         'log.FileName' => storage_path() . '/logs/paypal.log',
//         'log.LogLevel' => 'ERROR'
//     ),
// ];