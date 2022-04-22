<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Coupon;
use Mail;
use DB;
use App\User;
use App\Mail\CouponAssignMail;
use App\PlacementCoupon;
use App\Mail\PlacementCouponMail;

class CouponController extends Controller
{
     public function __construct()
    {
        $this->middleware('admin');
    }



public function index(){

	$title = 'view';
 $coupon = Coupon::with('coupon_user')->orderBy('coupon_id', 'DESC')->with('coupon_order')->get();
	return view('AdminPages.viewcoupon')->with('title', $title)->with('coupon',$coupon);
}



public function create(){

	$title = "Create";

	// $per = 70;
	// $total = 9;

	// for ($i = 0; $i < $total; $i++) { 

	// $text = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.strtoupper('ABCDEFGHIJKLMNOPQRSTUVWXYZ').rand();
 //    $text_shuff = str_shuffle($text);
	// $half = substr($text_shuff, 7, 4);

	// 	echo $code = 'SP_CUP_'.date('hs').''.date('Y').''.rand(1011,5).'_'.$half.'<br/>';

	// }

	return view('AdminPages.createcoupon')->with('title', $title);

}




public function upload(Request $request){
	if ($request->ajax()) {


	$per = $request->percentage;
	$total = $request->count;

	if ($total > 50) {
		

	return response()->json('Only Maximum of 50 count allowed');

	}else{

		for ($i = 0; $i < $total; $i++) { 

	$text = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.strtoupper('ABCDEFGHIJKLMNOPQRSTUVWXYZ').rand();
    $text_shuff = str_shuffle($text);
	$half = substr($text_shuff, 7, 4);

	 $code = 'SP_CUP_'.date('hs').''.date('Y').''.rand(1011,5).'_'.$half;

	 $new = new Coupon;
	 $new->code = $code;
	 $new->percentage = $per;
	 $new->usage = 'active';
	 $new->user_id = '';
	 $new->order_id = '';
	 $new->save();
	 

	}


	return response()->json('success');


	}

	
		
	}
}







public function assign(Request $request){

	if ($request->ajax()) {
		
		$users = User::where('email',$request->email)->get();

		if (count($users) > 0) {

			foreach ($users as $user) {
				$email = $user->email;
				$user_id = $user->id;
				$user_name = $user->name;
			}

		$update = Coupon::find($request->coup_id);
		$update->user_id = $user_id;

		if ($update->save()) {

Mail::to($email, $user_name)->send(new CouponAssignMail($user_name, $request->coup_code, $update->percentage,'user'));

Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new CouponAssignMail($user_name, $request->coup_code, $update->percentage,'admin'));

				return response('success');
			}else{

				return response('Error, please Try Again.');
			}	
			
		}else{
			return response('User Not Found!!!');
		}

	}
}







//------------------------Placement Coupon---------------------------------------//


public function createPlacementCoupon(){

	$title = "Create Placement Coupon";

	return view('AdminPages.placement.createcoupon')->with(['title'=> $title]);

}



public function uploadPlacementCoupon(Request $request){
	if ($request->ajax()) {


	$per = $request->percentage;
	$total = $request->count;

	if ($total > 50) {
		

	return response()->json('Only Maximum of 50 count allowed');

	}else{

		for ($i = 0; $i < $total; $i++) { 

	$text = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.strtoupper('ABCDEFGHIJKLMNOPQRSTUVWXYZ').rand();
    $text_shuff = str_shuffle($text);
	$half = substr($text_shuff, 7, 4);

	 $code = 'SP_P_CUP_'.date('hs').''.date('Y').''.rand(1011,5).'_'.$half;

	 $new = new PlacementCoupon;
	 $new->code = $code;
	 $new->percentage = $per;
	 $new->usage = 'active';
	 $new->user_id = '';
	 $new->placement_id = '';
	 $new->save();
	 

	}


	return response()->json('success');


	}

	
		
	}
}








public function viewPlacementCoupon(){

	$title = 'view Placement Coupon';
  $coupon = PlacementCoupon::with('coupon_user')->orderBy('placement_coupon_id', 'DESC')->with('coupon_order')->get();
	return view('AdminPages.placement.viewcoupon')->with('title', $title)->with('coupon',$coupon);
}





public function assignPlacementCoupon(Request $request){

	if ($request->ajax()) {
		
		$users = User::where('email',$request->email)->get();

		if (count($users) > 0) {

			foreach ($users as $user) {
				$email = $user->email;
				$user_id = $user->id;
				$user_name = $user->name;
			}

		$update = PlacementCoupon::find($request->coup_id);
		$update->user_id = $user_id;

		if ($update->save()) {

Mail::to($email, $user_name)->send(new PlacementCouponMail($user_name, $request->coup_code, $update->percentage,'user'));

Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new PlacementCouponMail($user_name, $request->coup_code, $update->percentage,'admin'));

				return response('success');
			}else{

				return response('Error, please Try Again.');
			}	
			
		}else{
			return response('User Not Found!!!');
		}

	}
}









}
