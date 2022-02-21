<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Transactions;
use App\Orders;

class PaymentLogController extends Controller
{
       public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(){

    	$title = "Payment Logs";



    	 $logs = Transactions::groupBy('tran_order_id')->select(DB::raw('SUM(transactions.amount) As total_amount_paid'),DB::raw('COUNT(transactions.tran_order_id) As payment_count'),'tran_order_id')->get();

    	 return view('AdminPages.paymentlogs')->with(['logs'=>$logs,'title'=>$title]);
    }


    public function breakdown($order_id){

    	$title = "breakdown";
		//return Orders::where('order_unique_id',$order_id)->update(['orders.payment_status'=>'second payment']);
    	$logs = Transactions::where('tran_order_id',$order_id)->get();

    	return view('AdminPages.paymentlogsbreakdown')->with(['logs'=>$logs,'title'=>$title]);

    }



}
