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

class PlacementFourthPaymentController extends Controller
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


        $placement = Placement::find($request->placement_id);
        $amount = (25 / 100) * $placement->amount;

        $char = (2.90 / 100) * $amount + 0.50;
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
            ->setDescription('Fourth Placement Payment');
        $redirect_urls = new RedirectUrls();


        $redirect_urls->setReturnUrl(route('api.user.payment.placement.execute-fourth-payment'))
            ->setCancelUrl(route('api.user.payment.placement.cancel-fourth-payment'));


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

    }




    public function execute(Request $request)
    {
        $paymentId = $request->input('paymentId');
        $payerId = $request->input('PayerID');
        $placement_id = $request->input('placement_id');

        $payment = Payment::get($paymentId, $this->payPal->getApiContext());

        $execution = new PaymentExecution();
        $execution->setPayerId($payerId);

        //dd($payment);

        try {
            $result = $payment->execute($execution, $this->payPal->getApiContext());
            // dd(str_replace('.00', '', $payment->transactions[0]->amount->total));
            //dd($result);
            $amount = str_replace('.00', '', $payment->transactions[0]->amount->total);
            $placement = Placement::find($placement_id);
            $new_amount = $placement->paid + $amount;
            $order = Orders::where('order_unique_id', $placement->unique_code)->get()->first();

            $placement->paid = $new_amount;
            $placement->payment_status = 'Full';
            $save = $placement->save();

            if ($save) {
                if ($order) {

                    $order->amount_paid = $order->total_amount;
                    $order->payment_status = 'full';
                    $order->save();
                }



                //----------------------------------------------------//
                $trans = new Transactions;
                $trans->tran_order_id = $placement->unique_code;
                $trans->tran_user_id = auth()->user()->id;
                $trans->amount = $amount;
                $trans->ref_id = $payerId;
                $trans->trans_payment_type = 'paypal';
                $trans->save();

                //----------------------------------------------------//

                Mail::to(auth()->user()->email, auth()->user()->name)->send(new PlacementPaymentMail(auth()->user()->name, $placement->unique_code, $amount, 'balance payment', 'user'));
                Mail::to('hello@swiftprofile.com', 'Admin')->send(new PlacementPaymentMail(auth()->user()->name, $placement->unique_code, $amount, 'balance payment', 'admin'));

                //----------------------------------------------------//

            }

            return response()->json(['message' => 'Payment executed successfully.'], 200);
            //return response()->json($result);
        } catch (\Exception $ex) {
            //dd($ex);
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
        $desc = "100% of £" . number_format((25 / 100) * $placement->amount);
        $sub_total = "£" . round($amount);
        $total = "£" . round($amount);
        return response()->json(['success' => true, 'desc' => $desc, 'sub_total' => $sub_total, 'total' => $total, 'data' => $placement], 200);
    }


    //
}