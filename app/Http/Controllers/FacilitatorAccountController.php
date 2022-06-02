<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use Storage;
use App\Facilitator;
use App\Mail\FacilitatorAccountMail;



class FacilitatorAccountController extends Controller
{
       public function __construct()
    {
        $this->middleware('admin');
    }


    public function index(){

	$title = "Accounts";

	$facilitators = Facilitator::orderBy('id','DESC')->get();
	return view('AdminPages.facilitator.index')->with(['title'=>$title,'facilitators'=>$facilitators]);

}



public function create(){

	$title = "Create Account";

	return view('AdminPages.facilitator.create')->with(['title'=>$title]);

}



public function upload(Request $request){
	if ($request->ajax()) {

			$check_email = Facilitator::where('email',$request->email)->count();
		$check_phone = Facilitator::where('phone_no',$request->phone_no)->count();

		if ($check_email > 0) {
			return response()->json('Email Address has been taken.');
		}else if ($check_phone > 0) {
			return response()->json('phone Number has been taken.');
		}else{

			$new = new Facilitator;
			$new->name = $request->name;
			$new->email = $request->email;
			$new->phone_no = $request->phone_no;
			$new->avatar = 'noimage.jpg';
			$new->job_title = $request->job_title;
			if ($request->file('contract') != '') {
			$path = Storage::disk('s3')->put('FACILITATORS_CONTRACT', $request->file('contract'));	
			$path = Storage::disk('s3')->url($path);
			$new->contract = $path;	
			}else{
				$new->contract = '';
			}
			
			$new->currency = $request->currency;
			$new->created_by = auth()->guard('admin')->user()->id;
			$new->password = bcrypt($request->password);

			if ($new->save()) {

	Mail::to($request->email, $request->name)->send(new FacilitatorAccountMail($request->name,$request->email,$request->password,'user'));

	Mail::to('hello@swiftprofile.com', 'Management')->send(new FacilitatorAccountMail($request->name,$request->email,$request->password,'admin'));
				return response()->json(1);
			}else{

				return response()->json('Error, Try Again Later!!!');
			}


}
		
	}
}





    public function edit($id){

	$title = "Edit";

	$fac = Facilitator::find($id);
	return view('AdminPages.facilitator.edit')->with(['title'=>$title,'fac'=>$fac]);

}





public function update(Request $request){
	if ($request->ajax()) {
		
		$update = Facilitator::find($request->id);
			$update->name = $request->name;
			$update->email = $request->email;
			$update->phone_no = $request->phone_no;
			$update->job_title = $request->job_title;
			if ($request->file('contract') != '') {
			$path = Storage::disk('s3')->put('FACILITATORS_CONTRACT', $request->file('contract'));	
			$path = Storage::disk('s3')->url($path);
			$update->contract = $path;	
			}

			$update->currency = $request->currency;

			if ($request->password != '') {

				$update->password = bcrypt($request->password);
			}
			

			if ($update->save()) {
				return response()->json(1);
			}else{

				return response()->json('Error, Try Again Later!!!');
			}

	}
}


















}
