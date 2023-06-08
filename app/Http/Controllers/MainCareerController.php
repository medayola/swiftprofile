<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\JobCategory;
use App\JobCompany;
use App\JobPost;
use App\Packages;
use App\JobPostApply;

class MainCareerController extends Controller
{


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */

    public function jobSearch()
    {
        $title = "Job List";

        // return $jobs = JobPost::where('job_post_status', 'active')->with(['cat', 'com'])->get();
        $categories = JobCategory::where('category_status', 'active')->orderBy('category_name', 'ASC')->get();
        return view('CareerPages.list')->with(['title' => $title, 'categories' => $categories]);
    }



    public function jobSearchList(Request $request)
    {
        if ($request->ajax()) {


            $jobs = JobPost::where('job_post_status', 'active')->with(['cat', 'com'])->orderBy('job_post_id', 'DESC')->limit(50);
            if ($request->job_title != "") {
                $jobs = $jobs->where('job_title', 'LIKE', "%{$request->job_title}%");
            }

            if ($request->location != "") {
                $jobs = $jobs->where('location', 'LIKE', "%{$request->location}%");
            }

            if ($request->job_cat_id != "") {
                $jobs = $jobs->where('job_cat_id', $request->job_cat_id);
            }

            return response($jobs->get());

            /////
        }
    }







    public function jobDetails($title, $id)
    {

        $job = JobPost::find($id);
        $company = JobCompany::find($job->job_comp_id);
        $title = str_replace('-', ' ', $title);
        $related_jobs = JobPost::where('job_cat_id', $job->job_cat_id)->where('job_post_id', '!=', $id)->orWhere('job_comp_id', $job->job_comp_id)->limit(10)->orderBy('job_post_id', 'DESC')->with(['cat', 'com'])->get();

        $packages = Packages::where('p_cat_id', 1)->where('p_status', 'active')->get();

        $shareLink = \Share::page(url('/job-details/' . str_replace(' ', '-', $title) . '/' . $id), $title)->facebook()->telegram()->whatsapp()->linkedin()->twitter()->getRawLinks();

        // foreach ($shareLink as $link) {
        //     echo $link;
        // }





        return view('CareerPages.details')->with(['job' => $job, 'company' => $company, 'title' => $title, 'related_jobs' => $related_jobs, 'packages' => $packages, 'shareLink' => $shareLink]);
        ///////END////
    }




    public function jobApply(Request $request)
    {
        if ($request->ajax()) {

            $check = JobPostApply::where('user_id', auth()->guard()->user()->id)->where('job_id', $request->job_id)->where('cat_id', $request->cat_id)->where('com_id', $request->com_id)->count();

            if ($check == 1) {
                return response()->json(1);
            } else {

                $create = new JobPostApply;
                $create->user_id = auth()->guard()->user()->id;
                $create->job_id = $request->job_id;
                $create->cat_id = $request->cat_id;
                $create->com_id = $request->com_id;
                if ($create->save()) {
                    return response()->json(1);
                } else {
                    return response()->json("Error, Please Try Again Later. Thanks");
                }
            }


            /////
        }
    }




    //////
}