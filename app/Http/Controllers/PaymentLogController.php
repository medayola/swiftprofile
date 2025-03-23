<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Transactions;
use App\Orders;
use App\OrderDetails;

class PaymentLogController extends Controller
{
       public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(){

    	$title = "Payment Logs";

 //             $brints = Orders::join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->join('users','detail_user_id', 'users.id')->join('payment_system','payment_system.abbr', '=','users.country_name')->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id','name','id','payment_system.country_name','email','total_amount','payment_symbol')->where('detail_cat_id',1)->with(['usercohort'=> function ($query){ 

 //  $query->join('calender','calender_id', 'b_calender_id');

 // }])->get();

       $logs = Transactions::join('users','tran_user_id','users.id')->join('payment_system','payment_system.abbr', '=','users.country_name')->join('orders','orders.order_unique_id','tran_order_id')->groupBy('tran_order_id')->select(DB::raw('SUM(transactions.amount) As total_amount_paid'),DB::raw('COUNT(transactions.tran_order_id) As payment_count'),'tran_order_id','name','id','payment_status','payment_symbol','order_unique_id','order_payment_type','ref_id')->orderBy('order_id', 'DESC')->with('comment')->get();

    	 return view('AdminPages.paymentlogs')->with(['logs'=>$logs,'title'=>$title]);
    }


    public function breakdown($order_id){

    	$title = "breakdown";
		//return Orders::where('order_unique_id',$order_id)->update(['orders.payment_status'=>'second payment']);
          $order_details = OrderDetails::join('packages', 'packages.package_id','=','order_details.detail_p_id')->join('users','detail_user_id','users.id')->join('payment_system','payment_system.abbr', '=','users.country_name')->join('category','category.category_id','=', 'packages.p_cat_id')->where('detail_order_id', $order_id)->get();

    	$logs = Transactions::join('users','tran_user_id','users.id')->join('payment_system','payment_system.abbr', '=','users.country_name')->where('tran_order_id',$order_id)->with('comment')->select('*','transactions.created_at As time_created')->get();

    	return view('AdminPages.paymentlogsbreakdown')->with(['logs'=>$logs,'title'=>$title,'order_details'=>$order_details]);

    }



}
