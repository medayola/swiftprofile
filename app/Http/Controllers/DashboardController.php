<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use DB;
use File;
use Mail;
use App\Mail\UserWelcomeMail;
use App\Category;
use App\Packages;
use App\Cart;
use Session;
use Stripe;
use App\Coupon;
use App\Orders;
use App\OrderDetails;
use App\Transactions;
use App\Admin;
use App\User;
use App\ReferralBonus;
use App\Mail\OrderMail;
use App\Icons;
use App\PaymentSystem;
use App\BrintVideo;
use App\VideoView;
use App\Ads;
use App\BrintReg;
use App\AwsAvatar;
use App\InterviewPrepVideosStudentCohortAccess;
use App\InterviewPrepVideosCohortAccess;
use App\InterviewPrepVideos;
use App\Calender;
use App\InterviewPrepvideosViews;

//use App\Mail\PlacementMail;

class DashboardController extends Controller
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
  public function index()
  {

    $title = "Dashboard";

    $total_count = count(User::all());

    if (strlen($total_count) == 1) {
      $total_count_new = '000' . $total_count;
    } elseif (strlen($total_count) == 2) {
      $total_count_new = '00' . $total_count;
    } elseif (strlen($total_count) == 3) {
      $total_count_new = '0' . $total_count;
    } else {
      $total_count_new = $total_count;
    }

    $referral = 'SR' . '' . auth()->user()->id . '' . $total_count_new;

    if (auth()->user()->referral_link == '') {
      $user = User::find(auth()->user()->id);
      $user->referral_link = $referral;
      $user->wallet = 0;
      $user->icon = 'https://spbrintvideos.s3.eu-west-1.amazonaws.com/Avatars/noimage.jpg';
      $user->save();
    } else {
    }


    if (auth()->user()->account_status == 'inactive' and auth()->user()->sent_number == 0) {

      Mail::to(auth()->user()->email, auth()->user()->email)->send(new UserWelcomeMail(auth()->user()->email, auth()->user()->id, auth()->user()->verification_code, 'reg_page', 'first'));

      $user = User::find(auth()->user()->id);
      $user->sent_number = 1;
      $user->save();
    } else if (auth()->user()->account_status == 'inactive' and auth()->user()->sent_number > 0) {


      Mail::to(auth()->user()->email, auth()->user()->email)->send(new UserWelcomeMail(auth()->user()->email, auth()->user()->id, auth()->user()->verification_code, 'reg_page', 'more'));
    } else {
    }

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;
    }



    $referred = User::where('referred_by', auth()->user()->id)->count();
    $orders = Orders::where('order_user_id', auth()->user()->id)->count();
    $coupon = Coupon::where('user_id', auth()->user()->id)->count();
    $av_coup = Coupon::where('user_id', auth()->user()->id)->where('usage', 'active')->count();
    $ads = Ads::all();
    $ads_one = Ads::orderBy('ads_id', 'ASC')->take(1)->get();

    $debt = Orders::orderBy('order_id', 'DESC')->where('order_user_id', auth()->user()->id)->where('payment_status','!=','full')->count();


    return view('pages.index')->with(['title' => $title, 'referred' => $referred, 'coupon' => $coupon, 'orders' => $orders, 'symbol' => $symbol, 'code' => $code, 'rate' => $rate, 'av_coup' => $av_coup, 'ads' => $ads, 'ads_one' => $ads_one, 'debt'=>$debt]);
  }




  public function passwordreset()
  {

    $title = "Password Reset";

    return view('pages.passwordreset')->with('title', $title);
  }





  public function resetpassword(Request $request)
  {

    if ($request->ajax()) {




      if (Auth::validate(['email' => auth()->user()->email, 'password' => $request->old_password])) {

        $update = User::find(auth()->user()->id);
        $update->password = bcrypt($request->password);
        $save = $update->save();

        if ($save) {
          return response()->json('success');
        } else {
          return response()->json('Opps, please try again later.');
        }
      } else {

        return response()->json('Incorrect Old Password');
      }
    }
  }



  public function verify($code, $id)
  {


    $user = User::find(auth()->user()->id);
    $user->account_status = 'active';
    $user->save();

    return redirect('/user/dashboard')->with('success', 'Congratulation, Your account has been verified.');
  }






  public function profilesettings()
  {

    $title = "Profile Settings";

    return view('pages.profilesettings')->with('title', $title);
  }




  public function updateprofile(Request $request)
  {

    if ($request->ajax()) {


      $user = User::find(auth()->user()->id);
      $user->name = $request->name;

      if ($request->email != $user->email) {

        $user->email = $request->email;
        $user->account_status = 'inactive';

      } else if ($request->name == '') {
        return response()->json('Name field is required!');
      } else if ($request->email == '') {
        return response()->json('Email field is required!');
      } else if ($request->phone_no == '') {
        return response()->json('Phone Number field is required!');
      } else if ($request->country_name == '') {
        return response()->json('Country field is required!');
      } else if (strpos($request->name, '.') !== false) {
        return response()->json('You cannot use the sign .');
      } else if (strpos($request->name, 'http') !== false) {
        return response()->json('You cannot use http in your name');
      } else if (strpos($request->name, 'https') !== false) {
        return response()->json('You cannot use https in your name');
      } else if (strpos($request->name, '@') !== false) {
        return response()->json('You cannot use @ in your name');
      } else if (strpos($request->name, '.ru') !== false) {
        return response()->json('You cannot use .ru in your name');
      } else if (strpos($request->email, '.ru') !== false) {
        return response()->json('You cannot use .ru in your email');
      } else if (strpos($request->email, 'http') !== false) {
        return response()->json('You cannot use http in your email');
      } else if (strpos($request->phone_no, 'http') !== false) {
        return response()->json('You cannot use http in your phone');
      } else if (strpos($request->phone_no, '.') !== false) {
        return response()->json('You cannot use . in your phone');
      } else if (strpos($request->country_name, '.') !== false) {
        return response()->json('You cannot use . in your country');
      } else if (strpos($request->country_name, 'http') !== false) {
        return response()->json('You cannot use http in your country');
      } else if ($request->phone_no != true) {
        return response()->json('Phone number must be integer !');
      } else {
      }

      $user->phone_no = $request->phone_no;
      $user->country_name = $request->country_name;

      if ($request->other_names != '') {
        $user->other_names = $request->other_names;
      }


      if ($request->city != '') {
        $user->city = $request->city;
      }


      if ($request->bio != '') {
        $user->bio = $request->bio;
      }

      if ($request->portfolio != '') {
        $user->portfolio = $request->portfolio;
      }

      if ($request->linkedin != '') {
        $user->linkedin = $request->linkedin;
      }

      if ($request->twitter != '') {
        $user->twitter = $request->twitter;
      }

      if ($request->instagram != '') {
        $user->instagram = $request->instagram;
      }

      $save = $user->save();


      if ($save) {

        return response()->json('success');
      } else {

        return response()->json('Error, Please Try Again.');
      }
    }
  }





  public function profile()
  {

    $title = "Profile";


    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;
    }


    $coupon = Coupon::join('orders', 'coupon.code', '=', 'orders.coupon')->where('user_id', auth()->user()->id)->select('*', 'orders.created_at As time_created')->get();

    $referral = ReferralBonus::join('users', 'users.id', '=', 'referral_bonus.referral')->where('referral_bonus.referred_by', auth()->user()->id)->select('*', 'referral_bonus.created_at As time_created')->get();

    $icons = AwsAvatar::where('url', '!=', auth()->user()->icon)->get();

    return view('pages.profile')->with('title', $title)->with('coupon', $coupon)->with('referral', $referral)->with('icons', $icons)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);
  }






  public function changeavatar(Request $request)
  {


    if ($request->ajax()) {


      $update = User::find(auth()->user()->id);

      $update->icon = $request->icon;
      $save = $update->save();

      if ($save) {

        return response()->json('success');
      } else {

        return response()->json('Error, Try Later');
      }
    }
  }





  public function mybrintvideos()
  {

    $title = "My Brint Video";

    // $videos = BrintVideo::join('alt_video_access', 'brint_video_id','=','b_a_a_b_v_id')->join('packages', 'package_id','=','b_a_a_p_id')->join('category', 'category_id','=','p_cat_id')->where('b_a_a_user_id',auth()->user()->id)->groupBy('brint_video_id')->orderBy('brint_videos.video_name','ASC')->get();



    $count_videos = BrintVideo::count();

    $alt_group = BrintVideo::join('alt_video_access', 'brint_video_id', '=', 'b_a_a_b_v_id')->join('packages', 'package_id', '=', 'b_a_a_p_id')->join('category', 'category_id', '=', 'p_cat_id')->join('calender', 'calender.calender_id', 'b_v_calender_id')->where('b_a_a_user_id', auth()->user()->id)->orderBy('brint_videos.video_name', 'ASC')->groupBy('calender_id')->select('calender_id', 'batch_name', 'package_id', 'p_name', 'p_icon', DB::raw('count(brint_video_id) As total_count'))->get();

    $reg_group = Orders::where('order_user_id', auth()->user()->id)->join('brint_reg', 'b_order_id', 'order_unique_id')->join('calender', 'calender_id', 'b_calender_id')->join('brint_videos', 'b_v_calender_id', 'calender_id')->join('packages', 'package_id', '=', 'c_p_id')->join('category', 'category_id', '=', 'p_cat_id')->orderBy('brint_reg_id', 'ASC')->groupBy('calender_id')->select('calender_id', 'batch_name', 'package_id', 'p_name', 'p_icon', DB::raw('count(brint_video_id) As total_count'))->get();

    return view('pages.mybrintvideos')->with(['title' => $title, 'count_videos' => $count_videos, 'alt_group' => $alt_group, 'reg_group' => $reg_group]);
  }



  public function BrintbrintVideos($id, $calender_id)
  {

    $title = "My Brint Video";

    $count_videos = BrintVideo::count();


     $preps = InterviewPrepVideosCohortAccess::where('cohort_id', $calender_id)
    ->whereHas('preps', function ($query) {
        $query->where('status', 'ACTIVE');
    })
    ->count();

    $regs = Orders::where('order_user_id', auth()->user()->id)->join('brint_reg', 'b_order_id', 'order_unique_id')->join('calender', 'calender_id', 'b_calender_id')->join('brint_videos', 'b_v_calender_id', 'calender_id')->join('packages', 'package_id', '=', 'c_p_id')->join('category', 'category_id', '=', 'p_cat_id')->orderBy('brint_videos.by_text', 'ASC')->groupBy('brint_video_id')->where('package_id', $id)->where('calender_id', $calender_id)->get();

    return view('pages.BrintbrintVideos')->with(['regs' => $regs, 'title' => $title, 'count_videos' => $count_videos,'calender_id'=>$calender_id,'preps'=>$preps]);
  }



