<?php

namespace App\Http\Controllers\Careers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Mail;
use App\JobCompany;
use App\JobCategory;
use Illuminate\Support\Facades\Storage;

class JobCompanyController extends Controller
{

    //Auth
    public function __construct()
    {
        $this->middleware('admin');
    }


    //Create

    public function create()
    {
        $title = "create";
        $categories = JobCategory::where('category_status', 'active')->get();
        return view('AdminPages.careers.company.create')->with(['title' => $title, 'categories' => $categories]);
        ////    
    }



    public function createPost(Request $request)
    {
        if ($request->ajax()) {

            $checkname = JobCompany::where('company_name', $request->company_name)->count();

            if ($checkname > 0) {
                return response()->json("Company Name Already Exist !");
            }


            if ($request->email != "") {
                $checkemail = JobCompany::where('email', $request->email)->count();
                if ($checkemail > 0) {
                    return response()->json("Company Email Already Exist !");
                }
            }


            if ($request->phone_no != "") {
                $checkphone_no = JobCompany::where('phone_no', $request->phone_no)->count();
                if ($checkphone_no > 0) {
                    return response()->json("Company Phone Number Already Exist !");
                }
            }


            $create = new JobCompany;
            $create->company_name = $request->company_name;
            if ($request->file('logo') != "") {

                $path = Storage::disk('s3')->put('SP_IMAGES', $request->file('logo'));
                $path = Storage::disk('s3')->url($path);
                $create->logo = $path;
            } else {
                $items = array("https://spbrintvideos.s3.eu-west-1.amazonaws.com/SP_IMAGES/01.png", "https://spbrintvideos.s3.eu-west-1.amazonaws.com/SP_IMAGES/02.png", "https://spbrintvideos.s3.eu-west-1.amazonaws.com/SP_IMAGES/03.png");

                $create->logo = $items[array_rand($items)];
            }

            $create->cat_id = $request->cat_id;
            $create->location = $request->location;
            if ($request->phone_no == "") {
                $create->phone_no = "";
            } else {
                $create->phone_no = $request->phone_no;
            }

            if ($request->website_url == "") {
                $create->website_url = "";
            } else {
                $create->website_url = $request->website_url;
            }

            if ($request->email == "") {
                $create->email = "";
            } else {
                $create->email = $request->email;
            }

            if ($request->facebook == "") {
                $create->facebook = "";
            } else {
                $create->facebook = $request->facebook;
            }


            if ($request->instagram == "") {
                $create->instagram = "";
            } else {
                $create->instagram = $request->instagram;
            }


            if ($request->linkedin == "") {
                $create->linkedin = "";
            } else {
                $create->linkedin = $request->linkedin;
            }


            if ($request->twitter == "") {
                $create->twitter = "";
            } else {
                $create->twitter = $request->twitter;
            }

            $create->company_status = "active";

            if ($create->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error: Please Try Again Later");
            }




            ///////
        }
    }





    public function view()
    {

        $title = "View";
        $records = JobCompany::orderBy('job_company_id', 'DESC')->with(['cat', 'jobs'])->get();
        return view('AdminPages.careers.company.view')->with(['title' => $title, 'records' => $records]);

        /////
    }



    public function edit($id)
    {

        $title = "Edit";

        $company = JobCompany::find($id);
        $categories = JobCategory::where('category_status', 'active')->get();
        return view('AdminPages.careers.company.edit')->with(['title' => $title, 'categories' => $categories, 'company' => $company]);



        ///
    }



    public function update(Request $request)
    {
        if ($request->ajax()) {

            $update = JobCompany::find($request->id);
            $checkname = JobCompany::where('company_name', $request->company_name)->where('job_company_id', '!=', $update->job_company_id)->count();

            if ($checkname > 0) {
                return response()->json("Company Name Already Exist !");
            }


            if ($request->email != "") {
                $checkemail = JobCompany::where('email', $request->email)->where('job_company_id', '!=', $update->job_company_id)->count();
                if ($checkemail > 0) {
                    return response()->json("Company Email Already Exist !");
                }
            }


            if ($request->phone_no != "") {
                $checkphone_no = JobCompany::where('phone_no', $request->phone_no)->where('job_company_id', '!=', $update->job_company_id)->count();
                if ($checkphone_no > 0) {
                    return response()->json("Company Phone Number Already Exist !");
                }
            }


            $update->company_name = $request->company_name;
            if ($request->file('logo') != "") {

                $path = Storage::disk('s3')->put('SP_IMAGES', $request->file('logo'));
                $path = Storage::disk('s3')->url($path);
                $update->logo = $path;
            } else {
                $update->logo = $update->logo;
            }

            $update->cat_id = $request->cat_id;
            $update->location = $request->location;
            if ($request->phone_no == "") {
                $update->phone_no = "";
            } else {
                $update->phone_no = $request->phone_no;
            }

            if ($request->website_url == "") {
                $update->website_url = "";
            } else {
                $update->website_url = $request->website_url;
            }

            if ($request->email == "") {
                $update->email = "";
            } else {
                $update->email = $request->email;
            }

            if ($request->facebook == "") {
                $update->facebook = "";
            } else {
                $update->facebook = $request->facebook;
            }


            if ($request->instagram == "") {
                $update->instagram = "";
            } else {
                $update->instagram = $request->instagram;
            }


            if ($request->linkedin == "") {
                $update->linkedin = "";
            } else {
                $update->linkedin = $request->linkedin;
            }


            if ($request->twitter == "") {
                $update->twitter = "";
            } else {
                $update->twitter = $request->twitter;
            }

            $update->company_status = $request->company_status;

            if ($update->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error: Please Try Again Later");
            }

            ///
        }
    }





    ///////End??????
}