<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Packages;
use DB;
use App\Calender;
use App\CalenderTime;
use App\BrintVideo;
use File;
use App\BrintAccess;
use App\User;
use App\Orders;
use App\Category;
use App\AltVideoAccess;
use App\PaymentSystem;
use App\OrderDetails;
use App\SingleAccess;
use App\BrintReg;
use App\BrintUpload;
use Mail;
use App\Mail\ManualPaymentMail;
use App\VideoView;
use Storage;
use App\Mail\BrintRegMail;
use App\Transactions;

class ManualPaymentController extends Controller
{
    

   public function __construct()
    {
        $this->middleware('admin');
    }



    public function manual(Request $request){
    	if ($request->ajax()) {

    $orders = Orders::where('order_unique_id', $request->manual_order_id)->get();

foreach ($orders as $key) {
    $id = $key->order_id;
 }

 $user = User::find($request->manual_user_id);

      $total_count = count(Transactions::all());

        if (strlen($total_count) == 1) {
    $total_count_new =  '000'.$total_count;
  }elseif (strlen($total_count) == 2) {
    $total_count_new =  '00'.$total_count;
  }elseif (strlen($total_count) == 3) {
    $total_count_new =  '0'.$total_count;
  }else{
    $total_count_new =  $total_count;
  }

   $ref_id = 'SP_MANUAL_PAYMENT_'.auth()->guard('admin')->user()->id.'_'.$user->id.'_'.$total_count_new;


 		$payment_type = '';
         $amount = $request->amount;

         $order = Orders::find($id);
         $c = $order->coupon_amount;
         $p = $order->amount_paid;
         $t = $order->total_amount;
         $a = $c + $p;
         $b = abs($a - $t);

         $money = abs($p + $amount);

         if ($p + $amount == $t) {
         	$payment_type = 'full payment';
         	$order->payment_status = 'full';
			}else{
         	$payment_type = 'part payment';
         	$order->payment_status = 'manual';
         	}

          
         	$order->amount_paid = $money;
         	

         	if ($order->save()) {
         		
         		/////////////////////////////
 		$trans = new Transactions;
          $trans->tran_order_id = $request->manual_order_id;
          $trans->tran_user_id = $request->manual_user_id;
          $trans->amount = $amount;
          $trans->ref_id = $ref_id;
          $trans->trans_payment_type = 'manual';
          $trans->save();
         		/////////////////////////////

   Mail::to($user->email, $user->name)->send(new ManualPaymentMail($user->name,$amount,$payment_type,$request->manual_order_id,$request->user_symbol,'user'));

	Mail::to('task@swiftprofile.com', 'Task Mail')->send(new ManualPaymentMail($user->name,$amount,$payment_type,$request->manual_order_id,$request->user_symbol,'admin'));
         		return response()->json(1);
         	}else{
         		return response()->json('Error, Please Try Again');
         	}


    		
    		
    	}
    }











}
