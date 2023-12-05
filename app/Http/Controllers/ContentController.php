<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Packages;
use App\CourseOverview;
use File;
use Storage;

class ContentController extends Controller
{
	public function __construct()
	{
		$this->middleware('admin');
	}




	public function index()
	{

		$title = "View";
		$contents = CourseOverview::join('packages', 'packages.package_id', '=', 'course_overview.package_id')->orderBy('course_overview_id', 'DESC')->get();
		return view('AdminPages.viewcontentoverview')->with(['title' => $title, 'contents' => $contents]);

	}

	public function create()
	{

		$title = "Create";

		$packages = Packages::where('p_cat_id', 1)->get();
		return view('AdminPages.createcontentoverview')->with(['title' => $title, 'packages' => $packages]);

	}




	public function upload(Request $request)
	{

		if ($request->ajax()) {

			// $image = $request->file('file_name');
			// $ext = $image->getClientOriginalExtension();
			// $new_name = date('YmD').'ContentOverviewFile'.date('YmD').'icon'.rand().'.'.$ext;

			$path = Storage::disk('s3')->put('PACKAGE_IMAGES', $request->file('file_name'));
			$path = Storage::disk('s3')->url($path);


			$check = CourseOverview::where('package_id', $request->package_id)->count();

			if ($check > 0) {
				return response()->json('There is existing content for Package selected');
			} else {

				$new = new CourseOverview;
				$new->package_id = $request->package_id;
				$new->file_name = $path;
				$new->duration = $request->duration;
				$new->course_overview = $request->course_overview;
				$new->file_type = $request->file_type;
				$new->format = $request->format;
				$new->course_outline = $request->course_outline;
				$new->learning_outcome = $request->learning_outcome;
				$new->fee_and_payment = $request->fee_and_payment;
				$save = $new->save();

				if ($save) {
					//$image->move('images/product_images', $new_name);
					return response()->json('success');
				} else {
					return response()->json('Opps, Error Please Try Again');
				}


			}


		}
	}



	public function edit($id)
	{

		$title = "Edit";
		$con = CourseOverview::find($id);
		$packages = Packages::where('p_cat_id', 1)->get();
		return view('AdminPages.editcontentoverview')->with(['title' => $title, 'con' => $con, 'id' => $id, 'packages' => $packages]);

	}




	public function update(Request $request)
	{

		if ($request->ajax()) {



			if ($request->file_name != '') {
				// $image = $request->file('file_name');
				// $ext = $image->getClientOriginalExtension();
				// $new_name = date('YmD') . 'ContentOverviewFileUpdate' . date('YmD') . 'icon' . rand() . '.' . $ext;

				$path = Storage::disk('s3')->put('PACKAGE_IMAGES', $request->file('file_name'));
				$path = Storage::disk('s3')->url($path);

			}






			$new = CourseOverview::find($request->id);
			$new->package_id = $request->package_id;
			if ($request->file_name != '') {
				//\File::delete('images/product_images/' . $new->file_name);
				$new->file_name = $path;
			}


			$new->duration = $request->duration;
			$new->course_overview = $request->course_overview;
			$new->file_type = $request->file_type;
			$new->format = $request->format;
			$new->course_outline = $request->course_outline;
			$new->learning_outcome = $request->learning_outcome;
			$new->fee_and_payment = $request->fee_and_payment;
			$save = $new->save();

			if ($save) {
				// if ($request->file_name != '') {
				// 	$image->move('images/product_images', $new_name);
				// }

				return response()->json('success');
			} else {
				return response()->json('Opps, Error Please Try Again');
			}





		}
	}












}