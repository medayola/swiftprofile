<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Packages;
use DB;
use App\Calender;
use App\CalenderTime;
use App\BrintVideo;
use File;
use App\BrintAccess;
use App\User;
use App\Orders;
use App\Category;
use App\AltVideoAccess;
use App\PaymentSystem;
use App\OrderDetails;
use App\SingleAccess;
use App\BrintReg;
use App\BrintUpload;
use Mail;
use App\Mail\AdminUploadFileMail;
use App\VideoView;
use Storage;
use App\Mail\BrintRegMail;

class CohortController extends Controller
{
       public function __construct()
    {
        $this->middleware('admin');
    }


    public function index(){

    	$title = "Cohort Controller";

    	 $cohorts = Packages::join('calender','c_p_id','package_id')->groupBy('c_p_id')->with(['cohort','orderedby','total_videos'])->get();

    	 return view('AdminPages.cohort.index')->with(['title'=>$title,'cohorts'=>$cohorts]);


    }



    public function packageBreakdown($id){

    	$package = Packages::find($id);

	$title = $package->p_name." Breakdown";

	//return $cohorts = Packages::join('calender','c_p_id','package_id')->with(['cohort','orderedby','total_videos'])->where('c_p_id',$id)->get();

	 $calenders = Calender::join('packages', 'package_id','=','c_p_id')->orderBy('calender_id','DESC')->with('group')->where('package_id',$id)->with('videos')->get();
	 return view('AdminPages.cohort.packageBreakdown')->with(['title'=>$title,'calenders'=>$calenders,'package'=>$package]);


   }


}
