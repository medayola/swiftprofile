<?php

namespace App\Http\Controllers\Api\User;

use App\Services\PayPalService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Input;
use PayPal\Api\Amount;
use PayPal\Api\Details;
use PayPal\Api\Item;
/** All Paypal Details class **/
use PayPal\Api\ItemList;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Rest\ApiContext;
use Redirect;
use App\Category;
use App\Packages;
use App\Cart;
use Session;
//use Stripe;
use App\Coupon;
use App\Orders;
use App\OrderDetails;
use App\Transactions;
use Mail;
use App\Admin;
use App\User;
use App\ReferralBonus;
use App\Mail\OrderMail;
use App\Mail\PlacementPaymentMail;
use DB;
use App\FileUpload;
use File;
use App\AdminUploadFile;
use App\Mail\FileUploadMail;
use App\PaymentSystem;
use App\CourseOverview;
use URL;
use App\Placement;

class PlacementSecondPaymentController extends Controller
{
    private $payPal;

    public function __construct(PayPalService $payPal)
    {
        $this->middleware('auth:api');
        $this->payPal = $payPal;
    }


    public function create(Request $request)
    {



    }



    //
}