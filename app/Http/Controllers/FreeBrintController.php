<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use DB;
use App\FreeBrint;
use App\Packages;
use App\Calender;

class FreeBrintController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }





public function index(){

    $title = "Free Registrations";

    $packages = Packages::has('freeRegs')->orderBy('p_name', 'ASC')->where('p_status', 'active')->where('p_cat_id',1)->get();

    return view('AdminPages.freebrints.index')->with(['title'=>$title,'packages'=>$packages]);
}





public function packageBreakdown($id){

    $title = "FreeBrints | Package | Breakdown";

    $id = base64_decode($id);

    $calenders = Calender::has('freeRegs')->where('status', 'active')->where('c_p_id',$id)->get();
    $package = Packages::find($id);

    return view('AdminPages.freebrints.packageBreakdown')->with(['title'=>$title,'calenders'=>$calenders,'package'=>$package]);

}




public function cohortBreakdown($id){

    $title = "FreeBrints | Cohort | Breakdown";

    $id = base64_decode($id);

    $calender = Calender::find($id);
    $regs = FreeBrint::where('calender_id',$id)->get();

    return view('AdminPages.freebrints.cohortBreakdown')->with(['title'=>$title,'calender'=>$calender,'regs'=>$regs]);

}




public function list(Request $request){

    
    $regs = FreeBrint::where('calender_id',$request->calender_id)->with(['user'])->get();

    return response($regs);

}












    //
}
