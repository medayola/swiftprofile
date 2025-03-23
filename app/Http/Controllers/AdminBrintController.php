<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Packages;
use DB;
use App\Calender;
use App\CalenderTime;
use App\BrintVideo;
use File;
use App\BrintAccess;
use App\User;
use App\Orders;
use App\Category;
use App\AltVideoAccess;
use App\PaymentSystem;
use App\OrderDetails;
use App\SingleAccess;
use App\BrintReg;
use App\BrintUpload;
use Mail;
use App\Mail\AdminUploadFileMail;
use App\VideoView;
use Storage;
use App\Mail\BrintRegMail;
//use App\Mail\ManualPaymentMail;


class AdminBrintController extends Controller
{
	public function __construct()
	{
		$this->middleware('admin');
	}




	public function videoupload()
	{

		$title = "Upload Video";

		$packages = Packages::where('p_cat_id', 1)->get();
		return view('AdminPages.videoupload')->with(['title' => $title, 'packages' => $packages]);
	}

	public function videouploadfile()
	{

		$title = "Upload Video";

		$packages = Packages::where('p_cat_id', 1)->get();
		return view('AdminPages.videouploadfile')->with(['title' => $title, 'packages' => $packages]);
	}



	public function videouploads(Request $request)
	{

		if ($request->ajax()) {

			$server_name = BrintVideo::where('b_v_p_id', $request->package_id)->where('video_server_name', $request->video_server_name)->where('b_v_calender_id', $request->calender_id)->count();
			$video_name = BrintVideo::where('b_v_p_id', $request->package_id)->where('video_name', $request->video_name)->where('b_v_calender_id', $request->calender_id)->count();

			$path = Storage::disk('s3')->put('images', $request->file('cover_image'));
			$path = Storage::disk('s3')->url($path);

			// 	$image = $request->file('cover_image');
			// $ext = $image->getClientOriginalExtension();


			if ($server_name > 0) {
				return response()->json('Existing Server Name...');
			} else if ($video_name > 0) {
				return response()->json('Existing Video Name...');
			} else {

				//$new_name = 'BrintCoverPicture'.date('YmD').''.rand().'.'.$ext;


				$new = new BrintVideo;
				$new->by_text = $request->by_text;
				$new->b_v_p_id = $request->package_id;
				$new->b_v_calender_id = $request->calender_id;
				$new->video_name = $request->video_name;
				$new->video_server_name = $request->video_server_name;
				// $new->cover_image = $new_name;
				$new->cover_image = $path;
				$save = $new->save();

				if ($save) {
					//$image->move('images/brint', $new_name);

					return response()->json('success');
				} else {
					return response()->json('Error, Try Again Later.');
				}
			}
		}
	}






	public function videofileuploads(Request $request)
	{

		if ($request->ajax()) {

			$server_name = BrintVideo::where('b_v_p_id', $request->package_id)->where('video_server_name', $request->video_server_name)->where('b_v_calender_id', $request->calender_id)->count();
			$video_name = BrintVideo::where('b_v_p_id', $request->package_id)->where('video_name', $request->video_name)->where('b_v_calender_id', $request->calender_id)->count();

			$path = Storage::disk('s3')->put('images', $request->file('cover_image'));
			$path = Storage::disk('s3')->url($path);
			$batch_name = Calender::find($request->calender_id);
			$v_path = Storage::disk('s3')->put($batch_name->batch_name, $request->file('video_server_name'));
			$v_path = Storage::disk('s3')->url($v_path);

			// 	$image = $request->file('cover_image');
			// $ext = $image->getClientOriginalExtension();


			if ($server_name > 0) {
				return response()->json('Existing Server Name...');
			} else if ($video_name > 0) {
				return response()->json('Existing Video Name...');
			} else {

				//$new_name = 'BrintCoverPicture'.date('YmD').''.rand().'.'.$ext;


				$new = new BrintVideo;
				$new->by_text = $request->by_text;
				$new->b_v_p_id = $request->package_id;
				$new->b_v_calender_id = $request->calender_id;
				$new->video_name = $request->video_name;
				$new->video_server_name = $v_path;
				// $new->cover_image = $new_name;
				$new->cover_image = $path;
				$save = $new->save();

				if ($save) {
					//$image->move('images/brint', $new_name);

					return response()->json('success');
				} else {
					return response()->json('Error, Try Again Later.');
				}
			}
		}
	}














