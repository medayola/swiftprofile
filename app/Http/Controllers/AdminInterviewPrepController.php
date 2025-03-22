<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Packages;
use App\InterviewPrepCourse;
use App\Calender;
use App\InterviewPrepCohortAccess;

class AdminInterviewPrepController extends Controller
{

    public function __construct()
    {
        $this->middleware('admin');
    }



    public function index()
    {
        $title = "Interview Prep";
        $interviewpreps = InterviewPrepCourse::all();
        return view('AdminPages.interviewprep.index')->with(['title' => $title, 'interviewpreps' => $interviewpreps]);
    }

    public function addACourse()
    {

        $title = "Interview Prep | Add a course";

        $packages = Packages::doesntHave('interviewprep')->orderBy('p_name', 'ASC')->where('p_cat_id', 1)->get();
        return view('AdminPages.interviewprep.addACourse')->with(['title' => $title, 'packages' => $packages]);
    }



    public function addACoursePost(Request $request)
    {
        if ($request->ajax()) {


            $check = InterviewPrepCourse::where('package_id', $request->package_id)->count();

            if ($check) {
                return response()->json('Added Already!');
            }

            $create = new InterviewPrepCourse;
            $create->package_id = $request->package_id;
            $create->status = "ACTIVE";
            $create->created_by = auth()->guard('admin')->user()->id;

            if ($create->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }


            //
        }
    }



    public function cohortAccess($id)
    {
        $title = "Interview Prep | Cohort Access";

        $id = base64_decode($id);

        $calenders = Calender::orderBy('calender_id', 'DESC')->where('c_p_id', $id)->get();
        $package = Packages::find($id);

        return view('AdminPages.interviewprep.cohortaccess.index')->with(['title' => $title, 'calenders' => $calenders, 'package' => $package]);
    }




    public function cohortAccessAction(Request $request)
    {
        if ($request->ajax()) {

            if ($request->value == 'GRANTED') {

                $create = new InterviewPrepCohortAccess;
                $create->package_id = $request->package_id;
                $create->calender_id = $request->calender_id;
                $create->interviewprep_course_id = $request->prep;
                $create->created_by = auth()->guard('admin')->user()->id;
                if ($create->save()) {
                    return response()->json(1);
                } else {
                    return response()->json("Error, Please Try Again");
                }
            } else {

                $delete = InterviewPrepCohortAccess::where('calender_id', $request->calender_id)->delete();
                if ($delete) {
                    return response()->json(1);
                } else {
                    return response()->json("Error, Please Try Again");
                }
            }


            //
        }
    }




    //
}
