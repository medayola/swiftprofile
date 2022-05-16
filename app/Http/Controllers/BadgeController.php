<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\User;
use App\Packages;
use App\BrintReg;
use Storage;
use App\Badge;
use App\Mail\BadgeMail;
use App\Calender;

class BadgeController extends Controller
{
      public function __construct()
    {
        $this->middleware('admin');
    }




public function index(){

	$title = "Record";

	 $packages = Packages::where('p_cat_id',1)->where('p_status','active')->with(['badges'])->get();
	return view('AdminPages.badge.index')->with(['title'=>$title,'packages'=>$packages]);

}



public function cohorts($id){

	$package = Packages::find($id);
	$title = $package->p_name;

	 $calenders = Calender::where('c_p_id',$id)->with(['badges'])->get();
	return view('AdminPages.badge.cohort')->with(['title'=>$title,'calenders'=>$calenders,'package'=>$package]);

}


public function certificates($id){

	$calender = Calender::find($id);
	$title = $calender->batch_name;

	  $badges = Badge::join('admins','id','by')->where('badge_cohort_id',$id)->with(['user'])->get();
	return view('AdminPages.badge.certificates')->with(['title'=>$title,'badges'=>$badges,'calender'=>$calender]);

}





public function create(){

	$title = "Create Badge";

	$packages = Packages::where('p_cat_id',1)->where('p_status','active')->get();
	return view('AdminPages.badge.create')->with(['title'=>$title,'packages'=>$packages]);

}






public function fetchUsers(Request $request){
	if ($request->ajax()) {

		$reg = BrintReg::join('orders','order_unique_id','b_order_id')->join('users','id','order_user_id')->where('b_calender_id',$request->cohort_id)->get();

		return response($reg);
		
	}
}






public function upload(Request $request){
	if ($request->ajax()) {

		$check = Badge::where('badge_user_id',$request->user_id)->where('badge_p_id',$request->package_id)->where('badge_cohort_id',$request->calender_id)->count();

		if ($check > 0) {
			return response()->json('Badge has been created for this cohort user');
		}else{


		 $path = Storage::disk('s3')->put('BADGES_COVER_PICTURE', $request->file('cover_image'));
        $path = Storage::disk('s3')->url($path);
        $v_path = Storage::disk('s3')->put('BADGES_CERTIFICATES', $request->file('cert'));
        $v_path = Storage::disk('s3')->url($v_path);


        $create = new Badge;
        $create->badge_user_id = $request->user_id;
        $create->badge_p_id = $request->package_id;
        $create->badge_cohort_id = $request->calender_id;
        $create->cover_image = $path;
        $create->cert = $v_path;
        $create->by = auth()->guard('admin')->user()->id;
        $create->badge_status = 1;
        
        if ($create->save()) {

        	$user = User::find($request->user_id);
        	$package = Packages::find($request->package_id);
        	$calender = Calender::find($request->calender_id);

     Mail::to($user->email, $user->name)->send(new BadgeMail($user->name,$package->p_name,$calender->batch_name,'user'));

	Mail::to('hello@swiftprofile.com', 'Admin')->send(new BadgeMail($user->name,$package->p_name,$calender->batch_name,'admin'));


        	return response()->json(1);
        }else{
        	return response()->json('Opp, Error Try Again Later.');
        }



		}




		
	}
}





public function action(Request $request){

	if ($request->ajax()) {
		
	
		if ($request->type == 'inactive') {
				$update = Badge::find($request->id);
			$update->badge_status = 0;
			if ($update->save()) {
			return response(1);
		}else{
			return response('Error, Try Again Later.');
		}



		}elseif ($request->type == 'active') {

			$update = Badge::find($request->id);
			$update->badge_status = 1;
			if ($update->save()) {
			return response(1);
		}else{
			return response('Error, Try Again Later.');
		}



		}else{

$update = Badge::find($request->id);
		
			if ($update->delete()) {
			return response(1);
		}else{
			return response('Error, Try Again Later.');
		}
		}










	}
}



















}