	public function uploadedvideos()
	{

		$title = "Uploaded Videos";

		$videos = BrintVideo::join('packages', 'packages.package_id', '=', 'brint_videos.b_v_p_id')->join('calender', 'calender.calender_id', '=', 'brint_videos.b_v_calender_id')->with(['all_orders', 'all_access', 'views'])->orderBy('brint_video_id', 'DESC')->get();

		return view('AdminPages.uploadedvideos')->with(['title' => $title, 'videos' => $videos]);
	}





	public function videoAccess($video_id)
	{

		$title = "Videos Access";

		$video = BrintVideo::find($video_id);
		$package = Packages::find($video->b_v_p_id);
		$category = Category::find($package->p_cat_id);


		// $users = BrintVideo::join('order_details','order_details.detail_p_id','=','brint_videos.b_v_p_id')->join('users','users.id','=','detail_user_id')->with(['all_access'])->where('brint_video_id',$video_id)->get();

		//return $users = User::join('order_details','users.id','=','detail_user_id')->join('orders','orders.order_unique_id','=','order_details.detail_order_id')->where('order_details.detail_p_id', $package->package_id)->with(['access'])->get();
		$p_id = $package->package_id;

		$users = Orders::join('users', 'orders.order_user_id', '=', 'users.id')->join('order_details', 'orders.order_unique_id', '=', 'detail_order_id')->join('brint_videos', 'order_details.detail_p_id', '=', 'brint_videos.b_v_p_id')->where('order_details.detail_p_id', $package->package_id)->with(['access' => function ($query) use ($p_id) {

			$query->where('b_a_p_id', $p_id);
		}])->groupBy('orders.order_unique_id')->get();


		return view('AdminPages.videoaccess')->with(['title' => $title, 'video' => $video, 'users' => $users, 'package' => $package, 'category' => $category]);
	}




	public function access(Request $request)
	{

		if ($request->ajax()) {

			if ($request->type == 'grant') {



				$new = new BrintAccess;
				$new->b_a_user_id = $request->user;
				$new->b_a_p_id = $request->package;
				$new->b_a_c_id = $request->category;
				$new->b_a_order_id = $request->order;
				$new->b_a_b_v_id = $request->video;
				$save = $new->save();

				if ($save) {
					return response()->json('success');
				} else {
					return response()->json('Error, Try Again.');
				}
			} else {


				$delete = BrintAccess::where('b_a_user_id', $request->user)->where('b_a_p_id', $request->package)->where('b_a_c_id', $request->category)->where('b_a_order_id', $request->order)->where('b_a_b_v_id', $request->video)->delete();



				if ($delete) {
					return response()->json('success');
				} else {
					return response()->json('Error, Try Again.');
				}
			}
		}
	}





	public function altVideoAccess($video_id)
	{

		$title = "Videos Access";


		$video = BrintVideo::find($video_id);
		$package = Packages::find($video->b_v_p_id);
		$category = Category::find($package->p_cat_id);
		$p_id = $package->package_id;
		$v_id = $video->brint_video_id;
		$users = User::with(['alt_access' => function ($query) use ($p_id, $v_id) {

			$query->where('b_a_a_p_id', $p_id)->where('b_a_a_b_v_id', $v_id);
		}])->get();
		return view('AdminPages.altvideoaccess')->with(['title' => $title, 'video' => $video, 'users' => $users, 'package' => $package, 'category' => $category, 'v_id' => $v_id]);
	}




	public function altVideoAccessList(Request $request)
	{

		if ($request->ajax()) {


			$video = BrintVideo::find($request->video_id);
			$package = Packages::find($video->b_v_p_id);
			$category = Category::find($package->p_cat_id);
			$p_id = $package->package_id;
			$v_id = $video->brint_video_id;
			$users = User::with(['alt_access' => function ($query) use ($p_id, $v_id) {

				$query->where('b_a_a_p_id', $p_id)->where('b_a_a_b_v_id', $v_id);
			}])->get();

			return response($users);
		}
	}






	public function altaccess(Request $request)
	{

		if ($request->ajax()) {

			if ($request->type == 'grant') {



				$new = new AltVideoAccess;
				$new->b_a_a_user_id = $request->user;
				$new->b_a_a_p_id = $request->package;
				// $new->b_a_c_id = $request->category;
				// $new->b_a_order_id = $request->order;
				$new->b_a_a_b_v_id = $request->video;
				$save = $new->save();

				if ($save) {
					return response()->json('success');
				} else {
					return response()->json('Error, Try Again.');
				}
			} else {


				$delete = AltVideoAccess::where('b_a_a_user_id', $request->user)->where('b_a_a_p_id', $request->package)->where('b_a_a_b_v_id', $request->video)->delete();



				if ($delete) {
					return response()->json('success');
				} else {
					return response()->json('Error, Try Again.');
				}
			}
		}
	}



