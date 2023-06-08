<?php

namespace App\Http\Controllers\Careers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use App\JobCategory;
use App\JobCompany;
use App\JobPost;
use App\JobPostApply;

class JobPostController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function create()
    {

        $title = "Title";
        $categories = JobCategory::where('category_status', 'active')->get();
        $companies = JobCompany::where('company_status', 'active')->get();
        return view('AdminPages.careers.post.create')->with(['title' => $title, 'categories' => $categories, 'companies' => $companies]);


        ////////End/////
    }


    public function createPost(Request $request)
    {
        if ($request->ajax()) {


            $create = new JobPost;
            $create->job_cat_id = $request->job_cat_id;
            $create->job_comp_id = $request->job_comp_id;
            $create->job_title = $request->job_title;
            $create->details = $request->details;

            if ($request->vacancy == "") {
                $create->vacancy = "";
            } else {
                $create->vacancy = $request->vacancy;
            }

            $create->job_type = $request->job_type;
            $create->location = $request->location;
            if ($request->due_date == "") {
                $create->due_date = "";
            } else {
                $create->due_date = $request->due_date;
            }
            if ($request->salary == "") {
                $create->salary = "";
            } else {
                $create->salary = $request->salary;
            }

            if ($request->gender == "") {
                $create->gender = "";
            } else {
                $create->gender = $request->gender;
            }

            if ($request->Exp == "") {
                $create->Exp = "";
            } else {
                $create->Exp = $request->Exp;
            }

            $create->job_post_status = "active";
            $create->job_link = $request->job_link;
            $create->admin_id = auth()->guard('admin')->user()->id;

            if ($create->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again Later");
            }


            ////
        }

        ////END///
    }






    public function view()
    {

        $title = "View";

        $records = JobPost::orderBy('job_post_id', 'DESC')->with(['cat', 'com', 'admin'])->get();
        return view("AdminPages.careers.post.view")->with(["title" => $title, "records" => $records]);


        /////
    }





    public function edit($id)
    {

        $title = "Edit";

        $record = JobPost::find($id);
        $categories = JobCategory::where('category_status', 'active')->get();
        $companies = JobCompany::where('company_status', 'active')->get();
        return view("AdminPages.careers.post.edit")->with(["title" => $title, "record" => $record, 'categories' => $categories, 'companies' => $companies]);
        //////
    }









    public function update(Request $request)
    {
        if ($request->ajax()) {


            $update = JobPost::find($request->id);
            $update->job_cat_id = $request->job_cat_id;
            $update->job_comp_id = $request->job_comp_id;
            $update->job_title = $request->job_title;
            $update->details = $request->details;

            if ($request->vacancy == "") {
                $update->vacancy = $update->vacancy;
            } else {
                $update->vacancy = $request->vacancy;
            }

            $update->job_type = $request->job_type;
            $update->location = $request->location;

            if ($request->due_date == "") {
                $update->due_date = $update->due_date;
            } else {
                $update->due_date = $request->due_date;
            }
            if ($request->salary == "") {
                $update->salary = $update->salary;
            } else {
                $update->salary = $request->salary;
            }

            if ($request->gender == "") {
                $update->gender = $update->gender;
            } else {
                $update->gender = $request->gender;
            }

            if ($request->Exp == "") {
                $update->Exp = $update->Exp;
            } else {
                $update->Exp = $request->Exp;
            }

            $update->job_post_status = $request->job_post_status;
            $update->job_link = $request->job_link;

            $update->admin_id = auth()->guard('admin')->user()->id;

            if ($update->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again Later");
            }


            ////
        }

        ////END///
    }




    public function clicks(Request $request)
    {

        $title = "Job Post Clicks";
        $id = $request->query('id');

        $records = "";

        if ($id != "") {
            $records = JobPostApply::orderBy('job_post_apply_id', 'DESC')->with(['job', 'cat', 'com', 'user', 'records'])->where('job_id', $id)->get();
        } else {
            $records = JobPostApply::orderBy('job_post_apply_id', 'DESC')->with(['job', 'cat', 'com', 'user', 'records'])->get();
        }

        return view('AdminPages.careers.post.clicks')->with(['title' => $title, 'records' => $records]);

        ///////
    }







    //////END////////
}