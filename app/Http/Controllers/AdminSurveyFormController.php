<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use DB;
use App\User;
use App\BrintReg;
use App\SurveyForm;
use App\Calender;
use App\Packages;
use App\Orders;
use App\Mail\SurveyFormMail;

class AdminSurveyFormController extends Controller
{
	public function __construct()
	{
		$this->middleware('admin');
	}




	public function generate(Request $request)
	{

		if ($request->ajax()) {

			$cohorts = Calender::join('brint_reg', 'brint_reg.b_calender_id', 'calender_id')->join('orders', 'orders.order_unique_id', 'brint_reg.b_order_id')->join('users', 'users.id', 'order_user_id')->join('packages', 'b_p_id', 'package_id')->where('calender_id', $request->cohort_id)->get();

			if (count($cohorts) > 0) {

				foreach ($cohorts as $co) {

					$check = SurveyForm::where('cohort_id', $request->cohort_id)->where('week', $request->week)->where('user_id', $co->id)->count();

					if ($check > 0) {
						//
					} else {
						$link = $co->name . '' . $request->week . '' . $request->cohort_id . '' . $co->email;
						$new = new SurveyForm;
						$new->cohort_id = $request->cohort_id;
						$new->user_id = $co->id;
						$new->week = $request->week;
						$new->rate = '';
						$new->comment = '';
						$new->hear = '';
						$new->url_link = md5($link);
						$new->save();


						//Mail::to($co->email, $co->name)->send(new SurveyFormMail(md5($link),$co->p_name));

					}
				}

				return response(1);
			} else {

				return response('No User Found!!!!');
			}

			//return response($cohorts);

		}
	}






	public function view($id)
	{

		$title = "View";

		$surveys = SurveyForm::join('users', 'users.id', 'user_id')->where('cohort_id', $id)->get();

		$calender = '';
		$package = '';
		if (count($surveys) > 0) {
			foreach ($surveys as $key) {
				$cohort_id = $key->cohort_id;
			}

			$calender = Calender::find($cohort_id);
			$package = Packages::find($calender->c_p_id);
		} else {
			$calender = "NO RECORD FOUND";
			$package = "NO RECORD FOUND";
		}

		return view('AdminPages.viewsurveyrecord')->with(['title' => $title, 'surveys' => $surveys, 'calender' => $calender, 'package' => $package]);
	}





	public function sendlink(Request $request)
	{

		if ($request->ajax()) {

			$user = User::find($request->user);
			$package = Packages::find($request->package);

			Mail::to($user->email, $user->name)->send(new SurveyFormMail($request->link, $package->p_name));

			return response(1);
		}
	}
}