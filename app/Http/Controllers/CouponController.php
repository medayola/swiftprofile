<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Coupon;

class CouponController extends Controller
{
     public function __construct()
    {
        $this->middleware('admin');
    }



public function index(){

	$title = 'view';
 $coupon = Coupon::with('coupon_user')->with('coupon_order')->get();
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

























}
