<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\JobCategory;
use DB;
use Mail;

class AdminCareersCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }


    public function create(){

    	$title = "Create";

    	return view('AdminPages.careers.category.create')->with(['title'=>$title]);
    }


    public function index(){

    	$title = "View";
    	$category = JobCategory::orderBy('job_category_id','DESC')->get();
    	return view('AdminPages.careers.category.index')->with(['title'=>$title,'category'=>$category]);
    }




    public function upload(Request $request){
    	if ($request->ajax()) {

    		$check = JobCategory::where('category_name',$request->name)->count();

    		if ($check > 0) {
    			return response()->json('Existing...........');
    		}else{

    			$create = new JobCategory;
    			$create->category_name = $request->name;
    			$create->category_status = 'active';
    			$create->by = auth()->guard('admin')->user()->id;

    			if ($create->save()) {
    			return response()->json(1);
    			}else{
    				return response()->json('Error, Please Try Again Later !!!');
    			}
    		}
    		
    	}
    }





    public function Action(Request $request){
	    if ($request->ajax()) {
		
	    	$update = JobCategory::find($request->id);
	    	$update->category_status = $request->value;
	    	$update->by = auth()->guard('admin')->user()->id;

	    	if ($update->save()) {
    			return response()->json(1);
    			}else{
    				return response()->json('Error, Please Try Again Later !!!');
    			}

	}
}



 public function edit($id){

    	$title = "Edit";

    	$cat = JobCategory::find($id);
    	return view('AdminPages.careers.category.edit')->with(['title'=>$title,'cat'=>$cat,'id'=>$id]);
    }




    public function update(Request $request){
    	if ($request->ajax()) {
    		
    		$update = JobCategory::find($request->id);
    		$update->category_name = $request->name;
    		$update->by = auth()->guard('admin')->user()->id;

    		if ($update->save()) {
    			return response()->json(1);
    			}else{
    				return response()->json('Error, Please Try Again Later !!!');
    			}
    	}
    }









}
