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
use App\Mail\ManualOrderMail;
use App\Transactions;
use App\Coupon;
use App\PaymentComment;

class ManualPaymentController extends Controller
{
    

   public function __construct()
    {
        $this->middleware('admin');
    }



    public function create(){

       $title = "Create";
       return view('AdminPages.manual.create')->with(['title' => $title]);
    }


    public function fetchUser(Request $request){
      if ($request->ajax()) {
        
        $user = User::where('email',$request->email)->get();

        if (count($user) > 0) {

          foreach ($user as $key) {
           $id = $key->id;
          }
          return response()->json(['status'=>1, 'user'=>$id]);
        }else{
          return response()->json(['status'=> 'Email does not Exist!!!', 'user'=> '']);
        }

      }
    }



    public function brintmanual($id){

      $title = "Brint Manual Payment";
      $user = User::find($id);
       $payments = PaymentSystem::where('abbr',$user->country_name)->take(1)->get();

//Mail::to('lasisisaheed5@gmail.com', 'Saheed')->send(new ManualOrderMail('Saheed','400', '200','3456-pp','IE', 'user'));

      $packages = Packages::where('p_cat_id',1)->where('p_status','active')->get();
      return view('AdminPages.manual.brintmanual')->with(['title' => $title,'packages'=>$packages,'user'=>$user,'payments'=>$payments]);

    }



    public function fetchPrice(Request $request){

      if ($request->ajax()) {
          
          $sum = Packages::where('package_id',$request->package_id)->sum('p_price');

          return response($sum);
      }
    }



public function fetchCoupon(Request $request){
  if ($request->ajax()) {
    
      $coupon = Coupon::where('code',$request->coupon_code)->where('user_id',$request->user_id)->where('usage','active')->get();

      return response($coupon);
  }
}







public function makeOrder(Request $request){
  if ($request->ajax()) {
    
      $total_count = count(Orders::all());

    if (strlen($total_count) == 1) {
    $total_count_new =  '000'.$total_count;
  }elseif (strlen($total_count) == 2) {
    $total_count_new =  '00'.$total_count;
  }elseif (strlen($total_count) == 3) {
    $total_count_new =  '0'.$total_count;
  }else{
    $total_count_new =  $total_count;
  }

   $order_id = 'SP'.$request->user_id.''.$total_count_new;
   $ref_id = 'SP_MANUAL_PAYMENT_'.auth()->guard('admin')->user()->id.'_'.$request->user_id.'_'.$total_count_new;
   $user = User::find($request->user_id);
   $package = Packages::find($request->package_id);


    /////////////////////////////////////////////////////////////////////////
          $order = new Orders;
          $order->order_user_id = $request->user_id;
          $order->order_unique_id = $order_id;
          $order->total_amount = $request->p_price;
          $order->charges = '0';
          $order->order_payment_type = 'manual';
          $order->amount_paid = $request->amount;
          $order->selected = 1;

          $payment_type = '';
           if ($request->amount + $request->coupon_bonus == $request->p_price) {
          $payment_type = 'full payment';
          $order->payment_status = 'full';
      }else{
          $payment_type = 'part payment';
          $order->payment_status = 'manual';
          }
          
          $order->order_status = 'processing';

          if ($request->coupon_code == '') {
            $order->coupon = '';
            $order->coupon_percentage = '';
            $order->coupon_amount = '0';
          }else{
            
            $order->coupon = $request->coupon_code;
            $order->coupon_percentage = $request->coupon_rate;
            $order->coupon_amount = $request->coupon_bonus;
            Coupon::where('code',$request->coupon_code)->update(['usage'=>'used', 'user_id'=>$request->user_id, 'order_id' => $order_id]);
          }
      
          $order->user_notify = 0;
          $order->admin_notify = 1;
          $save = $order->save();
          if ($save) {

          ////////////////////////////////////////////////////

            $orderDetail = new OrderDetails;
            $orderDetail->detail_order_id = $order_id;
            $orderDetail->detail_user_id = $request->user_id;
            $orderDetail->detail_p_id = $package->package_id;
            $orderDetail->detail_price = $request->p_price;
            $orderDetail->detail_cat_id = $package->p_cat_id;
            $orderDetail->save();

          ///////////////////////////////////////////////////////////  

          $trans = new Transactions;
          $trans->tran_order_id = $order_id;
          $trans->tran_user_id = $request->user_id;
          $trans->amount = $request->amount;
          $trans->ref_id = $ref_id;
          $trans->trans_payment_type = 'manual';
          $trans->save();

          if ($request->comment != '') {
            
              $comment = new PaymentComment;
              $comment->order_id = $order_id;
              $comment->payment_id = $ref_id;
              $comment->comment = $request->comment;
              $comment->save();
          }


          ///////////////////////////////////////////////////////////////  

        $new = new BrintReg;
        $new->b_p_id = $request->package_id;
        $new->b_c_id = $package->p_cat_id;
        $new->b_order_id = $order_id;
        $new->b_calender_id = $request->calender_id;
        $new->b_time_id = 9;
        $save = $new->save();


      
       Mail::to($user->email, $user->name)->send(new ManualOrderMail($user->name,$request->p_price, $request->amount,$order_id,$user->country_name, 'user'));

        Mail::to('hello@swiftprofile.com', 'Admin')->send(new ManualOrderMail($user->name,$request->p_price, $request->amount,$order_id,$user->country_name, 'admin'));


        /////////////////////////////////////////////////////////////////

      Mail::to($user->email, $user->name)->send(new BrintRegMail($user->id,$request->package_id,$package->p_cat_id,$order_id,$request->calender_id,5,'user'));

      Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new BrintRegMail($user->id,$request->package_id,$package->p_cat_id,$order_id,$request->calender_id,5,'admin'));
      
      ////////////////////////////////////////////////////////////// 


        return response()->json(1);

          }else{

            return response()->json('Error, Try Again.');

          }





  }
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
         $t = $order->total_amount - $order->coupon_amount;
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

             if ($request->comment != '') {
            
              $comment = new PaymentComment;
              $comment->order_id = $request->manual_order_id;
              $comment->payment_id = $ref_id;
              $comment->comment = $request->comment;
              $comment->save();
          }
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
