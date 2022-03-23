<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Company;
use App\CompanyAssign;

class CompanyController extends Controller
{
       public function __construct()
    {
        $this->middleware('admin');
    }



    public function index(){

    	$title = "Company Record";

    	$companys = Company::with('assigned')->get();
    	return view('AdminPages.company.index')->with(['title'=>$title,'companys'=>$companys]);

    }



    public function create(){

    	$title = "Create a Company";

    	return view('AdminPages.company.create')->with(['title'=>$title]);

    }



    public function upload(Request $request){

    	if ($request->ajax()) {
    		
    		$check = Company::where('company_name',$request->company_name)->count();


    		if ($check > 0) {
    			return response()->json('Existing......................................');
    		}else{

    			$create = new Company;
    			$create->company_name = $request->company_name;
    			$create->company_phone_no = $request->company_phone_no;
    			$create->company_email = $request->company_email;
    			$create->company_url = $request->company_url;
    			$create->company_gov_uk = $request->company_gov_uk;
    			$create->company_status = 1;
    			
    			if ($create->save()) {
    				return response()->json(1);
    			}else{
    				return response()->json('Error, Try Again Later');
    			}
    		}

    	}

    }






    public function action(Request $request){

    	if ($request->ajax()) {
    		
    		$update = Company::find($request->id);
    		if ($request->type == 'activate') {
    			$update->company_status = 1;
    		}else{
    			$update->company_status = 0;
    		}

    		if ($update->save()) {
    				return response()->json(1);
    			}else{
    				return response()->json('Error, Try Again Later');
    			}

    	}
    }






    public function edit($id){

    	$title = "Edit";

    	$com = Company::find($id);
    	return view('AdminPages.company.edit')->with(['title'=>$title,'com'=>$com]);

    }




    public function update(Request $request){

    	if ($request->ajax()) {
    		
    			$update = Company::find($request->id);
    			$update->company_name = $request->company_name;
    			$update->company_phone_no = $request->company_phone_no;
    			$update->company_email = $request->company_email;
    			$update->company_url = $request->company_url;
    			$update->company_gov_uk = $request->company_gov_uk;
    		
    			
    			if ($update->save()) {
    				
    				return response()->json(1);
    			}else{
    				return response()->json('Error, Try Again Later');
    			}
    	

    	}

    }


       public function assign($id){

        $title = "Assign";
        $com = Company::find($id);
         $assigns = CompanyAssign::join('users','user_id','id')->join('company','company_id','assigned_company_id')->join('placement','placement.placement_id','company_assign.placement_id')->where('assigned_company_id',$id)->get();
        return view('AdminPages.company.assign')->with(['title'=>$title,'assigns'=>$assigns,'com'=>$com]);

    }








}
