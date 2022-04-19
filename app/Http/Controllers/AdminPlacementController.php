<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\User;
use App\Placement;
use App\Mail\PlacementApprovalMail;
use App\Orders;
use App\PlacementFileUpload;
use Storage;
use App\Mail\PlacementFileUploadMail;
use App\CompanyAssign;
use App\Company;
use App\Mail\PlacementRejectMail;

class AdminPlacementController extends Controller
{
   
   public function index(){

   	$title = "Placement Record";

   	//$placements = Placement::join('users','users.id','user_id')->orderBy('placement_id','DESC')->get();
   
   	return view('AdminPages.placement.index')->with(['title'=>$title]);

   }



   public function list(Request $request){

   	if ($request->ajax()) {
   			
   	$placements = Placement::join('users','users.id','user_id')->orderBy('placement_id','DESC')->get();
   	return response($placements);
   	}

   }


   public function approval(Request $request){
   	if ($request->ajax()) {
   		
   		$user = User::find($request->user);
   		$update = Placement::find($request->id);
   		$update->placement_status = 'approved';

   		if ($update->save()) {
   	  Mail::to($user->email, $user->name)->send(new PlacementApprovalMail($user->name,$update->unique_code));		
   			return response(1);
   		}else{
   			return response('Error, Try Again Later.');
   		}
   	}
   }






   public function details($id){

   $title = "Placement Details";

   $placements = Placement::where('unique_code',$id)->get();

   foreach ($placements as $key) {
      $placement_id = $key->placement_id;
      $user_id = $key->user_id;
   }

    $user = User::find($user_id);

   $placement = Placement::find($placement_id);



      $brints = Orders::join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->where('order_user_id',$user_id)->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id')->where('detail_cat_id',1)->with(['reg'=> function ($query) use ($id,$user_id){ 

  $query->join('calender','calender_id', 'b_calender_id')->join('order_details','detail_p_id','b_p_id')->where('detail_user_id',$user_id)->where('b_order_id',$id);

 }])->where('order_unique_id',$id)->get();

 $uploaded_files = PlacementFileUpload::orderBy('placement_file_upload_id', 'DESC')->where('placement_id',$id)->where('uploader','user')->get();
 $admin_uploaded_files = PlacementFileUpload::orderBy('placement_file_upload_id', 'DESC')->where('placement_id',$id)->where('uploader','admin')->get();

  $coms = CompanyAssign::join('company','company.company_id','assigned_company_id')->where('placement_code',$id)->get();

  $companys = Company::where('company_status',1)->get();

   return view('AdminPages.placement.details')->with(['title'=>$title,'placement'=>$placement,'id'=>$id,'brints'=>$brints,'uploaded_files'=>$uploaded_files,'admin_uploaded_files'=>$admin_uploaded_files,'user'=>$user,'coms'=>$coms,'companys'=>$companys]);

}








public function upload(Request $request){

   if ($request->ajax()) {
    

    $path = Storage::disk('s3')->put('PLACEMENT_FILE_ADMIN_TO_USER', $request->file('file_name'));
    $path = Storage::disk('s3')->url($path);


    $new = new PlacementFileUpload;
    $new->user_id = $request->user_id;
    $new->placement_id = $request->placement_code;
    $new->file_name = $path;
    $new->desc = $request->desc;
    $new->status = 1;
    $new->uploader = 'admin';
    $save = $new->save();

     if ($save) {
    
    $user = User::find($request->user_id);
        //$doc->move('assets/fileupload', $new_name);
Mail::to($user->email, $user->name)->send(new PlacementFileUploadMail($user->name,$request->placement_code,'admin'));
      return response()->json('success');
      }else{

        return response()->json('Error, Please Try Again.');
      } 
    



  }


}







public function delete(Request $request){


        if ($request->ajax()) {


            $new = PlacementFileUpload::find($request->id);


            if ($request->status == 'delete') {
            // \File::delete('assets/fileupload'.$new->file_name);
               $delete = $new->delete();

            if ($delete) {

            return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }
               
            }else if ($request->status == 'activate') {
               $new->status = 1;
               $save = $new->save();

            if ($save) {

            return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }
               
            }else{

               $new->status = 0;
               $save = $new->save();

            if ($save) {

            return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }

            }
            
            
            
        
            

        }
    }






public function assign(Request $request){
  if ($request->ajax()) {
  
      $check = CompanyAssign::where('user_id',$request->user_id)->where('placement_code',$request->placement_code)->where('placement_id',$request->placement_id)->count();


      if ($check > 0) {
        $update = CompanyAssign::where('user_id',$request->user_id)->where('placement_code',$request->placement_code)->where('placement_id',$request->placement_id)->update(['assigned_company_id'=>$request->company_id]);
        if ($update) {
          return response(1);
        }else{
          return response('Error, Try Again.');
        }
      }else{

        $create = new CompanyAssign;
        $create->user_id = $request->user_id;
        $create->placement_id = $request->placement_id;
        $create->assigned_company_id = $request->company_id;
        $create->placement_code = $request->placement_code;

         if ($create->save()) {
          return response(1);
        }else{
          return response('Error, Try Again.');
        }


      }



  }
}





   public function reject(Request $request){
    if ($request->ajax()) {
      
      $user = User::find($request->user);
      $update = Placement::find($request->id);
      $update->placement_status = 'rejected';

      if ($update->save()) {
      Mail::to($user->email, $user->name)->send(new PlacementRejectMail($user->name));   
        return response(1);
      }else{
        return response('Error, Try Again Later.');
      }
    }
   }













}