	public function edit($video_id)
	{

		$title = "Edit";
		$video = BrintVideo::find($video_id);
		$packages = Packages::where('p_cat_id', 1)->get();
		return view('AdminPages.edituploadedvideo')->with(['title' => $title, 'packages' => $packages, 'video' => $video]);
	}


	public function videofileuploadedit($video_id)
	{

		$title = "Edit";
		$video = BrintVideo::find($video_id);
		$packages = Packages::where('p_cat_id', 1)->get();
		return view('AdminPages.videofileuploadedit')->with(['title' => $title, 'packages' => $packages, 'video' => $video]);
	}






	public function videoupdate(Request $request)
	{

		if ($request->ajax()) {


			$new = BrintVideo::find($request->id);
			$new->by_text = $request->by_text;
			$new->b_v_p_id = $request->package_id;

			$new->video_name = $request->video_name;
			$new->video_server_name = $request->video_server_name;
			$new->b_v_calender_id = $request->calender_id;

			if ($request->cover_image != '') {
				$path = Storage::disk('s3')->put('images', $request->file('cover_image'));
				$path = Storage::disk('s3')->url($path);

				// \File::delete('images/brint/'.$new->cover_image);
				// $image = $request->file('cover_image');
				// $ext = $image->getClientOriginalExtension();
				// $new_name = 'BrintCoverPictureUpdate'.date('YmD').''.rand().'.'.$ext;
				// $new->cover_image = $new_name;
				$new->cover_image = $path;
				//$image->move('images/brint', $new_name);	
			}

			$save = $new->save();

			if ($save) {
				return response()->json('success');
			} else {
				return response()->json('Error, Try Again Later.');
			}
		}
	}





	public function videofileupdate(Request $request)
	{

		if ($request->ajax()) {


			$new = BrintVideo::find($request->id);
			$new->by_text = $request->by_text;
			$new->b_v_p_id = $request->package_id;

			$new->video_name = $request->video_name;



			$new->b_v_calender_id = $request->calender_id;

			if ($request->cover_image != '') {
				$path = Storage::disk('s3')->put('images', $request->file('cover_image'));
				$path = Storage::disk('s3')->url($path);

				// \File::delete('images/brint/'.$new->cover_image);
				// $image = $request->file('cover_image');
				// $ext = $image->getClientOriginalExtension();
				// $new_name = 'BrintCoverPictureUpdate'.date('YmD').''.rand().'.'.$ext;
				// $new->cover_image = $new_name;
				$new->cover_image = $path;
				//$image->move('images/brint', $new_name);	
			} else {
				//
			}

			if ($request->video_server_name != '') {

				$batch_name = Calender::find($request->calender_id);
				$v_path = Storage::disk('s3')->put($batch_name->batch_name, $request->file('video_server_name'));
				$v_path = Storage::disk('s3')->url($v_path);
				$new->video_server_name = $v_path;
			} else {
				//
			}

			$save = $new->save();

			if ($save) {
				return response()->json('success');
			} else {
				return response()->json('Error, Try Again Later.');
			}
		}
	}



	public function brint_v1($cat_id, $order_id)
	{

		$title = "Brint v1";



		$orders = Orders::where('order_unique_id', $order_id)->get();

		foreach ($orders as $key) {
			$id = $key->order_id;
			$user_id = $key->order_user_id;
		}

		$user = User::find($user_id);

		$systems = PaymentSystem::where('abbr', $user->country_name)->get();

		foreach ($systems as $sys) {

			$symbol = $sys->payment_symbol;
			$code = $sys->payment_code;
			$rate = $sys->rate;
		}


		$order = Orders::find($id);

		$order_details = OrderDetails::join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->join('category', 'category.category_id', '=', 'packages.p_cat_id')->where('p_cat_id', $cat_id)->where('detail_order_id', $order_id)->with(['brintRegs' => function ($query) use ($user_id) {

			$query->join('packages', 'packages.package_id', '=', 'brint_reg.b_p_id')->join('orders', 'orders.order_unique_id', '=', 'brint_reg.b_order_id')->where('order_user_id', $user_id);
		}])->with(['s_access' => function ($query) use ($order_id, $user_id) {

			$query->where('s_a_user_id', $user_id)->where('s_a_order_id', $order_id);
		}])->get();

		return view('AdminPages.brint_v1')->with(['title' => $title, 'order' => $order, 'order_details' => $order_details, 'symbol' => $symbol, 'code' => $code, 'rate' => $rate]);
	}






