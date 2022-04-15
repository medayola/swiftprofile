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

class SecondPaymentController extends Controller
{
    private $_api_context;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        /** PayPal api context **/
        $paypal_conf = \Config::get('paypal');
        $this->_api_context = new ApiContext(new OAuthTokenCredential(
            $paypal_conf['client_id'],
            $paypal_conf['secret'])
        );
        $this->_api_context->setConfig($paypal_conf['settings']);
    }


    // public function index()
    // {
    //     return view('paywithpaypal');
    // }



    public function secondpaypal(Request $request)
    {

    	$systems = PaymentSystem::where('abbr',auth()->user()->country_name)->get();

    foreach ($systems as $sys) {
        
        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;

    }

$order = Orders::find($request->order_id);
  //   if ($order->coupon == '') {
  //    $three = $order->total_amount - $order->amount_paid;
  // }else{
    
  //   $code_cal = ($order->coupon_percentage/100) * $order->total_amount;
  //   $code_cal_new = ceil($code_cal);
  //   $amount_use = $order->total_amount - $code_cal_new;
  //    $three = $amount_use - $order->amount_paid;
  // }

    // $half = $three / 2;

    $fifty = (50/100) * $order->total_amount;
    $three = (50/100) * $fifty;
 
    $half = $three;
    $old_amount_paid = $order->amount_paid;
    $old_charges = $order->charges;
    $char = (2.90/100) * $half + 0.50;
    $charge = ceil($char);

    $amount = $half;
    $new_amount_paid = $amount + $old_amount_paid;
    $new_charges = $old_charges + $charge;


        $payer = new Payer();
        $payer->setPaymentMethod('paypal');
        $item_1 = new Item();
        $item_1->setName($order->order_unique_id) /** item name **/
            ->setCurrency($code)
            ->setQuantity(1)
            ->setPrice($amount); /** unit price **/
        $item_list = new ItemList();
        $item_list->setItems(array($item_1));
        $paypal_amount = new Amount();
        $paypal_amount->setCurrency($code)
            ->setTotal($amount);
        $transaction = new Transaction();
        $transaction->setAmount($paypal_amount)
            ->setItemList($item_list)
            ->setDescription('Second Payment');
        $redirect_urls = new RedirectUrls();
        $redirect_urls->setReturnUrl(URL::to('user/secondstatus')) /** Specify return URL **/
            ->setCancelUrl(URL::to('user/secondstatus'));
            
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
                return Redirect::to('/user/secondpayment/'.$order->order_unique_id);
            } else {
                \Session::put('error', 'Some error occur, sorry for inconvenient');
                return Redirect::to('/user/secondpayment/'.$order->order_unique_id);
            }
        }
        foreach ($payment->getLinks() as $link) {
            if ($link->getRel() == 'approval_url') {
                $redirect_url = $link->getHref();
                break;
            }
        }
        /** add payment ID to session **/
        Session::put(['paypal_payment_id'=>$payment->getId(), 'order_id'=>$request->order_id,'new_charges'=>$new_charges,'amount'=>$amount,'new_amount_paid'=>$new_amount_paid]);
        if (isset($redirect_url)) {
            /** redirect to paypal **/
            return Redirect::away($redirect_url);
        }
        \Session::put('error', 'Unknown error occurred');
        return Redirect::to('/user/secondpayment/'.$order->order_unique_id);
    }



    public function getPaymentStatus()
    {
        /** Get the payment ID before session clear **/
        $payment_id = Session::get('paypal_payment_id');
        $order_id = Session::get('order_id');
        $amount = Session::get('amount');
        $new_amount_paid = Session::get('new_amount_paid');
        $new_charges = Session::get('new_charges');
        $order = Orders::find($order_id);	
 

        /** clear the session payment ID **/
        Session::forget('paypal_payment_id');
        if (empty(Input::get('PayerID')) || empty(Input::get('token'))) {
            \Session::put('error', 'Payment failed');
            return Redirect::to('/user/secondpayment/'.$order->order_unique_id);
        }
        $payment = Payment::get($payment_id, $this->_api_context);
        $execution = new PaymentExecution();
        $execution->setPayerId(Input::get('PayerID'));
        /**Execute the payment **/
        $result = $payment->execute($execution, $this->_api_context);
        if ($result->getState() == 'approved') {

//////////////////////////////////////////////////////////////////////////////////////////
        
       	  $order->amount_paid = $new_amount_paid;
          $order->charges = $new_charges;
          $order->payment_status = 'second payment';
          $order->user_notify = 0;
          $order->admin_notify = 1;
          $save = $order->save();

          if ($save) {
          

            //////////////////////////////////////////////////////////////////////////////


          $trans = new Transactions;
          $trans->tran_order_id = $order->order_unique_id;
          $trans->tran_user_id = auth()->user()->id;
          $trans->amount = $amount;
          $trans->ref_id = $payment_id;
          $trans->trans_payment_type = 'paypal';
          $trans->save();


 //////////////////////////////////////

 ////////////////////////////////////////////////////////
  Mail::to(auth()->user()->email, auth()->user()->name)->send(new BalanceMail(auth()->user()->name,$amount,$order->order_unique_id, 'user'));

  // Mail::to('lasisisaheed5@gmail.com', 'Admin')->send(new OrderMail(auth()->user()->name,12000 + 30, 20000,'SP_PK_05051196_OI1J', 'user'));
  
    Mail::to('hello@swiftprofile.com', 'Admin')->send(new BalanceMail(auth()->user()->name,$amount,$order->order_unique_id, 'admin'));
////////////////////////////////////////////////////////
Session::flash('success', 'Your transaction was successful'); 
  return redirect('/user/invoice/'.$order->order_unique_id);

          }else{
            Session::flash('error', 'Transaction Failed, Please Try Again Later!');
          
        return redirect('/user/secondpayment/'.$order->order_unique_id);
          }

            /* Save order in database */
            \Session::put('success', 'Payment success');
            return Redirect::to('/user/invoice/'.$order->order_unique_id);
        }
        \Session::put('error', 'Payment failed');
        return Redirect::to('/user/secondpayment/'.$order->order_unique_id);
    }
}