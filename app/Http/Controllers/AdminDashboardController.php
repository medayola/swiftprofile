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


        // $videos = BrintVideo::all();

        // foreach ($videos as $video) {
            
        //     $new = new AltVideoAccess;
        //     $new->b_a_a_user_id = 205;
        //     $new->b_a_a_p_id = $video->b_v_p_id;
        //     $new->b_a_a_b_v_id = $video->brint_video_id;
        //     $new->save();
        // }

    	return view('AdminPages.index')->with(['title' => $title, 'users'=>$users,'consulted'=>$consulted,'consultation'=>$consultation,'orders'=>$orders,'cat_one'=>$cat_one,'cat_two'=>$cat_two,'cat_three'=>$cat_three,'cat_four'=>$cat_four,'placement'=>$placement,'cohort'=>$cohort,'badge'=>$badge]);
    }




















}
