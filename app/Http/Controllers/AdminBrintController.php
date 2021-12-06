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

class AdminBrintController extends Controller
{
       public function __construct()
    {
        $this->middleware('admin');
    }




public function videoupload(){

	$title = "Upload Video";

	$packages = Packages::where('p_cat_id', 1)->get();
	return view('AdminPages.videoupload')->with(['title'=>$title, 'packages'=>$packages]);
}



public function videouploads(Request $request){

	if ($request->ajax()) {
	
		$server_name = BrintVideo::where('b_v_p_id',$request->package_id)->where('video_server_name',$request->video_server_name)->count();
		$video_name = BrintVideo::where('b_v_p_id',$request->package_id)->where('video_name',$request->video_name)->count();

		 	$image = $request->file('cover_image');
				$ext = $image->getClientOriginalExtension();


		if ($server_name > 0) {
			return response()->json('Existing...');
		}else if ($video_name > 0) {
			return response()->json('Existing...');
		}else{

			$new_name = 'BrintCoverPicture'.date('YmD').''.rand().'.'.$ext;
					

			$new = new BrintVideo;
			$new->b_v_p_id = $request->package_id;
	
			$new->video_name = $request->video_name;
			$new->video_server_name = $request->video_server_name;
			$new->cover_image = $new_name;
			$save = $new->save();

			if ($save) {
				$image->move('images/brint', $new_name);

				return response()->json('success');
			}else{
				return response()->json('Error, Try Again Later.');
			}

		}



	}
}


public function uploadedvideos(){

	$title = "Uploaded Videos";

	 $videos = BrintVideo::join('packages','packages.package_id','=','brint_videos.b_v_p_id')->with(['all_orders','all_access'])->get();

	 return view('AdminPages.uploadedvideos')->with(['title'=>$title,'videos'=>$videos]);

}





public function videoAccess($video_id){
	
	$title = "Videos Access";

		$video = BrintVideo::find($video_id);
		$package = Packages::find($video->b_v_p_id);
		$category = Category::find($package->p_cat_id);


	 // $users = BrintVideo::join('order_details','order_details.detail_p_id','=','brint_videos.b_v_p_id')->join('users','users.id','=','detail_user_id')->with(['all_access'])->where('brint_video_id',$video_id)->get();

	//return $users = User::join('order_details','users.id','=','detail_user_id')->join('orders','orders.order_unique_id','=','order_details.detail_order_id')->where('order_details.detail_p_id', $package->package_id)->with(['access'])->get();
	$p_id = $package->package_id;

	 $users = Orders::join('users', 'orders.order_user_id','=', 'users.id')->join('order_details','orders.order_unique_id','=','detail_order_id')->join('brint_videos','order_details.detail_p_id','=','brint_videos.b_v_p_id')->where('order_details.detail_p_id', $package->package_id)->with(['access'=> function ($query) use ($p_id) { 

  $query->where('b_a_p_id',$p_id); 

 }])->groupBy('orders.order_unique_id')->get();

	
	return view('AdminPages.videoaccess')->with(['title'=>$title,'video'=>$video,'users'=>$users,'package'=>$package,'category'=>$category]);

}




public function access(Request $request){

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
			}else{
				return response()->json('Error, Try Again.');
			}



			
			
		}else{


			$delete = BrintAccess::where('b_a_user_id',$request->user)->where('b_a_p_id',$request->package)->where('b_a_c_id',$request->category)->where('b_a_order_id',$request->order)->where('b_a_b_v_id',$request->video)->delete();



			if ($delete) {
				return response()->json('success');
			}else{
				return response()->json('Error, Try Again.');
			}

		}

	}
}





public function altVideoAccess($video_id){

	$title = "Videos Access";


		$video = BrintVideo::find($video_id);
		$package = Packages::find($video->b_v_p_id);
		$category = Category::find($package->p_cat_id);
		$p_id = $package->package_id;
		$v_id = $video->brint_video_id;
		$users = User::with(['alt_access'=> function ($query) use ($p_id,$v_id) { 

  $query->where('b_a_a_p_id',$p_id)->where('b_a_a_b_v_id',$v_id); 

 }])->get();
return view('AdminPages.altvideoaccess')->with(['title'=>$title,'video'=>$video,'users'=>$users,'package'=>$package,'category'=>$category,'v_id'=>$v_id]);

}






public function altaccess(Request $request){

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
			}else{
				return response()->json('Error, Try Again.');
			}



			
			
		}else{


			$delete = AltVideoAccess::where('b_a_a_user_id',$request->user)->where('b_a_a_p_id',$request->package)->where('b_a_a_b_v_id',$request->video)->delete();



			if ($delete) {
				return response()->json('success');
			}else{
				return response()->json('Error, Try Again.');
			}

		}

	}
}



public function edit($video_id){

	$title = "Edit";
	$video = BrintVideo::find($video_id);
	$packages = Packages::where('p_cat_id', 1)->get();
	return view('AdminPages.edituploadedvideo')->with(['title'=>$title, 'packages'=>$packages,'video'=>$video]);
}


public function videoupdate(Request $request){

	if ($request->ajax()) {

		
			$new = BrintVideo::find($request->id);
			$new->b_v_p_id = $request->package_id;
	
			$new->video_name = $request->video_name;
			$new->video_server_name = $request->video_server_name;

			if ($request->cover_image != '') {
				\File::delete('images/brint/'.$new->cover_image);
				$image = $request->file('cover_image');
				$ext = $image->getClientOriginalExtension();
				$new_name = 'BrintCoverPictureUpdate'.date('YmD').''.rand().'.'.$ext;
				$new->cover_image = $new_name;
				$image->move('images/brint', $new_name);	
			}
			
			$save = $new->save();

			if ($save) {
				return response()->json('success');
			}else{
				return response()->json('Error, Try Again Later.');
			}

	}

}






}
