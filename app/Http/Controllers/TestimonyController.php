<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Testimony;

class TestimonyController extends Controller
{


     public function __construct()
    {
        $this->middleware('admin');
    }




    public function index(){

    	$title = "View";

    	$testimony = Testimony::orderBy('testimony_id', 'Desc')->get();

    	return view('AdminPages.viewtestimony')->with('title', $title)->with('testimony', $testimony);


    }





    public function create(){

    	$title = "Create";

    	return view('AdminPages.createtestimony')->with('title', $title);

    }




    public function upload(Request $request){


    	if ($request->ajax()) {


    		$new = new Testimony;
    		$new->name = $request->name;
    		$new->role = $request->role;
    		$new->country = $request->country;
    		$new->comment = $request->comment;
    		$save = $new->save();

    		if ($save) {

    		return response()->json('success');

    		}else{

    			return response()->json('Error, Try Later');

    		}
    	
    		

    	}
    }







public function delete(Request $request){
	if ($request->ajax()) {

$testimony = Testimony::find($request->testimony_id);

$delete = $testimony->delete();

if ($delete) {
	return response('success');
}else{
		return response('Error, Please Try Again.');
}



	}
}






public function edit($id){


	$testimony = Testimony::find($id);

	$title = "Edit";

	return view('AdminPages.edittestimony')->with('title', $title)->with('testimony', $testimony)->with('id', $id);

}




    public function update(Request $request){


    	if ($request->ajax()) {


    		$new = Testimony::find($request->id);
    		$new->name = $request->name;
    		$new->role = $request->role;
    		$new->country = $request->country;
    		$new->comment = $request->comment;
    		$save = $new->save();

    		if ($save) {

    		return response()->json('success');

    		}else{

    			return response()->json('Error, Try Later');

    		}
    	
    		

    	}
    }









}
