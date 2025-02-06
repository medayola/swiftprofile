<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
use App\Mail\BalanceMail;
use DB;
use App\FileUpload;
use File;
use App\AdminUploadFile;
use App\Mail\FileUploadMail;
use App\PaymentSystem;
use App\CourseOverview;
use URL;
use App\BrintReg;
use App\Calender;
use App\CalenderTime;
use App\Mail\BrintRegMail;
use App\FreeBrint;
use App\Mail\FreeBrintMail;

class BrintPaymentController extends Controller
{


  private $_api_context;
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {

    // $this->middleware('auth');
    /** PayPal api context **/
    $paypal_conf = \Config::get('paypal');
    $this->_api_context = new ApiContext(
      new OAuthTokenCredential(
        $paypal_conf['client_id'],
        $paypal_conf['secret']
      )
    );
    $this->_api_context->setConfig($paypal_conf['settings']);
  }



  // public function index()
  // {
  //     return view('paywithpaypal');
  // }






  public function registerbrint(Request $request)
  {

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $payment_code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $package_name = Packages::find($request->package_id);
    $total_amount = Packages::where('package_id', $request->package_id)->sum('p_price');
    $new_total_amount = $total_amount * $rate;

    if ($request->payment_status == 'first payment' and $new_total_amount < 350) {

      Session::flash('error', 'Sorry 3-times payment apply only to payment of ' . $symbol . '350 and above Thanks!');

      return redirect('/user/package/' . $package_name->p_name);
    }



    $half = $new_total_amount / 2;
    $first_payment = (50 / 100) * $new_total_amount;

    if ($request->payment_status == 'full') {

      $char = (2.90 / 100) * $new_total_amount + 0.50;
    } else if ($request->payment_status == 'first payment') {
      $char = (2.90 / 100) * $first_payment + 0.50;
    } else {
      $char = (2.90 / 100) * $half + 0.50;
    }

    $charge = ceil($char) * $rate;



    if ($request->coupon_code != '') {

      $coupon_code = Coupon::where('code', $request->coupon_code)->where('usage', 'active')->get();

      if (count($coupon_code) != 1) {

        Session::flash('error', 'Invalid Coupon code / Used!');

        return redirect('/user/package/' . $package_name->p_name);
      } else {

        foreach ($coupon_code as $c) {
          $code = $c->percentage;
        }

        $code_cal = ($code / 100) * $new_total_amount;
        $code_cal_new = ceil($code_cal);

      }

      if ($request->payment_status == 'full') {

        $amount = ceil($new_total_amount - $code_cal_new);
      } else if ($request->payment_status == 'first payment') {
        $amount = ceil($first_payment - $code_cal_new);
      } else {
        $amount = ceil($half - $code_cal_new);
      }




    } else {

      if ($request->payment_status == 'full') {

        $amount = ceil($new_total_amount);
      } else if ($request->payment_status == 'first payment') {
        $amount = ceil($first_payment);
      } else {
        $amount = ceil($half);
      }

    }


    $text = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ' . strtoupper('ABCDEFGHIJKLMNOPQRSTUVWXYZ') . rand();
    $text_shuff = str_shuffle($text);
    $half = substr($text_shuff, 7, 4);

    $total_count = count(Orders::all());

    if (strlen($total_count) == 1) {
      $total_count_new = '000' . $total_count;
    } elseif (strlen($total_count) == 2) {
      $total_count_new = '00' . $total_count;
    } elseif (strlen($total_count) == 3) {
      $total_count_new = '0' . $total_count;
    } else {
      $total_count_new = $total_count;
    }

    $order_id = 'SP' . auth()->user()->id . '' . $total_count_new;




    //////////////////////////////////////////////////////////////////////////////////////////////

    $payer = new Payer();
    $payer->setPaymentMethod('paypal');
    $item_1 = new Item();
    $item_1->setName($order_id) /** item name **/
      ->setCurrency($payment_code)
      ->setQuantity(1)
      ->setPrice($amount); /** unit price **/
    $item_list = new ItemList();
    $item_list->setItems(array($item_1));
    $paypal_amount = new Amount();
    $paypal_amount->setCurrency($payment_code)
      ->setTotal($amount);
    $transaction = new Transaction();
    if ($request->payment_status == 'full') {
      $transaction->setAmount($paypal_amount)
        ->setItemList($item_list)
        ->setDescription('Full Payment');
    } else if ($request->payment_status == 'first payment') {
      $transaction->setAmount($paypal_amount)
        ->setItemList($item_list)
        ->setDescription('First payment of 3-times payment');
    } else {
      $transaction->setAmount($paypal_amount)
        ->setItemList($item_list)
        ->setDescription('Half Payment');
    }

    $redirect_urls = new RedirectUrls();
    $redirect_urls->setReturnUrl(URL::to('user/registerbrintstatus')) /** Specify return URL **/
      ->setCancelUrl(URL::to('user/registerbrintstatus'));

    $payment = new Payment();
    $payment->setIntent('Sale')
      ->setPayer($payer)
      ->setRedirectUrls($redirect_urls)
      ->setTransactions(array($transaction));
    /** dd($payment->create($this->_api_context));exit; **/
    try {
      $payment->create($this->_api_context);
    } catch (\PayPal\Exception\PPConnectionException $ex) {
      if (\Config::get('app.debug')) {
        \Session::put('error', 'Connection timeout');
        return Redirect::to('/user/package/' . $package_name->p_name);
      } else {
        \Session::put('error', 'Some error occur, sorry for inconvenient');
        return Redirect::to('/user/package/' . $package_name->p_name);
      }
    }
    foreach ($payment->getLinks() as $link) {
      if ($link->getRel() == 'approval_url') {
        $redirect_url = $link->getHref();
        break;
      }
    }

    if ($request->coupon_code == '') {
      $codes = '';
      $code_cal_news = '';
    } else {
      $codes = $code;
      $code_cal_news = $code_cal_new;
    }
    /** add payment ID to session **/
    Session::put(['paypal_payment_id' => $payment->getId(), 'amount' => $amount, 'order_id' => $order_id, 'new_total_amount' => $new_total_amount, 'charge' => $charge, 'total_count' => 1, 'payment_status' => $request->payment_status, 'coupon_code' => $request->coupon_code, 'code' => $codes, 'code_cal_new' => $code_cal_news, 'rate' => $rate, 'total_amount' => $total_amount, 'package_id' => $request->package_id, 'calender_id' => $request->calender_id, 'time_id' => 9]);
    if (isset($redirect_url)) {
      /** redirect to paypal **/
      return Redirect::away($redirect_url);
    }
    \Session::put('error', 'Unknown error occurred');
    return Redirect::to('/user/package/' . $package_name->p_name);


  }









