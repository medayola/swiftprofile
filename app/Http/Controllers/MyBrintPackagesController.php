<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Packages;
use App\Orders;
use DB;
use App\OrderDetails;

class MyBrintPackagesController extends Controller
{
          /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */



    public function index(){

    	$title = "My Brint Packages";

 //      return $brints = Orders::join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->where('order_user_id',auth()->user()->id)->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id')->where('detail_cat_id',1)->with(['reg'=> function ($query){ 

 //  $query->join('calender','calender_id', 'b_calender_id')->join('order_details','detail_p_id','c_p_id')->where('detail_user_id',auth()->user()->id);

 // }])->get();



     return view('pages.mybrintpackages')->with(['title'=>$title]);
    }



public function list(Request $request){

	if ($request->ajax()) {
	
  $brints = Orders::orderBy('order_id','DESC')->join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->where('order_user_id',auth()->user()->id)->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id')->where('detail_cat_id',1)->with(['reg'=> function ($query){ 

  $query->join('calender','calender_id', 'b_calender_id')->join('order_details','detail_p_id','b_p_id')->where('detail_user_id',auth()->user()->id);

 }])->get();

	return response($brints);

	}
}










}
