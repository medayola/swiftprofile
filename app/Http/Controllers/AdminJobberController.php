<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Jobber;
use App\Logs;
use App\Orders;
use App\Admin;
use App\Packages;
use App\Calender;
use App\User;

class AdminJobberController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }


    public function index()
    {

        $title = "Jobbers";

        $records = Jobber::orderBy('jobber_id', 'DESC')->with(['user', 'cohort', 'package', 'order'])->get();

        return view('AdminPages.jobber.index')->with(['title' => $title, 'records' => $records]);
    }


    public function upload(Request $request)
    {
        if ($request->ajax()) {

            $check = Jobber::where('user_id', $request->jobber_user_id)->where('cohort_id', $request->jobber_cohort_id)->where('order_id', $request->jobber_order_id)->count();

            if ($check > 0) {
                return response(1);
            } else {
                $create = new Jobber;
                $create->user_id = $request->jobber_user_id;
                $create->order_id = $request->jobber_order_id;
                $create->cohort_id = $request->jobber_cohort_id;
                $create->package_id = $request->jobber_package_id;

                if ($request->jobber_comment == '') {
                    $create->comment = '';
                } else {
                    $create->comment = $request->jobber_comment;
                }

                if ($create->save()) {
                    $user = User::find($request->jobber_user_id);
                    $package = Packages::find($request->jobber_package_id);
                    $cohort = Calender::find($request->jobber_cohort_id);
                    $logs = auth()->guard('admin')->user()->name . ' updated ' . $user->name . ' a student of ' . $package->p_name . ' - ' . $cohort->batch_name . ' Job status to success on ' . date('Y-m-d H:i');

                    $log = new Logs;
                    $log->user_id = auth()->guard('admin')->user()->id;
                    $log->title = "Student Job Status";
                    $log->log = $logs;
                    $log->save();

                    return response(1);
                } else {
                    return response("Error, Please Try Again");
                }
            }
        }
    }


    public function delete(Request $request)
    {
        if ($request->ajax()) {

            $check = Jobber::where('user_id', $request->id)->where('cohort_id', $request->cohorts)->where('order_id', $request->order)->count();

            if ($check > 0) {

                Jobber::where('user_id', $request->id)->where('cohort_id', $request->cohorts)->where('order_id', $request->order)->delete();

                $user = User::find($request->id);
                $package = Packages::find($request->package);
                $cohort = Calender::find($request->cohorts);
                $logs = auth()->guard('admin')->user()->name . ' updated ' . $user->name . ' a student of ' . $package->p_name . ' - ' . $cohort->batch_name . ' Job status to NO JOB on ' . date('Y-m-d H:i');


                $log = new Logs;
                $log->user_id = auth()->guard('admin')->user()->id;
                $log->title = "Student Job Status";
                $log->log = $logs;
                $log->save();

                return response(1);
            } else {
                return response(1);
            }
        }
    }
}