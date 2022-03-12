<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\User;
use App\Placement;
use App\Mail\PlacementApprovalMail;

class AdminPlacementController extends Controller
{
   
   public function index(){

   	$title = "Placement Record";

   	//$placements = Placement::join('users','users.id','user_id')->orderBy('placement_id','DESC')->get();
   
   	return view('AdminPages.placement.index')->with(['title'=>$title]);

   }



   public function list(Request $request){

   	if ($request->ajax()) {
   			
   	$placements = Placement::join('users','users.id','user_id')->orderBy('placement_id','DESC')->get();
   	return response($placements);
   	}

   }


   public function approval(Request $request){
   	if ($request->ajax()) {
   		
   		$user = User::find($request->user);
   		$update = Placement::find($request->id);
   		$update->placement_status = 'approved';

   		if ($update->save()) {
   	  Mail::to($user->email, $user->name)->send(new PlacementApprovalMail($user->name,$update->unique_code));		
   			return response(1);
   		}else{
   			return response('Error, Try Again Later.');
   		}
   	}
   }







}