	public function generateaccess(Request $request)
	{

		if ($request->ajax()) {

			if ($request->type == 'grant') {



				$new = new SingleAccess;
				$new->s_a_user_id = $request->user;
				$new->s_a_p_id = $request->package;
				// $new->b_a_c_id = $request->category;
				$new->s_a_order_id = $request->order;

				$save = $new->save();

				if ($save) {
					return response()->json('success');
				} else {
					return response()->json('Error, Try Again.');
				}
			} else {


				$delete = SingleAccess::where('s_a_user_id', $request->user)->where('s_a_p_id', $request->package)->where('s_a_order_id', $request->order)->delete();



				if ($delete) {
					return response()->json('success');
				} else {
					return response()->json('Error, Try Again.');
				}
			}
		}
	}







	public function brint_v2($package_id, $category_id, $order_id)
	{

		$title = "Brint v2";

		$orders = Orders::where('order_unique_id', $order_id)->get();


		foreach ($orders as $key) {
			$id = $key->order_id;
			$user_id = $key->order_user_id;
		}

		$details = OrderDetails::join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->where('detail_p_id', $package_id)->where('detail_order_id', $order_id)->get();

		$order = Orders::find($id);

		$uploaded_files = BrintUpload::orderBy('brint_upload_id', 'DESC')->where('p_id', $package_id)->where('order_id', $order_id)->where('user_id', $user_id)->where('uploader', 'user')->get();

		$admin_uploaded_files = BrintUpload::orderBy('brint_upload_id', 'DESC')->where('p_id', $package_id)->where('order_id', $order_id)->where('uploader', 'admin')->get();

		$brint_reg = BrintReg::join('packages', 'package_id', '=', 'b_p_id')->join('category', 'category_id', '=', 'b_c_id')->join('calender_time', 'calender_time.calender_time_id', '=', 'b_time_id')->join('calender', 'calender.calender_id', '=', 'b_calender_id')->where('b_p_id', $package_id)->where('b_order_id', $order_id)->get();

		// $videos = BrintVideo::join('packages', 'package_id','=','b_v_p_id')->join('category', 'category_id','=','p_cat_id')->where('b_v_p_id',$package_id)->get();

		$access = SingleAccess::where('s_a_user_id', $user_id)->where('s_a_p_id', $package_id)->where('s_a_order_id', $order_id)->count();

		$date = date('Y-m-d');
		$calender = Calender::where('c_p_id', $package_id)->where('status', 'active')->where('starting_date', '>', $date)->count();

		$user = User::find($user_id);
		$package = Packages::find($package_id);

		// return view('AdminPages.brint_v2')->with(['title'=>$title,'details'=>$details, 'order'=>$order, 'uploaded_files'=>$uploaded_files,'admin_uploaded_files'=>$admin_uploaded_files,'brint_reg'=>$brint_reg,'videos'=>$videos,'access'=>$access,'calender'=>$calender,'order_id'=>$order_id,'user'=>$user,'package'=>$package]);


		return view('AdminPages.brint_v2')->with(['title' => $title, 'details' => $details, 'order' => $order, 'uploaded_files' => $uploaded_files, 'admin_uploaded_files' => $admin_uploaded_files, 'brint_reg' => $brint_reg, 'calender' => $calender, 'order_id' => $order_id, 'user' => $user, 'package' => $package, 'access' => $access]);
	}




	public function uploadfiles(Request $request)
	{

		if ($request->ajax()) {

			//   $doc = $request->file('file_name');
			// $ext = $doc->getClientOriginalExtension();
			// $new_name = date('YmD').'SP_PK_OPEN_Brint_admin'.date('YmD').'Doc'.rand().'.'.$ext;

			$path = Storage::disk('s3')->put('BRINT_FILE_ADMIN_TO_USER', $request->file('file_name'));
			$path = Storage::disk('s3')->url($path);

			$new = new BrintUpload;
			$new->user_id = $request->user_id;
			$new->p_id = $request->p_id;
			$new->order_id = $request->order_id;
			$new->file_name = $path;
			$new->desc = $request->desc;
			$new->status = 1;
			$new->uploader = 'admin';
			$save = $new->save();

			if ($save) {
				$user = User::find($request->user_id);
				$pk = Packages::find($request->p_id);
				//$doc->move('assets/fileupload', $new_name);
				Mail::to($user->email, $user->name)->send(new AdminUploadFileMail($user->name, $request->order_id, $pk->p_name));
				return response()->json('success');
			} else {

				return response()->json('Error, Please Try Again.');
			}
		}
	}










