<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\Admin;
use App\Mail\BackendUserAccountmail;

class BackendUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }


public function index(){

	$title = "Backend Users";


		// Mail::to('lasisisaheed5@gmail.com', 'Saheed')->send(new BackendUserAccountmail('Saheed','email','Admin','password','user'));
		// Mail::to('lasisisaheed5@gmail.com', 'Saheed')->send(new BackendUserAccountmail('Saheed','email','Admin','password','admin'));


	$admins = Admin::where('id','!=',auth()->guard('admin')->user()->id)->get();

	return view('AdminPages.backend.index')->with(['title'=>$title,'admins'=>$admins]);

}


public function create(){

	$title = "Create Backend User";



	return view('AdminPages.backend.create')->with(['title'=>$title]);

}


public function upload(Request $request){
	if ($request->ajax()) {
		
		$admin = Admin::find(1);

		$check_email = Admin::where('email',$request->email)->count();
		$check_phone = Admin::where('phone_no',$request->phone_no)->count();

		if ($check_email > 0) {
			return response()->json('Email Address has been taken.');
		}else if ($check_phone > 0) {
			return response()->json('phone Number has been taken.');
		}else{

			$create = new Admin;
			$create->name = $request->name;
			$create->email = $request->email;
			$create->phone_no = $request->phone_no;
			$create->type = $request->user_type;
			$create->percentage = $admin->percentage;
			$create->password = bcrypt($request->password);
			if ($create->save()) {

	Mail::to($request->email, $request->name)->send(new BackendUserAccountmail($request->name,$request->email,$request->user_type,$request->password,'user'));

	Mail::to('hello@swiftprofile.com', 'CEO')->send(new BackendUserAccountmail($request->name,$request->email,$request->user_type,$request->password,'admin'));
				return response()->json(1);
			}else{
				return response()->json('Error, Try Again Later.');
			}


		}

	}
}




public function edit($id){

	$title = "Edit Backend User";


	$admin = Admin::find($id);

	return view('AdminPages.backend.edit')->with(['title'=>$title,'admin'=>$admin]);

}









public function update(Request $request){
	if ($request->ajax()) {
		
	
			$update = Admin::find($request->id);
			$update->name = $request->name;
			$update->email = $request->email;
			$update->phone_no = $request->phone_no;
			$update->type = $request->user_type;
			if ($request->password != '') {
				$update->password = bcrypt($request->password);
			}
			
			if ($update->save()) {

				return response()->json(1);
			}else{
				return response()->json('Error, Try Again Later.');
			}


	

	}
}




















}
