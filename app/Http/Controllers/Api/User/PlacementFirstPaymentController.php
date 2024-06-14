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

class PlacementFirstPaymentController extends Controller
{
    // private $_api_context;
    // /**
    //  * Create a new AuthController instance.
    //  *
    //  * @return void
    //  */
    // public function __construct()
    // {
    //     # By default we are using here auth:api middleware
    //     $this->middleware('auth:api');
    //     /** PayPal api context **/
    //     $paypal_conf = \Config::get('paypal');
    //     $this->_api_context = new ApiContext(
    //         new OAuthTokenCredential(
    //             $paypal_conf['client_id'],
    //             $paypal_conf['secret']
    //         )
    //     );
    //     $this->_api_context->setConfig($paypal_conf['settings']);
    // }

    // /**
    //  * Get a JWT via given credentials.
    //  *
    //  * @return \Illuminate\Http\JsonResponse
    //  */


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

        $placement = Placement::find($request->placement_id);


        if ($request->coupon_code != '') {
            $coupon_code = PlacementCoupon::where('code', $request->coupon_code)->where('usage', 'active')->get();

            if (count($coupon_code) != 1) {

                //Session::flash('error', 'Invalid Coupon code / Used!');
                //return redirect('/user/placement/payment/' . $placement->unique_code);
                return response()->json(['success' => false, 'message' => 'Invalid Coupon code / Used!'], 400);
            } else {


                foreach ($coupon_code as $c) {
                    $code = $c->percentage;
                }

                $code_cal = ($code / 100) * $placement->amount;
                $code_cal_new = ceil($code_cal);

                $pay = (25 / 100) * $placement->amount;

                $new_pay = $placement->amount - $code_cal_new;

                //$amount = ceil($pay - $code_cal_new);
                $amount = (25 / 100) * $new_pay;

            }
            //----------------------------------//
        } else {

            $amount = (25 / 100) * $placement->amount;
        }


        $char = (2.90 / 100) * $amount + 0.50;
        $charge = ceil($char);
        //-----------------------------------------------//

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

        $redirect_urls->setReturnUrl(route('api.user.payment.placement.execute-first-payment'))
            ->setCancelUrl(route('api.user.payment.placement.cancel-first-payment'));

        $payment = new Payment();
        $payment->setIntent('Sale')
            ->setPayer($payer)
            ->setRedirectUrls($redirect_urls)
            ->setTransactions(array($transaction));

        try {
            $payment->create($this->payPal->getApiContext());

            return response()->json(['success' => true, 'approval_url' => $payment->getApprovalLink()], 200);
        } catch (\Exception $ex) {
            return response()->json(['success' => true, 'error' => 'Payment creation failed.'], 500);
        }


        //return response()->json($placement);
    }


    public function execute(Request $request)
    {
        $paymentId = $request->input('paymentId');
        $payerId = $request->input('PayerID');
        $placement_id = $request->input('placement_id');
        $coupon_code = $request->input('coupon_code');

        $payment = Payment::get($paymentId, $this->payPal->getApiContext());

        $execution = new PaymentExecution();
        $execution->setPayerId($payerId);

        try {
            $result = $payment->execute($execution, $this->payPal->getApiContext());
            // dd(str_replace('.00', '', $payment->transactions[0]->amount->total));
            //dd($result);
            $amount = str_replace('.00', '', $payment->transactions[0]->amount->total);
            $placement = Placement::find($placement_id);

            //----------------------------------------------------//

            $placement->paid = $amount;
            $placement->payment_status = 'FPP';

            if ($coupon_code != '') {
                $coupon = PlacementCoupon::where('code', $coupon_code)->get()->first();
                $code = $coupon->percentage;
                $code_cal = ($code / 100) * $placement->amount;
                $code_cal_new = ceil($code_cal);

                $placement->amount = $placement->amount - $code_cal_new;
                $placement->coupon = $coupon_code;
                $placement->coupon_percentage = $code;
                $placement->coupon_amount = $code_cal_new;
                PlacementCoupon::where('code', $coupon_code)->update(['usage' => 'used', 'user_id' => auth()->user()->id, 'placement_id' => $placement_id]);
            }

            $save = $placement->save();

            if ($save) {

                //---------------------------------------------//
                $trans = new Transactions;
                $trans->tran_order_id = $placement->unique_code;
                $trans->tran_user_id = auth()->user()->id;
                $trans->amount = $amount;
                $trans->ref_id = $paymentId;
                $trans->trans_payment_type = 'paypal';
                $trans->save();

                //---------------------------------------------//

                Mail::to(auth()->user()->email, auth()->user()->name)->send(new PlacementPaymentMail(auth()->user()->name, $placement->unique_code, $amount, 'FPP', 'user'));
                Mail::to('hello@swiftprofile.com', 'Admin')->send(new PlacementPaymentMail(auth()->user()->name, $placement->unique_code, $amount, 'FPP', 'admin'));

                //---------------------------------------------//

            }

            return response()->json(['message' => 'Payment executed successfully.'], 200);
            //return response()->json($result);
        } catch (\Exception $ex) {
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
        $placement = Placement::find($id);
        $amount = (25 / 100) * $placement->amount;
        $desc = "25% of £" . number_format($placement->amount);
        $sub_total = "£" . $amount;
        $total = "£" . $amount;
        return response()->json(['success' => true, 'desc' => $desc, 'sub_total' => $sub_total, 'total' => $total, 'data' => $placement], 200);
    }



    public function coupon(Request $request)
    {

        $placement = Placement::find($request->placement_id);
        $coupon = PlacementCoupon::where('code', $request->coupon_code)->where('usage', 'active')->get()->first();

        if ($coupon) {


            $code = $coupon->percentage;


            $code_cal = ($code / 100) * $placement->amount;
            $code_cal_new = ceil($code_cal);

            $pay = (25 / 100) * $placement->amount;

            $new_pay = $placement->amount - $code_cal_new;

            //$amount = ceil($pay - $code_cal_new);
            $amount = (25 / 100) * $new_pay;

            $desc = "You are paying 25% of £" . number_format($new_pay);

            return response()->json(['success' => true, 'percentage' => $code, 'total_amount' => "£" . number_format($placement->amount), 'amount' => "£" . $amount, 'new_total_amount' => "£" . number_format($new_pay), 'discount' => "£" . $code_cal_new, 'desc' => $desc]);
        } else {

            return response()->json(['success' => false, 'message' => 'Invalid or Used Code']);
        }




    }




    //
}