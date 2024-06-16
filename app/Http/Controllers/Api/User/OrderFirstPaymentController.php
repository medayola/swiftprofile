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
use App\Mail\BalanceMail;
use DB;
use App\FileUpload;
use File;
use App\AdminUploadFile;
use App\Mail\FileUploadMail;
use App\PaymentSystem;
use App\CourseOverview;
use URL;

class OrderFirstPaymentController extends Controller
{



    private $payPal;

    public function __construct(PayPalService $payPal)
    {
        $this->middleware('auth:api');
        $this->payPal = $payPal;
    }


    public function create(Request $request)
    {

        $system = PaymentSystem::where('abbr', auth()->user()->country_name)->get()->first();

        $symbol = $system->payment_symbol;
        $payment_code = $system->payment_code;
        $rate = $system->rate;

        $carts = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->join('category', 'category.category_id', '=', 'p_cat_id')->where('cart_user_id', auth()->user()->id)->get();
        $total_selected = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->where('cart_user_id', auth()->user()->id)->count();
        $total_amount = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->where('cart_user_id', auth()->user()->id)->sum('p_price');

        $new_total_amount = $total_amount * $rate;

        if ($request->payment_status == 'first payment' and $new_total_amount < 350) {
            //Session::flash('error', 'Sorry 3-times payment apply only to payment of ' . $symbol . '350 and above Thanks!');
            //return redirect('/user/checkout');
            return response()->json(['success' => false, 'message' => 'Sorry 3-times payment only applys to payment of ' . $symbol . '350 and above Thanks!'], 400);
        }


        if ($request->payment_status == 'half' and $new_total_amount < 350) {

            //Session::flash('error', 'Sorry part payment apply only to payment of ' . $symbol . '350 and above Thanks!');
            //return redirect('/user/checkout');
            return response()->json(['success' => false, 'message' => 'Sorry part payment only applys to payment of ' . $symbol . '350 and above Thanks!'], 400);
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

                //Session::flash('error', 'Invalid Coupon code / Used!');
                //return redirect('/user/checkout');
                return response()->json(['success' => false, 'message' => 'Invalid Coupon code / Used!'], 400);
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

        $redirect_urls->setReturnUrl(route('api.user.payment.order.execute-first-payment'))
            ->setCancelUrl(route('api.user.payment.order.cancel-first-payment'));


        $payment = new Payment();
        $payment->setIntent('Sale')
            ->setPayer($payer)
            ->setRedirectUrls($redirect_urls)
            ->setTransactions(array($transaction));

        if ($request->coupon_code == '') {
            $codes = '';
            $code_cal_news = '';
        } else {
            $codes = $code;
            $code_cal_news = $code_cal_new;
        }

        try {
            $payment->create($this->payPal->getApiContext());

            return response()->json(['success' => true, 'amount' => $amount, 'order_id' => $order_id, 'new_total_amount' => $new_total_amount, 'charge' => $charge, 'total_count' => $total_selected, 'payment_status' => $request->payment_status, 'coupon_code' => $request->coupon_code, 'code' => $codes, 'code_cal_new' => $code_cal_news, 'rate' => $rate, 'total_amount' => $total_amount, 'approval_url' => $payment->getApprovalLink()], 200);
        } catch (\Exception $ex) {
            return response()->json(['success' => true, 'error' => 'Payment creation failed.'], 500);
        }


        //return response()->json($order_id);
    }




    public function execute(Request $request)
    {
        $paymentId = $request->input('paymentId');
        $payerId = $request->input('PayerID');
        $order_id = $request->input('order_id');
        $new_total_amount = $request->input('new_total_amount');
        $charge = $request->input('charge');
        $amount = $request->input('amount');
        $total_selected = $request->input('total_count');
        $total_amount = $request->input('total_amount');
        $payment_status = $request->input('payment_status');
        $coupon_code = $request->input('coupon_code');
        $code = $request->input('code');
        $code_cal_new = $request->input('code_cal_new');
        $rate = $request->input('rate');
        $carts = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->join('category', 'category.category_id', '=', 'p_cat_id')->where('cart_user_id', auth()->user()->id)->get();


        $payment = Payment::get($paymentId, $this->payPal->getApiContext());

        $execution = new PaymentExecution();
        $execution->setPayerId($payerId);



        try {
            $result = $payment->execute($execution, $this->payPal->getApiContext());
            // dd(str_replace('.00', '', $payment->transactions[0]->amount->total));
            //dd($result);
            //$amount = str_replace('.00', '', $payment->transactions[0]->amount->total);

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


            // if ($save) {

            ///////////////////////////////////////////////////////////////
            foreach ($carts as $cart) {

                $orderDetail = new OrderDetails;
                $orderDetail->detail_order_id = $order_id;
                $orderDetail->detail_user_id = auth()->user()->id;
                $orderDetail->detail_p_id = $cart->package_id;
                $orderDetail->detail_price = $cart->p_price * $rate;
                $orderDetail->detail_cat_id = $cart->p_cat_id;
                $orderDetail->save();

                Cart::where('cart_id', $cart->cart_id)->delete();

            }
            //////////////////////////////////////////////////////////////////////////////


            $trans = new Transactions;
            $trans->tran_order_id = $order_id;
            $trans->tran_user_id = auth()->user()->id;
            $trans->amount = $amount;
            $trans->ref_id = $payerId;
            $trans->trans_payment_type = 'paypal';
            $trans->save();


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
            Mail::to(auth()->user()->email, auth()->user()->name)->send(new OrderMail(auth()->user()->name, ceil($total_amount * $rate), $amount, $order_id, 'user'));

            // Mail::to('lasisisaheed5@gmail.com', 'Admin')->send(new OrderMail(auth()->user()->name,12000 + 30, 20000,'SP_PK_05051196_OI1J', 'user'));
            Mail::to('hello@swiftprofile.com', 'Admin')->send(new OrderMail(auth()->user()->name, ceil($total_amount * $rate), $amount, $order_id, 'admin'));
            ////////////////////////////////////////////////////////
            //     Session::flash('success', 'Your transaction was successful, Order ID ' . $order_id);

            //     return redirect('/user/cart');



            // } else {

            //     Session::flash('error', 'Transaction Failed, Please Try Again Later!');

            //     return redirect('/user/checkout');

            // }

            return response()->json(['message' => 'Payment executed successfully.'], 200);
            //return response()->json($result);
        } catch (\Exception $ex) {
            // return response()->json($ex);
            return response()->json(['error' => 'Payment execution failed.'], 500);
        }



    }




    public function cancel()
    {
        return response()->json(['success' => true, 'message' => 'Payment cancelled.'], 200);
    }

    public function success()
    {
        return response()->json(['success' => true, 'message' => 'Payment successful.'], 200);
    }

    public function error()
    {
        return response()->json(['success' => false, 'message' => 'Payment error occurred.'], 500);
    }




    //
}