	public function deleteuploadfiles(Request $request)
	{


		if ($request->ajax()) {


			$new = BrintUpload::find($request->id);


			if ($request->status == 'delete') {
				\File::delete('assets/fileupload' . $new->file_name);
				$delete = $new->delete();

				if ($delete) {

					return response()->json('success');
				} else {

					return response()->json('Error, Try Later');
				}
			} else if ($request->status == 'activate') {
				$new->status = 1;
				$save = $new->save();

				if ($save) {

					return response()->json('success');
				} else {

					return response()->json('Error, Try Later');
				}
			} else {

				$new->status = 0;
				$save = $new->save();

				if ($save) {

					return response()->json('success');
				} else {

					return response()->json('Error, Try Later');
				}
			}
		}
	}










	public function viewers($video_id)
	{

		$title = "Viewers";

		$video = BrintVideo::find($video_id);
		$views = VideoView::join('users', 'user_id', 'id')->where('video_id', $video_id)->select('*', 'video_view.created_at As time_created')->get();

		return view('AdminPages.views')->with(['video' => $video, 'views' => $views, 'title' => $title]);
	}





	public function fetchbatches(Request $request)
	{

		if ($request->ajax()) {

			$calender = Calender::where('c_p_id', $request->package_id)->get();
			return response($calender);
		}
	}






	public function allpackages()
	{

		$title = "All Brint Packages";

		//return $users = User::doesnthave('order_no_cohort')->join('order_details','users.id','detail_user_id')->join('packages','package_id','detail_p_id')->where('detail_cat_id',1)->get();

		//return $users = User::whereDoesntHave('order_no_cohort', function ($query) {
		//     $query->where('detail_cat_id',1);
		// })->get();
		$packages = Packages::where('p_cat_id', 1)->select('package_id', 'p_name')->with(['cohort', 'orderedby'])->get();

		return view('AdminPages.allbrintpackages')->with(['packages' => $packages, 'title' => $title]);
	}


	public function breakdown($package_id)
	{

		$package = Packages::find($package_id);

		$title = $package->p_name . " Breakdown";

		$cohorts = Calender::where('c_p_id', $package_id)->orderBy('batch_name', 'ASC')->get();
		$payments = PaymentSystem::orderBy('country_name', 'ASC')->get();

		//Mail::to('lasisisaheed5@gmail.com', 'Saheed')->send(new ManualPaymentMail('Saheed','400','part payment','YUIOP_908','S','admin'));

		//  $brints = Orders::join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->where('package_id',$package_id)->join('users','detail_user_id', 'users.id')->join('payment_system','payment_system.abbr', '=','users.country_name')->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id','name','id','payment_system.country_name','email','total_amount','payment_symbol')->where('detail_cat_id',1)->with(['jobber','usercohort'=> function ($query) use ($package_id){ 

		//  $query->join('calender','calender_id', 'b_calender_id')->where('c_p_id',$package_id);

		// }])->get();



		return view('AdminPages.brintpackagebreakdown')->with(['title' => $title, 'package' => $package, 'cohorts' => $cohorts, 'payments' => $payments]);
	}




