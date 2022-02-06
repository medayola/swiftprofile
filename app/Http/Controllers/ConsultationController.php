<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\User;
use App\Consultation;

class ConsultationController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }



public function index(){

	$title = "View";

	 $users = User::doesnthave('consult')->with('consulted')->get();

	 return view('AdminPages.viewconsultation')->with(['title'=>$title,'users'=>$users]);
}



    public function consult(Request $request){

    	if ($request->ajax()) {
    		

    		if ($request->type == 'consult') {
    				
    			$new = new Consultation;
    			$new->user_id = $request->id;
    			$new->by = auth()->guard('admin')->user()->id;
    			if ($new->save()) {
    				
    				return response(1);

    			}else{

    				return response('Error, Try Again');
    			}

    		}else{

    			$delete = Consultation::where('user_id',$request->id)->delete();
    			if ($delete) {
    				
    				return response(1);

    			}else{

    				return response('Error, Try Again');
    			}

    		}

    	}

    }





}
