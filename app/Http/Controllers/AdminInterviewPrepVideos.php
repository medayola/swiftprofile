<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Packages;
use Storage;
use File;
use App\InterviewPrepVideos;
use App\Calender;
use App\InterviewPrepVideosCohortAccess;
use App\BrintReg;
use App\InterviewPrepVideosStudentCohortAccess;
use App\InterviewPrepvideosViews;


class AdminInterviewPrepVideos extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }




public function view(){

    $title = "InterviewPrep Videos | View";

  
    if (auth()->guard('admin')->user()->email == 'lasisisaheed5@gmail.com' OR auth()->guard('admin')->user()->email == 'sak@swiftprofile.com') {


        $interviewpreps = InterviewPrepVideos::orderBy('sort','ASC')->get();
       
       return view('AdminPages.interviewprepvideos.view')->with(['title'=>$title,'interviewpreps'=>$interviewpreps]);
    }



return redirect('/admin/dashboard')->with(['error'=> ' You do not have the right access to visit this page!.']);




}


public function create(){

    $title = "InterviewPrep Videos | Create";

    $packages = Packages::where('p_cat_id',1)->where('p_status','active')->get();

    if (auth()->guard('admin')->user()->email == 'lasisisaheed5@gmail.com' OR auth()->guard('admin')->user()->email == 'sak@swiftprofile.com') {
       
       return view('AdminPages.interviewprepvideos.create')->with(['title'=>$title,'packages'=>$packages]);
    }



return redirect('/admin/dashboard')->with(['error'=> ' You do not have the right access to visit this page!.']);




}





public function store(Request $request){
    if ($request->ajax()) {
        
$check = InterviewPrepVideos::where('title', $request->title)->count();

            if ($check > 0) {
            
                return response()->json('Opps, Title already exists!');

            }




////////////////

$path = Storage::disk('s3')->put('images', $request->file('cover'));
            $path = Storage::disk('s3')->url($path);

/////////////


 $create = new InterviewPrepVideos;
 $create->title = $request->title;
 $create->status = "ACTIVE";       
 $create->package_id = $request->package_id;
 $create->cover = $path;
 $create->video_link = $request->video_link;
 $create->sort = $request->sort;
 $create->created_by = auth()->guard('admin')->user()->id;
 if ($create->save()) {
            

                    return response()->json(1);
                } else {
                    return response()->json("Error, Please Try Again");
                }







    }
}






public function edit($id){

    $title = "InterviewPrep Videos | Edit";

    $id = base64_decode($id);
    $packages = Packages::where('p_cat_id',1)->where('p_status','active')->get();


    $prep = InterviewPrepVideos::find($id);

    if (auth()->guard('admin')->user()->email == 'lasisisaheed5@gmail.com' OR auth()->guard('admin')->user()->email == 'sak@swiftprofile.com') {
       
       return view('AdminPages.interviewprepvideos.edit')->with(['title'=>$title,'packages'=>$packages,'prep'=>$prep]);
    }



return redirect('/admin/dashboard')->with(['error'=> ' You do not have the right access to visit this page!.']);




}




public function update(Request $request){
    if ($request->ajax()) {
        

    $update = InterviewPrepVideos::find($request->id);


    if ($request->cover != '') {
        $path = Storage::disk('s3')->put('images', $request->file('cover'));
            $path = Storage::disk('s3')->url($path);

            $update->cover = $path;
    }



    $update->title = $request->title;
 $update->status = $request->prep_status;       
 $update->package_id = $request->package_id;
 $update->video_link = $request->video_link;
 $update->sort = $request->sort;
 $update->created_by = auth()->guard('admin')->user()->id;
 if ($update->save()) {
            

                    return response()->json(1);
                } else {
                    return response()->json("Error, Please Try Again");
                }



        //////
    }
}





public function cohortAccess($id){

    $title = "InterviewPrep Videos | cohortAccess";

    $id = base64_decode($id);
  
    $prep = InterviewPrepVideos::find($id);

    $cohorts = Calender::orderBy('calender_id','DESC')->where('c_p_id',$prep->package_id)->where('status','!=','inactive')->with(['prep_access' => function ($query) use ($id){
    $query->where('prep_video_id', $id);
}])->get();

    if (auth()->guard('admin')->user()->email == 'lasisisaheed5@gmail.com' OR auth()->guard('admin')->user()->email == 'sak@swiftprofile.com') {
       
       return view('AdminPages.interviewprepvideos.cohorts')->with(['title'=>$title,'prep'=>$prep,'cohorts'=>$cohorts]);
    }



return redirect('/admin/dashboard')->with(['error'=> ' You do not have the right access to visit this page!.']);

}



