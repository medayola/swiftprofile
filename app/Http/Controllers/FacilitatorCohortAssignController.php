<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use Storage;
use App\Facilitator;
use App\Packages;
use App\FCA;
use App\Calender;
use App\CohortCoordinator;

class FacilitatorCohortAssignController extends Controller
{
    

       public function __construct()
    {
        $this->middleware('admin');
    }



    public function cohortAssign(){

    	$title = "Cohort Assign";

    	$facilitators = Facilitator::all();
    	$packages = Packages::where('p_cat_id',1)->where('p_status','active')->get();
    	return view('AdminPages.facilitator.cohortAssign')->with(['title'=>$title,'facilitators'=>$facilitators,'packages'=>$packages]);

    }


    public function fetchCohorts(Request $request){

	if ($request->ajax()) {
		
		$calender = Calender::doesnthave('fca')->where('c_p_id', $request->package_id)->get();
		return response($calender);

	}
}



public function cohortAssignUpload(Request $request){
	if ($request->ajax()) {
		

		$check = FCA::where('cohort_id',$request->calender_id)->count();
		$facilitator = Facilitator::find($request->facilitator_id);
		if ($check > 1) {
			
			return response()->json('Assigned Cohort');
		}else{

			$create = new FCA;
			$create->facilitator_id = $request->facilitator_id;
			$create->cohort_id = $request->calender_id;
			$create->package_id = $request->package_id;
			$create->assigned_by = auth()->guard('admin')->user()->id;
			$create->amount = $request->amount;
			$create->paid = 0;
			$create->currency = $facilitator->currency;
			
			if ($create->save()) {

				//Mail

				//End
				return response()->json(1);
			}else{
				return response()->json('Error, Please Try Again!!!');
			}

		}



	}
}



public function assignedCohort(){

	$title = "Assigned Cohort";
	$fcas = FCA::orderBy('f_c_a_id','DESC')->with(['facilitator','cohort','reg','videos','admin'])->get();
	return view('AdminPages.facilitator.assignedCohort')->with(['fcas'=>$fcas,'title'=>$fcas]);
}







}
