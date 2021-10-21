<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use DB;
use App\Mail\ContactUsMail;

class MainController extends Controller
{
   public function index(){

   	$title = "Ultimate platform to build strong profile for #Tech jobs in the UK, Ireland and Germany.";

   	return view('MainPages.index')->with('title');

   }




   public function under(){

   	$title = "Coming Soon ...";

   	return view('Mainpages.under');

   }


   public function contactuspost(Request $request){

	if ($request->ajax()) {
		
 Mail::to($request->email, $request->name)->send(new ContactUsMail($request->email, $request->name,$request->phone_no, $request->msg, 'user'));

         Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new ContactUsMail($request->email, $request->name,$request->phone_no, $request->msg, 'admin'));

         return response('success');

	}

}










}
