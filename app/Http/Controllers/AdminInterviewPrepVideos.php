<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Packages;
use Storage;
use File;
use App\InterviewPrepVideos;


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









    //
}
