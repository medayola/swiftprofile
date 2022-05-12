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
use App\PlacementCoupon;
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

class UserPlacementPaymentOneController extends Controller
{
      

    private $_api_context;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {

    	$this->middleware('auth');
        /** PayPal api context **/
        $paypal_conf = \Config::get('paypal');
        $this->_api_context = new ApiContext(new OAuthTokenCredential(
            $paypal_conf['client_id'],
            $paypal_conf['secret'])
        );
        $this->_api_context->setConfig($paypal_conf['settings']);
    }






 public function paypal(Request $request)
    {

    $systems = PaymentSystem::where('abbr',auth()->user()->country_name)->get();

    foreach ($systems as $sys) {
        
        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;

    }

    //$amount = 0;
	$placement = Placement::find($request->placement_id);
	

    if ($request->coupon_code != '') {
$coupon_code = PlacementCoupon::where('code', $request->coupon_code)->where('usage','active')->get();

if (count($coupon_code) != 1) {

         Session::flash('error', 'Invalid Coupon code / Used!');
          
    return redirect('/user/placement/payment/'.$placement->unique_code);
       }else{


        foreach ($coupon_code as $c) {
          $code = $c->percentage;
        }

          $code_cal = ($code/100) * $placement->amount;
          $code_cal_new = ceil($code_cal);

          $pay = (25/100) * $placement->amount;

          $new_pay = $placement->amount - $code_cal_new;

          //$amount = ceil($pay - $code_cal_new);
          $amount = (25/100) * $new_pay;

       }
//----------------------------------//
    }else{

        $amount = (25/100) * $placement->amount;
    }

  $char = (2.90/100) * $amount + 0.50;
  $charge = ceil($char);


        $payer = new Payer();
        $payer->setPaymentMethod('paypal');
        $item_1 = new Item();
        $item_1->setName($placement->unique_code) /** item name **/
            ->setCurrency('GBP')
            ->setQuantity(1)
            ->setPrice($amount); /** unit price **/
        $item_list = new ItemList();
        $item_list->setItems(array($item_1));
        $paypal_amount = new Amount();
        $paypal_amount->setCurrency('GBP')
            ->setTotal($amount);
        $transaction = new Transaction();
        $transaction->setAmount($paypal_amount)
            ->setItemList($item_list)
            ->setDescription('First Placement Payment');
        $redirect_urls = new RedirectUrls();
        $redirect_urls->setReturnUrl(URL::to('/user/placement/status')) /** Specify return URL **/
            ->setCancelUrl(URL::to('/user/placement/status'));
            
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
                return Redirect::to('/user/placement/payment/'.$placement->unique_code);
            } else {
                \Session::put('error', 'Some error occur, sorry for inconvenient');
                return Redirect::to('/user/placement/payment/'.$placement->unique_code);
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
        }else{
          $codes = $code;
          $code_cal_news = $code_cal_new;
        }


        /** add payment ID to session **/
        Session::put(['paypal_payment_id'=>$payment->getId(), 'placement_id'=>$request->placement_id,'amount'=>$amount,'coupon_code'=>$request->coupon_code,'code'=>$codes,'code_cal_new'=>$code_cal_news]);
        if (isset($redirect_url)) {
            /** redirect to paypal **/
            return Redirect::away($redirect_url);
        }
        \Session::put('error', 'Unknown error occurred');
        return Redirect::to('/user/placement/payment/'.$placement->unique_code);
    }







        public function getPaymentStatus()
    {
        /** Get the payment ID before session clear **/
        $payment_id = Session::get('paypal_payment_id');
        $placement_id = Session::get('placement_id');
        $amount = Session::get('amount');
        $placement = Placement::find($placement_id);	
        $coupon_code = Session::get('coupon_code');
        $code = Session::get('code');
        $code_cal_new = Session::get('code_cal_new');
 

        /** clear the session payment ID **/
        Session::forget('paypal_payment_id');
        if (empty(Input::get('PayerID')) || empty(Input::get('token'))) {
            \Session::put('error', 'Payment failed');
            return Redirect::to('/user/placement/payment/'.$placement->unique_code);
        }
        $payment = Payment::get($payment_id, $this->_api_context);
        $execution = new PaymentExecution();
        $execution->setPayerId(Input::get('PayerID'));
        /**Execute the payment **/
        $result = $payment->execute($execution, $this->_api_context);
        if ($result->getState() == 'approved') {

//////////////////////////////////////////////////////////////////////////////////////////
        
       	  $placement->paid = $amount;
          $placement->payment_status = 'FPP';

            if ($coupon_code != '') {
          $placement->amount = $placement->amount - $code_cal_new;
          $placement->coupon = $coupon_code;
          $placement->coupon_percentage = $code;
          $placement->coupon_amount = $code_cal_new;
    PlacementCoupon::where('code',$coupon_code)->update(['usage'=>'used', 'user_id'=>auth()->user()->id, 'placement_id' => $placement_id]);
          }
          $save = $placement->save();

          if ($save) {
          

            //////////////////////////////////////////////////////////////////////////////


          $trans = new Transactions;
          $trans->tran_order_id = $placement->unique_code;
          $trans->tran_user_id = auth()->user()->id;
          $trans->amount = $amount;
          $trans->ref_id = $payment_id;
          $trans->trans_payment_type = 'paypal';
          $trans->save();


 //////////////////////////////////////

 ////////////////////////////////////////////////////////
  Mail::to(auth()->user()->email, auth()->user()->name)->send(new PlacementPaymentMail(auth()->user()->name,$placement->unique_code,$amount,'FPP', 'user'));

  
    Mail::to('hello@swiftprofile.com', 'Admin')->send(new PlacementPaymentMail(auth()->user()->name,$placement->unique_code,$amount,'FPP', 'admin'));
////////////////////////////////////////////////////////
Session::flash('success', 'Your transaction was successful'); 
  return redirect('/user/placement/payment/'.$placement->unique_code);

          }else{
            Session::flash('error', 'Transaction Failed, Please Try Again Later!');
          
        return redirect('/user/placement/payment/'.$placement->unique_code);
          }

            /* Save order in database */
            \Session::put('success', 'Payment success');
            return Redirect::to('/user/placement/payment/'.$placement->unique_code);
        }
        \Session::put('error', 'Payment failed');
        return Redirect::to('/user/placement/payment/'.$placement->unique_code);
    }























}
