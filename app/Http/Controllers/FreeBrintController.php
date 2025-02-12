<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use DB;
use App\FreeBrint;
use App\Packages;
use App\Calender;
use App\Coupon;
use App\User;
use App\Orders;
use App\OrderDetails;
use App\BrintReg;
use App\Transactions;
use App\Mail\FreeBrintApprovalMail;

class FreeBrintController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }





public function index(){

    $title = "Free Registrations";

    $packages = Packages::has('freeRegs')->orderBy('p_name', 'ASC')->where('p_status', 'active')->where('p_cat_id',1)->get();

    return view('AdminPages.freebrints.index')->with(['title'=>$title,'packages'=>$packages]);
}





public function packageBreakdown($id){

    $title = "FreeBrints | Package | Breakdown";

    $id = base64_decode($id);

    $calenders = Calender::has('freeRegs')->where('status', 'active')->where('c_p_id',$id)->get();
    $package = Packages::find($id);

    return view('AdminPages.freebrints.packageBreakdown')->with(['title'=>$title,'calenders'=>$calenders,'package'=>$package]);

}




public function cohortBreakdown($id){

    $title = "FreeBrints | Cohort | Breakdown";

    $id = base64_decode($id);

    $calender = Calender::find($id);
    $regs = FreeBrint::where('calender_id',$id)->get();

    return view('AdminPages.freebrints.cohortBreakdown')->with(['title'=>$title,'calender'=>$calender,'regs'=>$regs]);

}




public function list(Request $request){

    
    $regs = FreeBrint::where('calender_id',$request->calender_id)->with(['user'])->get();

    return response($regs);

}



public function action(Request $request){
    if($request->ajax()){

        $update = FreeBrint::find($request->id);
        if($request->type == 'Declined'){

            $update->status = 'DECLINED';
            $update->admin_id = auth()->guard('admin')->user()->id;

            if ($update->save()) {
                    return response()->json(1);
                } else {
                    return response()->json('Error, Please Try Again Later !!!');
                }

        }else{

            // Create Coupon



        $coup_text = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.strtoupper('ABCDEFGHIJKLMNOPQRSTUVWXYZ').rand();
        $coup_text_shuff = str_shuffle($coup_text);
        $coup_half = substr($coup_text_shuff, 7, 4);

        $coup_code = 'SP_CUP_'.date('hs').''.date('Y').''.rand(1011,5).'_'.$coup_half;

         $create_coup = new Coupon;
         $create_coup->code = $coup_code;
         $create_coup->percentage = 100;
         $create_coup->usage = 'active';
         $create_coup->user_id = $update->user_id;
         $create_coup->order_id = '';
         $create_coup->save();


        //Create order

         $total_count = count(Orders::all());

      if (strlen($total_count) == 1) {
        $total_count_new =  '000' . $total_count;
      } elseif (strlen($total_count) == 2) {
        $total_count_new =  '00' . $total_count;
      } elseif (strlen($total_count) == 3) {
        $total_count_new =  '0' . $total_count;
      } else {
        $total_count_new =  $total_count;
      }


      $order_id = 'SP' . $update->user_id . '' . $total_count_new;
      $ref_id = 'SP_MANUAL_PAYMENT_' . auth()->guard('admin')->user()->id . '_' . $update->user_id . '_' . $total_count_new;
      $user = User::find($update->user_id);
      $package = Packages::find($update->package_id);

      /////////////////////////////////////////////////////////////////////////
      $order = new Orders;
      $order->order_user_id = $update->user_id;
      $order->order_unique_id = $order_id;
      $order->total_amount = 0;
      $order->charges = '0';
      $order->order_payment_type = 'manual';
      $order->amount_paid = 0;
      $order->selected = 1;
      $order->payment_status = 'full';
      $order->order_status = 'processing';

      $order->coupon = $coup_code;
        $order->coupon_percentage = 100;
        $order->coupon_amount = $package->p_old_price;
        Coupon::where('code', $coup_code)->update(['usage' => 'used', 'user_id' => $update->user_id, 'order_id' => $order_id]);

         $order->user_notify = 0;
          $order->admin_notify = 1;
          $order->save();

          ////////////////////////////////////////////////////

        $orderDetail = new OrderDetails;
        $orderDetail->detail_order_id = $order_id;
        $orderDetail->detail_user_id = $update->user_id;
        $orderDetail->detail_p_id = $package->package_id;
        $orderDetail->detail_price = 0;
        $orderDetail->detail_cat_id = $package->p_cat_id;
        $orderDetail->save();


         ///////////////////////////////////////////////////////////  

        $trans = new Transactions;
        $trans->tran_order_id = $order_id;
        $trans->tran_user_id = $update->user_id;
        $trans->amount = 0;
        $trans->ref_id = $ref_id;
        $trans->trans_payment_type = 'manual';
        $trans->save();


        ///////////////////////////////////////////////////////////////  

        $new = new BrintReg;
        $new->b_p_id = $package->package_id;
        $new->b_c_id = $package->p_cat_id;
        $new->b_order_id = $order_id;
        $new->b_calender_id = $update->calender_id;
        $new->b_time_id = 9;
        $save = $new->save();



         $update->status = 'APPROVED';
            $update->admin_id = auth()->guard('admin')->user()->id;

            if ($update->save()) {

                //Mail

                Mail::to($update->user->email, $update->user->name)->send(new FreeBrintApprovalMail($update->user->name, $update->package_id, $update->calender_id));


                    return response()->json(1);
                } else {
                    return response()->json('Error, Please Try Again Later !!!');
                }





      ///////



        }
    }
}








    //
}
