<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Packages;
use DB;
use App\Calender;
use App\CalenderTime;

class CalenderController extends Controller
{
       public function __construct()
    {
        $this->middleware('admin');
    }



public function index(){

	$title = "View";

	$calenders = Calender::join('packages', 'package_id','=','c_p_id')->orderBy('calender_id','DESC')->get();

	return view('AdminPages.viewcalender')->with(['title'=>$title,'calenders'=>$calenders]);

}

public function create(){

	$title = "Create";
	$packages = Packages::where('p_cat_id', 1)->get();
	return view('AdminPages.createcalender')->with(['title'=>$title, 'packages'=>$packages]);
}



public function upload(Request $request){

	if ($request->ajax()) {
		

		$check = Calender::where('c_p_id', $request->package_id)->where('starting_date', $request->starting_date)->where('ending_date', $request->ending_date)->count();

		

		if ($check > 0) {
			return response()->json('Start And End Date......Existing');
		}else{

			$new = new Calender;
			$new->c_p_id = $request->package_id;
			$new->starting_date = $request->starting_date;
			$new->ending_date = $request->ending_date;
			$new->status = $request->status;
			$save = $new->save();

			if ($save) {
				return response()->json('success');
			}else{
				return response()->json('Error, Try Again Later.');
			}

		}



	}
}




public function edit($id){

	$title = "Edit";

	$calender = Calender::find($id);
$packages = Packages::where('p_cat_id', 1)->get();
	return view('AdminPages.editcalender')->with(['title'=>$title, 'packages'=>$packages,'calender'=>$calender]);
}




public function update(Request $request){

	if ($request->ajax()) {
		

		

			$new = Calender::find($request->id);
			$new->c_p_id = $request->package_id;
			if ($request->starting_date != '') {
			$new->starting_date = $request->starting_date;
			}

			if ($request->ending_date != '') {
				$new->ending_date = $request->ending_date;
			}
			
			
			$new->status = $request->status;
			$save = $new->save();

			if ($save) {
				return response()->json('success');
			}else{
				return response()->json('Error, Try Again Later.');
			}

		



	}
}




public function addtime(Request $request){

	if ($request->ajax()) {
		
	$check = CalenderTime::where('time_c_id', $request->time_c_id)->where('starting_time', $request->starting_time)->where('ending_time', $request->ending_time)->where('day_abbr_name',$request->day_abbr_name)->count();

		if ($request->day_abbr_name == 'Sun') {
				$day_name = 'Sunday';
			}else if ($request->day_abbr_name == 'Mon') {
				$day_name = 'Monday';
			}else if ($request->day_abbr_name == 'Tue') {
				$day_name = 'Tuesday';
			}else if ($request->day_abbr_name == 'Wed') {
				$day_name = 'Wednesday';
			}else if ($request->day_abbr_name == 'Thurs') {
				$day_name = 'Thursday';
			}else if ($request->day_abbr_name == 'Fri') {
				$day_name = 'Friday';
			}else if ($request->day_abbr_name == 'Sat') {
				$day_name = 'Saturday';
			}else{

				$day_name = 'Error';
			}

		if ($check > 0) {
			return response()->json('Start And End Date......Existing');
		}else{

			$new = new CalenderTime;
			$new->time_c_id = $request->time_c_id;
			$new->starting_time = $request->starting_time;
			$new->ending_time = $request->ending_time;
			$new->day_name = $day_name;
			$new->day_abbr_name = $request->day_abbr_name;
			$new->time_status = 'active';
			$save = $new->save();

			if ($save) {
				return response()->json('success');
			}else{
				return response()->json('Error, Try Again Later.');
			}

		}


	}

}




public function viewaddedtimes($id){

	$title = "View";

	$calender = Calender::find($id);
	$package = Packages::find($calender->c_p_id);
	$calendertimes = CalenderTime::where('time_c_id',$id)->get();


	return view('AdminPages.viewaddedtimes')->with(['title'=>$title,'calender'=>$calender,'package'=>$package,'calendertimes'=>$calendertimes]);
}






public function editaddedtime($id){

	$title = "Edit";
	$time = CalenderTime::find($id);
	return view('AdminPages.editaddedtime')->with(['title'=>$title,'time'=>$time]);

}








public function updateaddedtime(Request $request){

	if ($request->ajax()) {
		
		if ($request->day_abbr_name == 'Sun') {
				$day_name = 'Sunday';
			}else if ($request->day_abbr_name == 'Mon') {
				$day_name = 'Monday';
			}else if ($request->day_abbr_name == 'Tue') {
				$day_name = 'Tuesday';
			}else if ($request->day_abbr_name == 'Wed') {
				$day_name = 'Wednesday';
			}else if ($request->day_abbr_name == 'Thurs') {
				$day_name = 'Thursday';
			}else if ($request->day_abbr_name == 'Fri') {
				$day_name = 'Friday';
			}else if ($request->day_abbr_name == 'Sat') {
				$day_name = 'Saturday';
			}else{

				$day_name = 'Error';
			}


			$new = CalenderTime::find($request->id);
			if ($request->starting_time != '') {
				$new->starting_time = $request->starting_time;
			}

			if ($request->ending_time != '') {
			$new->ending_time = $request->ending_time;
			}
			
			$new->day_name = $day_name;
			$new->day_abbr_name = $request->day_abbr_name;
			$new->time_status = $request->status;
			$save = $new->save();

			if ($save) {
				return response()->json('success');
			}else{
				return response()->json('Error, Try Again Later.');
			}

		


	}

}








}