  public function registerbrintstatus()
  {

    // $carts = Cart::join('packages', 'package_id','=','cart.cart_p_id')->join('category','category.category_id','=', 'p_cat_id')->where('cart_user_id', auth()->user()->id)->get();
    /** Get the payment ID before session clear **/
    $payment_id = Session::get('paypal_payment_id');
    $order_id = Session::get('order_id');
    $new_total_amount = Session::get('new_total_amount');
    $charge = Session::get('charge');
    $amount = Session::get('amount');
    $total_selected = Session::get('total_count');
    $total_amount = Session::get('total_amount');
    $payment_status = Session::get('payment_status');
    $coupon_code = Session::get('coupon_code');
    $code = Session::get('code');
    $code_cal_new = Session::get('code_cal_new');
    $rate = Session::get('rate');

    $package_id = Session::get('package_id');
    $calender_id = Session::get('calender_id');
    $time_id = Session::get('time_id');
    $package = Packages::find($package_id);
    // $payment_id = Session::get('paypal_payment_id');
    // $payment_id = Session::get('paypal_payment_id');
    // $payment_id = Session::get('paypal_payment_id');
    // $payment_id = Session::get('paypal_payment_id');
    // $payment_id = Session::get('paypal_payment_id');

    /** clear the session payment ID **/
    Session::forget('paypal_payment_id');
    if (empty(Input::get('PayerID')) || empty(Input::get('token'))) {
      \Session::put('error', 'Payment failed');
      return Redirect::to('/user/package/' . $package->p_name);
    }
    $payment = Payment::get($payment_id, $this->_api_context);
    $execution = new PaymentExecution();
    $execution->setPayerId(Input::get('PayerID'));
    /**Execute the payment **/
    $result = $payment->execute($execution, $this->_api_context);
    if ($result->getState() == 'approved') {


      /////////////////////////////////////////////////////////////////////////
      $order = new Orders;
      $order->order_user_id = auth()->user()->id;
      $order->order_unique_id = $order_id;
      $order->total_amount = $new_total_amount;
      $order->charges = $charge;
      $order->order_payment_type = 'paypal';
      $order->amount_paid = $amount;
      $order->selected = $total_selected;
      if ($payment_status == 'first payment') {
        $order->payment_status = 'first payment';
      } else {
        $order->payment_status = $payment_status;
      }

      $order->order_status = 'processing';

      if ($coupon_code == '') {
        $order->coupon = '';
        $order->coupon_percentage = '';
        $order->coupon_amount = '0';
      } else {

        $order->coupon = $coupon_code;
        $order->coupon_percentage = $code;
        $order->coupon_amount = $code_cal_new;
        Coupon::where('code', $coupon_code)->update(['usage' => 'used', 'user_id' => auth()->user()->id, 'order_id' => $order_id]);
      }


      $order->user_notify = 0;
      $order->admin_notify = 1;
      $save = $order->save();


      if ($save) {

        ///////////////////////////////////////////////////////////////
        //foreach ($carts as $cart) {

        $orderDetail = new OrderDetails;
        $orderDetail->detail_order_id = $order_id;
        $orderDetail->detail_user_id = auth()->user()->id;
        $orderDetail->detail_p_id = $package->package_id;
        $orderDetail->detail_price = $package->p_price * $rate;
        $orderDetail->detail_cat_id = $package->p_cat_id;
        $orderDetail->save();

        //Cart::where('cart_id', $cart->cart_id)->delete();

        // }
//////////////////////////////////////////////////////////////////////////////


        $trans = new Transactions;
        $trans->tran_order_id = $order_id;
        $trans->tran_user_id = auth()->user()->id;
        $trans->amount = $amount;
        $trans->ref_id = $payment_id;
        $trans->trans_payment_type = 'paypal';
        $trans->save();



        $new = new BrintReg;
        $new->b_p_id = $package_id;
        $new->b_c_id = $package->p_cat_id;
        $new->b_order_id = $order_id;
        $new->b_calender_id = $calender_id;
        $new->b_time_id = $time_id;
        $save = $new->save();

        //////////////////////////////////////         

        if (auth()->user()->referred_by != '') {

          $admin = Admin::find(1);
          $referral_percentage = $admin->percentage;
          $get_user = User::where('referral_link', auth()->user()->referred_by)->get();

          foreach ($get_user as $user) {
            $user_id = $user->id;
            $balance = $user->wallet;
          }



          $get_user_order = Orders::where('order_user_id', auth()->user()->id)->get();

          if (count($get_user_order) == 1) {

            $r_cal = ($referral_percentage / 100) * $amount;
            $r_money = ceil($r_cal);
            $wallet = $r_money + $balance;

            $refer = new ReferralBonus;
            $refer->percentage = $referral_percentage;
            $refer->amount = $r_money;
            $refer->order_id = $order_id;
            $refer->referral = auth()->user()->id;
            $refer->referred_by = $user_id;
            $refer->user_notify = 1;
            $refer->admin_notify = 1;
            $refer->save();

            User::where('id', $user_id)->update(['wallet' => $wallet]);

          } else {
            //
          }


        }

        ////////////////////////////////////////////////////////

        Mail::to(auth()->user()->email, auth()->user()->name)->send(new BrintRegMail(auth()->user()->id, $package_id, $package->p_cat_id, $order_id, $calender_id, $time_id, 'user'));

        Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new BrintRegMail(auth()->user()->id, $package_id, $package->p_cat_id, $order_id, $calender_id, $time_id, 'user'));

        ////////////////////////////////////////////////////////////////////////////////////////////////////

        Mail::to(auth()->user()->email, auth()->user()->name)->send(new OrderMail(auth()->user()->name, ceil($total_amount * $rate), $amount, $order_id, 'user'));

        // Mail::to('lasisisaheed5@gmail.com', 'Admin')->send(new OrderMail(auth()->user()->name,12000 + 30, 20000,'SP_PK_05051196_OI1J', 'user'));

        Mail::to('hello@swiftprofile.com', 'Admin')->send(new OrderMail(auth()->user()->name, ceil($total_amount * $rate), $amount, $order_id, 'admin'));
        ////////////////////////////////////////////////////////
        Session::flash('success', 'Your transaction was successful, Order ID ' . $order_id);

        return redirect('/user/package/' . $package->p_name);



      } else {

        Session::flash('error', 'Transaction Failed, Please Try Again Later!');

        return redirect('/user/package/' . $package->p_name);

      }

      /* Save order in database */
      \Session::put('success', 'Payment success');
      return Redirect::to('/user/package/' . $package->p_name);
    }
    \Session::put('error', 'Payment failed');
    return Redirect::to('/user/package/' . $package->p_name);
  }














