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
use App\Mail\AdminUploadFileMail;
use App\VideoView;
use Storage;

class AdminUserResumeController extends Controller
{
     public function __construct()
    {
        $this->middleware('admin');
    }


    public function index(){

    	$title = "Resume Packages";

    $packages = Packages::where('p_cat_id',2)->select('package_id','p_name')->with(['orderedby'])->get();

    return view('AdminPages.resumecontrollerindex')->with(['packages'=>$packages,'title'=>$title]);

    }



    public function breakdown($id){

    	$package = Packages::find($id);
		$title = $package->p_name." Breakdown";
		$payments = PaymentSystem::orderBy('country_name','ASC')->get();

		return view('AdminPages.resumepackagebreakdown')->with(['title'=>$title,'package'=>$package,'payments'=>$payments]); 


    }




public function list(Request $request){

	if ($request->ajax()) {
		
		$package_id = $request->package_id;

		if ($request->payment == '' AND $request->country != '') {
$brints = Orders::join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->where('package_id',$package_id)->join('users','detail_user_id', 'users.id')->join('payment_system','payment_system.abbr', '=','users.country_name')->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id','name','id','payment_system.country_name','email','total_amount','payment_symbol','amount_paid','coupon_amount')->where('detail_cat_id',2)->where('users.country_name',$request->country)->get();	

	}else if ($request->payment != '' AND $request->country == '') {
		$brints = Orders::join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->where('package_id',$package_id)->join('users','detail_user_id', 'users.id')->join('payment_system','payment_system.abbr', '=','users.country_name')->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id','name','id','payment_system.country_name','email','total_amount','payment_symbol','amount_paid','coupon_amount')->where('detail_cat_id',2)->where('payment_status',$request->payment)->get();

	}else if ($request->payment != '' AND $request->country != '') {
		$brints = Orders::join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->where('package_id',$package_id)->join('users','detail_user_id', 'users.id')->join('payment_system','payment_system.abbr', '=','users.country_name')->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id','name','id','payment_system.country_name','email','total_amount','payment_symbol','amount_paid','coupon_amount')->where('detail_cat_id',2)->where('payment_status',$request->payment)->where('users.country_name',$request->country)->get();

	}else{

		$brints = Orders::join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->where('package_id',$package_id)->join('users','detail_user_id', 'users.id')->join('payment_system','payment_system.abbr', '=','users.country_name')->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id','name','id','payment_system.country_name','email','total_amount','payment_symbol','amount_paid','coupon_amount')->where('detail_cat_id',2)->get();

		}

		return response($brints);


	}
}








}
