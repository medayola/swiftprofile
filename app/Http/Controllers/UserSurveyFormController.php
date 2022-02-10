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

class UserSurveyFormController extends Controller
{

    public function index($link){

    	$title = $link;

     $details = SurveyForm::join('calender','calender_id','cohort_id')->join('brint_reg', 'brint_reg.b_calender_id', 'calender_id')->join('orders','orders.order_unique_id', 'brint_reg.b_order_id')->join('users','users.id','order_user_id')->join('packages','b_p_id','package_id')->where('url_link',$link)->take(1)->get();

    	return view('surveyform.index')->with(['title'=>$title, 'details'=>$details]);

    }

    public function post(Request $request){

    	if ($request->ajax()) {
    		
    		$update = SurveyForm::find($request->id);
    		$update->rate = $request->rate;
    		$update->comment = $request->comment;
    		$update->hear = $request->hear;

    		if ($update->save()) {
    			return response(1);
    		}else{
    			return response('Error, Please Try Again Later.');

    		}
    	}
    }


}
