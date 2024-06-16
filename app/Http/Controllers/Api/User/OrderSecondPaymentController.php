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

class OrderSecondPaymentController extends Controller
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
        $code = $system->payment_code;
        $rate = $system->rate;

        $order = Orders::find($request->order_id);

        $fifty = (50 / 100) * $order->total_amount;
        $three = (50 / 100) * $fifty;

        $half = $three;
        $old_amount_paid = $order->amount_paid;
        $old_charges = $order->charges;
        $char = (2.90 / 100) * $half + 0.50;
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

        $redirect_urls->setReturnUrl(route('api.user.payment.order.execute-second-payment'))
            ->setCancelUrl(route('api.user.payment.order.cancel-second-payment'));


        $payment = new Payment();
        $payment->setIntent('Sale')
            ->setPayer($payer)
            ->setRedirectUrls($redirect_urls)
            ->setTransactions(array($transaction));


        try {
            $payment->create($this->payPal->getApiContext());

            return response()->json(['success' => true, 'order_id' => $request->order_id, 'new_charges' => $new_charges, 'amount' => $amount, 'new_amount_paid' => $new_amount_paid, 'approval_url' => $payment->getApprovalLink()], 200);
        } catch (\Exception $ex) {
            return response()->json(['success' => true, 'error' => 'Payment creation failed.'], 500);
        }


        //return response()->json('okay');

    }



    public function execute(Request $request)
    {
        $paymentId = $request->input('paymentId');
        $payerId = $request->input('PayerID');
        $order_id = $request->input('order_id');
        $amount = $request->input('amount');
        $new_amount_paid = $request->input('new_amount_paid');
        $new_charges = $request->input('new_charges');
        $order = Orders::find($order_id);

        $payment = Payment::get($paymentId, $this->payPal->getApiContext());

        $execution = new PaymentExecution();
        $execution->setPayerId($payerId);


        try {
            $result = $payment->execute($execution, $this->payPal->getApiContext());
            // dd(str_replace('.00', '', $payment->transactions[0]->amount->total));
            //dd($result);
            //$amount = str_replace('.00', '', $payment->transactions[0]->amount->total);



            //////////////////////////////////////////////////////////////////////////////////////////

            $order->amount_paid = $new_amount_paid;
            $order->charges = $new_charges;
            $order->payment_status = 'second payment';
            $order->user_notify = 0;
            $order->admin_notify = 1;
            $save = $order->save();




            //////////////////////////////////////////////////////////////////////////////


            $trans = new Transactions;
            $trans->tran_order_id = $order->order_unique_id;
            $trans->tran_user_id = auth()->user()->id;
            $trans->amount = $amount;
            $trans->ref_id = $paymentId;
            $trans->trans_payment_type = 'paypal';
            $trans->save();


            //////////////////////////////////////

            ////////////////////////////////////////////////////////
            Mail::to(auth()->user()->email, auth()->user()->name)->send(new BalanceMail(auth()->user()->name, $amount, $order->order_unique_id, 'user'));

            // Mail::to('lasisisaheed5@gmail.com', 'Admin')->send(new OrderMail(auth()->user()->name,12000 + 30, 20000,'SP_PK_05051196_OI1J', 'user'));

            Mail::to('hello@swiftprofile.com', 'Admin')->send(new BalanceMail(auth()->user()->name, $amount, $order->order_unique_id, 'admin'));
            ////////////////////////////////////////////////////////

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



    public function checkout($id)
    {
        $system = PaymentSystem::where('abbr', auth()->user()->country_name)->get()->first();

        $symbol = $system->payment_symbol;
        $code = $system->payment_code;
        $rate = $system->rate;

        $order = Orders::find($id);

        $fifty = (50 / 100) * $order->total_amount;
        $three = (50 / 100) * $fifty;

        $half = $three;
        $char = (2.90 / 100) * $half + 0.50;
        $charge = ceil($char);

        $desc = "Second Payment";
        $sub_total = $symbol . "" . round($half);
        $total = $symbol . "" . round($half);
        return response()->json(['success' => true, 'desc' => $desc, 'sub_total' => $sub_total, 'total' => $total, 'data' => $order], 200);
    }


    //
}