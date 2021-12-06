<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Category;
use App\Packages;
use App\Cart;
use Session;
use Stripe;
use App\Coupon;
use App\Orders;
use App\OrderDetails;
use App\Transactions;
use Mail;
use App\Admin;
use App\User;
use App\ReferralBonus;
use App\Mail\OrderMail;
use App\Mail\BalanceMail;
use DB;
use App\FileUpload;
use File;
use App\AdminUploadFile;
use App\Mail\FileUploadMail;
use App\PaymentSystem;
use App\CourseOverview;
use App\BrintReg;
use App\Calender;
use App\CalenderTime;
use App\Mail\BrintRegMail;

class UserBrintController extends Controller
{
         /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */




public function brint_v2($package_id,$category_id,$order_id){

		$title = "brint v2";

		return view('pages.brint_v2')->with(['title'=>$title]);
}














}
