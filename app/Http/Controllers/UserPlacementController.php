<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\User;
use App\Placement;
use App\Mail\PlacementMail;
use File;
use Storage;

class UserPlacementController extends Controller
{
     public function __construct()
    {
        $this->middleware('auth');
    }



public function indexCreate(){

	$title = "Create";
	return view('pages.placement')->with(['title'=>$title]);
}



    public function index(){

    	$title = "View";

    	$placements = Placement::where('user_id', auth()->user()->id)->get();
    	return view('pages.viewplacementrecord')->with(['title'=>$title, 'placements'=>$placements]);
    }




public function create(Request $request){

	if ($request->ajax()) {
		
	$check = Placement::where('placement_status','pending')->where('user_id',auth()->user()->id)->count();

	   $total_count = count(Placement::all());

   if (strlen($total_count) == 1) {
    $total_count_new =  '000'.$total_count;
  }elseif (strlen($total_count) == 2) {
    $total_count_new =  '00'.$total_count;
  }elseif (strlen($total_count) == 3) {
    $total_count_new =  '0'.$total_count;
  }else{
    $total_count_new =  $total_count;
  }

    $unique_code = 'SPP'.''.auth()->user()->id.''.$total_count_new;

  // $doc = $request->file('cv');
  // $ext = $doc->getClientOriginalExtension();
  // $new_name = date('YmD').'SP_PK_CV'.date('YmD').'Doc'.rand().'.'.$ext;

    $path = Storage::disk('s3')->put('CV_PLACEMENT_BY_USER', $request->file('cv'));
    $path = Storage::disk('s3')->url($path);


	
	if ($check > 0) {
			return response('You have a pending request.');
		}else{

			$new = new Placement;
			$new->user_id = auth()->user()->id;
			$new->unique_code = $unique_code;
			$new->first_name = $request->first_name;
			$new->second_name = $request->second_name;
			$new->school_name = $request->school_name;
			$new->course = $request->course;
			$new->cv = $path;
			$new->placement_status = 'pending';
			$new->amount = '1800';
			$new->paid = '0';
			$new->payment_status = 'pending';
			
			if ($new->save()) {
				//$doc->move('assets/fileupload', $new_name);
		Mail::to(auth()->user()->email, auth()->user()->name)->send(new PlacementMail($request->first_name, 'user'));
		Mail::to('hello@swiftprofile.com','SwiftProfile')->send(new PlacementMail($request->first_name, 'admin'));
		//support@swiftprofile.com
			return response(1);	
			}else {
				return response('Error, Please Try Again.');
			}


		}	



	}
}




public function payment($id){

	$title = "Placement First Payment";

	$placements = Placement::where('unique_code',$id)->get();

	foreach ($placements as $key) {
		$placement_id = $key->placement_id;
	}

	$placement = Placement::find($placement_id);


	return view('pages.placementInc.payment')->with(['title'=>$title,'placement'=>$placement]);

}




public function payment2($id){

	$title = "Placement Second Payment";

	$placements = Placement::where('unique_code',$id)->get();

	foreach ($placements as $key) {
		$placement_id = $key->placement_id;
	}

	$placement = Placement::find($placement_id);


	return view('pages.placementInc.payment2')->with(['title'=>$title,'placement'=>$placement]);

}



public function payment3($id){

	$title = "Placement Third Payment";

	$placements = Placement::where('unique_code',$id)->get();

	foreach ($placements as $key) {
		$placement_id = $key->placement_id;
	}

	$placement = Placement::find($placement_id);


	return view('pages.placementInc.payment3')->with(['title'=>$title,'placement'=>$placement]);

}



public function payment4($id){

	$title = "Placement Fourth Payment";

	$placements = Placement::where('unique_code',$id)->get();

	foreach ($placements as $key) {
		$placement_id = $key->placement_id;
	}

	$placement = Placement::find($placement_id);


	return view('pages.placementInc.payment4')->with(['title'=>$title,'placement'=>$placement]);

}



public function payment5($id){

	$title = "Placement Fifth Payment";

	$placements = Placement::where('unique_code',$id)->get();

	foreach ($placements as $key) {
		$placement_id = $key->placement_id;
	}

	$placement = Placement::find($placement_id);


	return view('pages.placementInc.payment5')->with(['title'=>$title,'placement'=>$placement]);

}



public function details($id){

	$title = "Placement Details";

	$placements = Placement::where('unique_code',$id)->get();

	foreach ($placements as $key) {
		$placement_id = $key->placement_id;
	}

	$placement = Placement::find($placement_id);


	return view('pages.placementInc.details')->with(['title'=>$title,'placement'=>$placement]);

}










}
