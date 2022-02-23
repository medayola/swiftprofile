<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use File;
use App\Ads;
use Storage;

class AdsController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }


		public function index(){

			$title = "View";
			$ads = Ads::all();
			return view('AdminPages.viewads')->with(['title'=>$title,'ads'=>$ads]);
		}


    public function create(){

    	$title = "Create Ads";

    	return view('AdminPages.createads')->with(['title'=>$title]);
    }



    public function upload(Request $request){

    	if ($request->ajax()) {

  //   	$image = $request->file('image');
		// $ext = $image->getClientOriginalExtension();

		// $new_name = date('YmD').'Ads'.date('YmD').'Image'.rand().'.'.$ext;
		// $image->move('images\preview', $new_name);

        $path = Storage::disk('s3')->put('AdsImages', $request->file('image'));
        $path = Storage::disk('s3')->url($path);
		$new = new Ads;
		$new->link = $request->link;
		$new->image = $path;
		$new->desc = $request->desc;

		if ($new->save()) {
		return response()->json('success');
		}else{
		return response()->json('Error, Please Try Again');

		}
    		

    	}

    }




    public function edit($id){

    	$title = "Edit";
        $ad = Ads::find($id);
    	return view('AdminPages.editads')->with(['title'=>$title,'ad'=>$ad]);
    }


    public function update(Request $request){

    	if ($request->ajax()) {
    		
    		$update = Ads::find($request->id);
    		$update->link = $request->link;

    		if ($request->image == '') {
    			//
    		}else{

  //   	\File::delete('images/preview/'.$update->image);
  //   	$image = $request->file('image');
		// $ext = $image->getClientOriginalExtension();
		// $new_name = date('YmD').'Ads'.date('YmD').'Image'.rand().'.'.$ext;
        $path = Storage::disk('s3')->put('AdsImages', $request->file('image'));
        $path = Storage::disk('s3')->url($path);
		$update->image = $path;	
		//$image->move('images\preview', $new_name);
    		}
    		

    		$update->desc = $request->desc;
    		if ($update->save()) {
		return response()->json('success');
		}else{
		return response()->json('Error, Please Try Again');

		}

    	}
    }


    public function delete(Request $request){
	if ($request->ajax()) {

$update = Ads::find($request->id);
	\File::delete('images/preview/'.$update->image);
$delete = $update->delete();

if ($delete) {
	return response('success');
}else{
		return response('Error, Please Try Again.');
}



	}
}






}
