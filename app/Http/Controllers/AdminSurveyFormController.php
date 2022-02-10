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




public function generate(Request $request){

	if ($request->ajax()) {

		$cohorts = Calender::join('brint_reg', 'brint_reg.b_calender_id', 'calender_id')->join('orders','orders.order_unique_id', 'brint_reg.b_order_id')->join('users','users.id','order_user_id')->where('calender_id',$request->cohort_id)->get();

		if (count($cohorts) > 0) {
				
			foreach ($cohorts as $co) {
				
				$check = SurveyForm::where('cohort_id',$request->cohort_id)->where('week',$request->week)->where('user_id',$co->id)->count();

				if ($check > 0) {
				//
				}else{
					$link = $co->name.''.$request->week.''.$request->cohort_id.''.$co->email;
					$new = new SurveyForm;
					$new->cohort_id = $request->cohort_id;
					$new->user_id = $co->id;
					$new->week = $request->week;
					$new->rate = '';
					$new->comment = '';
					$new->hear = '';
					$new->url_link = md5($link);
					$new->save();
					

		Mail::to($co->email, $co->name)->send(new SurveyFormMail(md5($link)));

				}

			}

			return response(1);

		}else{

			return response('No User Found!!!!');
		}
		
		//return response($cohorts);

	}

}


















}
