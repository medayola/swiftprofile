<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use DB;
use App\Icons;
use App\Facilitator;
use App\FCP;

class FacilitatorDashboardController extends Controller
{
     public function __construct()
    {
        $this->middleware('facilitator');
    }


public function index(){

    	$title = "Dashboard";

        

    	return view('FacilitatorPages.index')->with(['title' => $title]);
    }



    public function accountsettings(){

    	$title = "Account Settings";
    	return view('FacilitatorPages.accountsettings')->with(['title' => $title]);
    }


    public function accountupdate(Request $request){
    	if ($request->ajax()) {

    		    $update = Facilitator::find(auth()->guard('facilitator')->user()->id);
                $update->name = $request->name; 
				$update->email = $request->email;
                $update->phone_no = $request->phone_no;
                $update->job_title = $request->job_title;
                $save =  $update->save();


               if ($save) {

                return response()->json('success');
                
               }else{

                return response()->json('Error, Please Try Again.');

               }
    	}
    }


    public function passwordsettings(){

    	$title = "Password Reset";
    	return view('FacilitatorPages.passwordsettings')->with(['title' => $title]);
    }


public function passwordupdate(Request $request){
	if ($request->ajax()) {

		if (auth()->guard('facilitator')->validate(['email' => auth()->guard('facilitator')->user()->email, 'password' => $request->old_password]))

{

        $update = Facilitator::find(auth()->guard('facilitator')->user()->id);
        $update->password = bcrypt($request->password);
        $save = $update->save();

        if ($save) {
         return response()->json('success');
        }else{
            return response()->json('Opps, please try again later.');

        }

     
          

                    }else{
    
    return response()->json('Incorrect Old Password');

                    }



	}
}




public function profile(){

	$title = "Profile";

     $payments = FCP::with(['cohort','assigned_cohort'])->where('facilitator_id',auth()->guard('facilitator')->user()->id)->get();
	$icons = Icons::where('icon_name','!=',auth()->guard('facilitator')->user()->avatar)->get();

return view('FacilitatorPages.profile')->with(['title' => $title,'icons'=>$icons, 'payments'=>$payments]);
}



public function changeavatar(Request $request){


        if ($request->ajax()) {


            $update = Facilitator::find(auth()->guard('facilitator')->user()->id);
            
              $update->avatar = $request->icon;
            $save = $update->save();

            if ($save) {

            return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }
        
            

        }
    }







}