public function freeBrintRegistration(Request $request){

$calender_id = $request->calender_id;
$package_id = $request->package_id;
$user_id = auth()->user()->id;
$package = Packages::find($package_id);
$user = User::find($user_id);

if ($calender_id == '') {

      Session::flash('error', 'Please kindly select a cohort');

      return redirect('/user/package/' . $package->p_name);
}


if ($package_id == '') {

      Session::flash('error', 'Package is required');

      return redirect('/user/package/' . $package->p_name);
}


if ($package->p_price != 0) {

      Session::flash('error', 'This course is not free at the moment!');

      return redirect('/user/package/' . $package->p_name);
}


$check = FreeBrint::where('user_id',$user_id)->where('calender_id',$calender_id)->count();



if ($check > 0) {

      Session::flash('error', 'You have already applied for this free cohort. Thanks!');

      return redirect('/user/package/' . $package->p_name);
}


$create = new FreeBrint;
$create->user_id = $user_id;
$create->package_id = $package_id;
$create->calender_id = $calender_id;
$create->status = 'PENDING';

if($create->save()){
  //Mail
  Mail::to(auth()->user()->email, auth()->user()->name)->send(new FreeBrintMail(auth()->user()->name, $package_id, $calender_id, $create->id, 'user'));

  Mail::to('hello@swiftprofile.com', 'Admin')->send(new FreeBrintMail(auth()->user()->name, $package_id, $calender_id, $create->id, 'admin'));

  Session::flash('success', 'Congratulations!. Your free registration was submitted successfully.');
  return redirect('/user/package/' . $package->p_name);
}else{
   Session::flash('error', 'Error: Please try again later !');
   return redirect('/user/package/' . $package->p_name);
}




  //
}














}