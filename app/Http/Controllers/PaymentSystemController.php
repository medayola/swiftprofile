<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\PaymentSystem;

class PaymentSystemController extends Controller
{
     public function __construct()
    {
        $this->middleware('admin');
    }



public function index(){

	$title = "View";
	$payments = PaymentSystem::orderBy('payment_system_id', 'DESC')->get();
	return view('AdminPages.viewpayment')->with(['title'=>$title, 'payments'=>$payments]);
}


public function create(){

	$title = "Create";

	return view('AdminPages.createpayment')->with('title',$title);
}



public function upload(Request $request){

		if ($request->ajax()) {
		

			$check = PaymentSystem::where('country_name', $request->country_name)->count();

			if ($check > 0) {
				return response()->json('Country Name has been taken.');
			}else{

				$new = new PaymentSystem;
				$new->country_name = $request->country_name;
				$new->abbr = $request->abbr;
				$new->rate = $request->rate;
				$new->payment_code = $request->payment_code;
				$new->payment_symbol = $request->payment_symbol;
				$save = $new->save();

				if ($save) {

				return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }

			}


		}

}






public function edit($id){

	$title = 'Edit';
	$system = PaymentSystem::find($id);
	return view('AdminPages.editpaymentsystem')->with(['title'=>$title,'system'=>$system]);


}






public function update(Request $request){

		if ($request->ajax()) {
		
		$update = PaymentSystem::find($request->payment_system_id);
		$update->country_name = $request->country_name;
		$update->abbr = $request->abbr;
		$update->rate = $request->rate;
		$update->payment_code = $request->payment_code;
		$update->payment_symbol = $request->payment_symbol;
		$save = $update->save();

		if ($save) {

			return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }

			


		}

}















}
