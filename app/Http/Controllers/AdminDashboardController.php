<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\User;
use App\Consultation;
use App\Orders;
use App\Category;
use App\Placement;
use App\Calender;
use App\Badge;
use App\BrintVideo;
use App\AltVideoAccess;
use App\Admin;

class AdminDashboardController extends Controller
{
     public function __construct()
    {
        $this->middleware('admin');
    }



    public function index(){

    	$title = "Dashboard";

        //Orders::where('coupon_amount','')->update(['coupon_amount'=>'0']);
    	$users = User::count();
    	$consulted = Consultation::join('users', 'users.id','user_id')->select('*','users.created_at As time_created')->count();
    	$consultation = User::doesnthave('consult')->with('consulted')->count();
    	$orders = Orders::count();

    	$cat_one = Category::where('category_id',1)->withCount('cat_details')->get();
        $cat_two = Category::where('category_id',2)->withCount('cat_details')->get();
    	$cat_three = Category::where('category_id',3)->withCount('cat_details')->get();
    	$cat_four = Category::where('category_id',4)->withCount('cat_details')->get();
    	$placement = Placement::count();
    	$cohort = Calender::count();
    	$badge = Badge::count();
         $no_order_record_users = User::doesnthave('orders')->count();


        // $videos = BrintVideo::all();

        // foreach ($videos as $video) {
            
        //     $new = new AltVideoAccess;
        //     $new->b_a_a_user_id = 1;
        //     $new->b_a_a_p_id = $video->b_v_p_id;
        //     $new->b_a_a_b_v_id = $video->brint_video_id;
        //     $new->save();
        // }

    	return view('AdminPages.index')->with(['title' => $title, 'users'=>$users,'consulted'=>$consulted,'consultation'=>$consultation,'orders'=>$orders,'cat_one'=>$cat_one,'cat_two'=>$cat_two,'cat_three'=>$cat_three,'cat_four'=>$cat_four,'placement'=>$placement,'cohort'=>$cohort,'badge'=>$badge,'no_order_record_users'=>$no_order_record_users]);
    }





    public function passwordsettings(){

        $title = "Password Reset";
        return view('AdminPages.passwordsettings')->with(['title' => $title]);
    }


public function passwordupdate(Request $request){
    if ($request->ajax()) {

        if (auth()->guard('admin')->validate(['email' => auth()->guard('admin')->user()->email, 'password' => $request->old_password]))

{

        $update = Admin::find(auth()->guard('admin')->user()->id);
        $update->password = bcrypt($request->password);
        $save = $update->save();

        if ($save) {
         return response()->json('success');
        }else{
            return response()->json('Opps, please try again later.');

        }

     
          

                    }else{
    
    return response()->json('Incorrect Old Password');

                    }



    }
}







public function accountsettings(){

        $title = "Account Settings";
        return view('AdminPages.accountsettings')->with(['title' => $title]);
    }


    public function accountupdate(Request $request){
        if ($request->ajax()) {

                $update = Admin::find(auth()->guard('admin')->user()->id);
                $update->name = $request->name; 
                $update->email = $request->email;
                $update->phone_no = $request->phone_no;
                $save =  $update->save();


               if ($save) {

                return response()->json('success');
                
               }else{

                return response()->json('Error, Please Try Again.');

               }
        }
    }









}