public function cohortAccessAction(Request $request){
    if ($request->ajax()) {
        


        if ($request->type == "Grant") {
            
            $create = new InterviewPrepVideosCohortAccess;
            $create->prep_video_id = $request->prep_video_id;
            $create->package_id = $request->package_id;
            $create->cohort_id = $request->cohort_id;
            $create->granted_by = $request->granted_by;
             $create->granted_by = auth()->guard('admin')->user()->id;

            if ($create->save()) {
            

                    return response()->json(['status'=>1, 'message'=>'Granted Successfully!']);
                } else {
                    return response()->json(['status'=> 0, 'message'=>"Error, Please Try Again"]);
                }

        }else{

            $delete = InterviewPrepVideosCohortAccess::where('prep_video_id',$request->prep_video_id)->where('package_id', $package_id)->where('cohort_id',$request->cohort_id)->delete();

            if ($delete) {
    
                    return response()->json(['status'=>1, 'message'=>'Revoked Successfully!']);
                } else {
                    return response()->json(['status'=> 0, 'message'=>"Error, Please Try Again"]);
                }

        }






        //
    }
}




public function studentCohortAccess($id,$cohort_id){


    $title = "InterviewPrep Videos | studentCohortAccess";

    $id = base64_decode($id);
     $cohort_id = base64_decode($cohort_id);
  

    $prep = InterviewPrepVideos::find($id);
    $cohort = Calender::find($cohort_id);
     $students = BrintReg::where('b_calender_id',$cohort_id)->with(['prep_access' => function ($query) use ($id){
    $query->where('prep_video_id', $id);
}])->get();

    if (auth()->guard('admin')->user()->email == 'lasisisaheed5@gmail.com' OR auth()->guard('admin')->user()->email == 'sak@swiftprofile.com') {
       
       return view('AdminPages.interviewprepvideos.students')->with(['title'=>$title,'prep'=>$prep,'cohort'=>$cohort,'students'=>$students]);
    }



return redirect('/admin/dashboard')->with(['error'=> ' You do not have the right access to visit this page!.']);



}






public function studentCohortAccessAction(Request $request){
    if ($request->ajax()) {
        


        if ($request->type == "Revoke") {
            
            $create = new InterviewPrepVideosStudentCohortAccess;
            $create->user_id = $request->user_id;
            $create->brint_reg_id = $request->brint_reg_id;
            $create->prep_video_id = $request->prep_video_id;
            $create->package_id = $request->package_id;
            $create->cohort_id = $request->cohort_id;
            $create->granted_by = $request->granted_by;
            $create->granted_by = auth()->guard('admin')->user()->id;

            if ($create->save()) {
            

                    return response()->json(['status'=>1, 'message'=>'Granted Successfully!']);
                } else {
                    return response()->json(['status'=> 0, 'message'=>"Error, Please Try Again"]);
                }

        }else{

            $delete = InterviewPrepVideosStudentCohortAccess::where('prep_video_id',$request->prep_video_id)->where('package_id', $request->package_id)->where('cohort_id',$request->cohort_id)->where('brint_reg_id',$request->brint_reg_id)->where('user_id', $request->user_id)->delete();

            if ($delete) {
    
                    return response()->json(['status'=>1, 'message'=>'Revoked Successfully!']);
                } else {
                    return response()->json(['status'=> 0, 'message'=>"Error, Please Try Again"]);
                }

        }






        //
    }
}




public function views($prep_id){


    $title = "InterviewPrep Videos | Views";

    $prep_id = base64_decode($prep_id);
    $views = InterviewPrepvideosViews::orderBy('id','DESC')->where('prep_video_id',$prep_id)->get();


    $prep = InterviewPrepVideos::find($prep_id);

    if (auth()->guard('admin')->user()->email == 'lasisisaheed5@gmail.com' OR auth()->guard('admin')->user()->email == 'sak@swiftprofile.com') {
       
       return view('AdminPages.interviewprepvideos.views')->with(['title'=>$title,'views'=>$views,'prep'=>$prep]);
    }



return redirect('/admin/dashboard')->with(['error'=> ' You do not have the right access to visit this page!.']);




}






    //
}
