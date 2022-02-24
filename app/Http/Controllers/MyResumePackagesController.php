<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Packages;
use App\Orders;
use DB;
use App\OrderDetails;

class MyResumePackagesController extends Controller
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

	$title = "My Resume Packages";

	 $resumes = Orders::join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->where('order_user_id',auth()->user()->id)->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id','orders.created_at As order_date')->where('detail_cat_id',2)->get();

	 return view('pages.myresumepackages')->with(['resumes'=>$resumes, 'title'=>$title]);
}






}