	public function breakdownList(Request $request)
	{

		if ($request->ajax()) {

			$package_id = $request->package_id;

			if ($request->cohort == '' and $request->payment == '' and $request->country != '') {
				$brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

					$query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
				}])->where('users.country_name', $request->country)->get();
			} else if ($request->cohort == '' and $request->payment != '' and $request->country == '') {
				$brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

					$query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
				}])->where('payment_status', $request->payment)->get();
			} else if ($request->cohort == '' and $request->payment != '' and $request->country != '') {
				$brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

					$query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
				}])->where('payment_status', $request->payment)->where('users.country_name', $request->country)->get();
			} else if ($request->cohort != '' and $request->payment == '' and $request->country == '') {

				$brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->join('brint_reg', 'b_order_id', 'order_unique_id')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

					$query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
				}])->where('b_calender_id', $request->cohort)->get();
			} else if ($request->cohort == '' and $request->payment != '' and $request->country != '') {

				$brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

					$query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
				}])->get();
			} else if ($request->cohort != '' and $request->payment == '' and $request->country != '') {

				$brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->join('brint_reg', 'b_order_id', 'order_unique_id')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

					$query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
				}])->where('b_calender_id', $request->cohort)->where('users.country_name', $request->country)->get();
			} else if ($request->cohort != '' and $request->payment != '' and $request->country == '') {

				$brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->join('brint_reg', 'b_order_id', 'order_unique_id')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

					$query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
				}])->where('b_calender_id', $request->cohort)->where('payment_status', $request->payment)->get();
			} else if ($request->cohort != '' and $request->payment != '' and $request->country != '') {

				$brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->join('brint_reg', 'b_order_id', 'order_unique_id')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

					$query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
				}])->where('b_calender_id', $request->cohort)->where('payment_status', $request->payment)->where('users.country_name', $request->country)->get();
			} else {

				$brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

					$query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
				}])->get();
			}

			return response($brints);
		}
	}





	public function fetchcalender(Request $request)
	{

		if ($request->ajax()) {

			$date = date('Y-m-d');
			$calender = Calender::where('c_p_id', $request->package_id)->get();

			return response($calender);
		}
	}




	public function fetchtime(Request $request)
	{
		if ($request->ajax()) {

			$time = CalenderTime::where('time_c_id', $request->calender_id)->get();

			return response($time);
		}
	}





	public function brintsetup(Request $request)
	{

		if ($request->ajax()) {

			$user = User::find($request->user_id);
			$check = BrintReg::where('b_p_id', $request->package_id)->where('b_order_id', $request->order_id)->count();

			if ($check > 0) {

				BrintReg::where('b_p_id', $request->package_id)->where('b_order_id', $request->order_id)->update(['b_calender_id' => $request->calender_id, 'b_time_id' => $request->time_id]);

				Mail::to($user->email, $user->name)->send(new BrintRegMail($user->id, $request->package_id, $request->category_id, $request->order_id, $request->calender_id, $request->time_id, 'user'));
				Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new BrintRegMail($user->id, $request->package_id, $request->category_id, $request->order_id, $request->calender_id, $request->time_id, 'admin'));
				return response(1);
			} else {

				$new = new BrintReg;
				$new->b_p_id = $request->package_id;
				$new->b_c_id = $request->category_id;
				$new->b_order_id = $request->order_id;
				$new->b_calender_id = $request->calender_id;
				$new->b_time_id = $request->time_id;
				$save = $new->save();

				if ($save) {
					Mail::to($user->email, $user->name)->send(new BrintRegMail($user->id, $request->package_id, $request->category_id, $request->order_id, $request->calender_id, $request->time_id, 'user'));
					Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new BrintRegMail($user->id, $request->package_id, $request->category_id, $request->order_id, $request->calender_id, $request->time_id, 'admin'));
					return response(1);
				} else {
					return response('Error, Try Again');
				}
			}
		}
	}





	public function videobreakdown($id)
	{

		$package = Packages::find($id);

		$title = $package->p_name . " Breakdown";


		$videos = BrintVideo::join('packages', 'packages.package_id', '=', 'brint_videos.b_v_p_id')->join('calender', 'calender.calender_id', '=', 'brint_videos.b_v_calender_id')->with(['all_orders', 'all_access', 'views'])->orderBy('brint_video_id', 'DESC')->where('b_v_p_id', $id)->get();

		return view('AdminPages.videobreakdown')->with(['package' => $package, 'title' => $title, 'videos' => $videos]);
	}


	public function cohortbreakdown($package_id, $calender_id)
	{

		$package = Packages::find($package_id);
		$calender = Calender::find($calender_id);

		$title = $package->p_name . ' ' . $calender->batch_name . ' Breakdown';


		$videos = BrintVideo::join('packages', 'packages.package_id', '=', 'brint_videos.b_v_p_id')->join('calender', 'calender.calender_id', '=', 'brint_videos.b_v_calender_id')->with(['all_orders', 'all_access', 'views'])->orderBy('by_text', 'ASC')->where('b_v_p_id', $package_id)->where('b_v_calender_id', $calender_id)->get();

		return view('AdminPages.cohortvideosbreakdown')->with(['package' => $package, 'title' => $title, 'videos' => $videos, 'calender' => $calender]);
	}
}