public function interviewPrepVideos($cohort_id){

  $cohort_id = base64_decode($cohort_id);

  $cohort = Calender::find($cohort_id);

  $title = $cohort->package->p_name." | Interview Prep Videos";


   $preps = InterviewPrepVideosCohortAccess::where('cohort_id', $cohort_id)
    ->whereHas('preps', function ($query) {
        $query->where('status', 'ACTIVE');
    })
    ->with(['preps' => function ($query) {
        $query->where('status', 'ACTIVE')->with(['user_access' => function ($query) {
        $query->where('user_id', auth()->user()->id);
    }]);
    }])
    ->get();

     $preps = $preps->sortBy(function ($item) {
    return optional($item->preps)->sort;
})->values();
  
    $count_videos = BrintVideo::count();
return view('pages.interviewprepvideos.list')->with(['title'=>$title,'cohort'=>$cohort,'count_videos'=>$count_videos,'preps'=>$preps]);
  

}





public function interviewPrepVideosWatch($prep_video_id, $cohort_id){


  $prep_video_id = base64_decode($prep_video_id);
  $cohort_id = base64_decode($cohort_id);


  $create = new InterviewPrepvideosViews;
  $create->user_id = auth()->user()->id;
  $create->prep_video_id = $prep_video_id;
  $create->cohort_id = $cohort_id;
  $create->save();


  $interviewprep = InterviewPrepVideosCohortAccess::where('cohort_id', $cohort_id)->where('prep_video_id',$prep_video_id)
    ->whereHas('preps', function ($query) {
        $query->where('status', 'ACTIVE');
    })
    ->with(['preps' => function ($query) {
        $query->where('status', 'ACTIVE')->with(['user_access' => function ($query) {
        $query->where('user_id', auth()->user()->id);
    }]);
    }])
    ->first();


     $title = $interviewprep->preps->package->p_name." | Interview Prep Videos";

    return view('pages.interviewprepvideos.watchprep')->with(['title'=>$title,'interviewprep'=>$interviewprep]);
}







  public function AltbrintVideos($id, $calender_id)
  {

    $title = "My Brint Video";

    $count_videos = BrintVideo::count();

    $videos = BrintVideo::join('alt_video_access', 'brint_video_id', '=', 'b_a_a_b_v_id')->join('packages', 'package_id', '=', 'b_a_a_p_id')->join('category', 'category_id', '=', 'p_cat_id')->join('calender', 'calender.calender_id', 'b_v_calender_id')->where('b_a_a_user_id', auth()->user()->id)->groupBy('brint_video_id')->orderBy('brint_videos.by_text', 'ASC')->where('package_id', $id)->where('calender_id', $calender_id)->get();

    return view('pages.AltbrintVideos')->with(['videos' => $videos, 'title' => $title, 'count_videos' => $count_videos]);
  }





  public function watch($name, $video_id)
  {

    $title = $name;

    $view = new VideoView;
    $view->user_id = auth()->user()->id;
    $view->video_id = $video_id;
    $view->save();

    $videos = BrintVideo::join('alt_video_access', 'b_v_p_id', '=', 'b_a_a_p_id')->join('packages', 'package_id', '=', 'b_a_a_p_id')->join('category', 'category_id', '=', 'p_cat_id')->where('b_a_a_user_id', auth()->user()->id)->groupBy('brint_video_id')->where('brint_video_id', $video_id)->get();
    return view('pages.watch')->with(['videos' => $videos, 'title' => $title, 'name' => $name]);
  }



  public function mycoupons()
  {

    $title = "My Coupons";
    $coupons = Coupon::where('user_id', auth()->user()->id)->where('usage', 'active')->get();

    return view('pages.mycoupons')->with(['coupons' => $coupons, 'title' => $title]);
  }






public function packageLogin($name){

return redirect('/package/'.$name)->with(['success'=> 'You can now apply']);

}







  //
}