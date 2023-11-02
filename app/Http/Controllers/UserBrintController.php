<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Category;
use App\Packages;
use App\Cart;
use Session;
use Stripe;
use App\Coupon;
use App\Orders;
use App\OrderDetails;
use App\Transactions;
use Mail;
use App\Admin;
use App\User;
use App\ReferralBonus;
use App\Mail\OrderMail;
use App\Mail\BalanceMail;
use DB;
use App\FileUpload;
use File;
use App\AdminUploadFile;
use App\Mail\FileUploadMail;
use App\PaymentSystem;
use App\CourseOverview;
use App\BrintReg;
use App\Calender;
use App\CalenderTime;
use App\Mail\BrintRegMail;
use App\BrintUpload;
use App\BrintVideo;
use App\SingleAccess;
use App\VideoView;
use App\Badge;

class UserBrintController extends Controller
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




  public function brint_v2($package_id, $category_id, $order_id)
  {

    $title = "brint v2";

    $orders = Orders::where('order_unique_id', $order_id)->where('order_user_id', auth()->user()->id)->get();


    foreach ($orders as $key) {
      $id = $key->order_id;
    }

    $details = OrderDetails::join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->where('detail_p_id', $package_id)->where('detail_order_id', $order_id)->get();

    $order = Orders::find($id);

    $uploaded_files = BrintUpload::orderBy('brint_upload_id', 'DESC')->where('p_id', $package_id)->where('order_id', $order_id)->where('user_id', auth()->user()->id)->where('uploader', 'user')->get();
    $admin_uploaded_files = BrintUpload::orderBy('brint_upload_id', 'DESC')->where('p_id', $package_id)->where('order_id', $order_id)->where('status', 1)->where('uploader', 'admin')->get();

    $brint_reg = BrintReg::join('packages', 'package_id', '=', 'b_p_id')->join('category', 'category_id', '=', 'b_c_id')->join('calender_time', 'calender_time.calender_time_id', '=', 'b_time_id')->join('calender', 'calender.calender_id', '=', 'b_calender_id')->where('b_p_id', $package_id)->where('b_order_id', $order_id)->get();

    $calen = '';
    foreach ($brint_reg as $key) {
      $calen = $key->calender_id;
    }

    $videos = BrintVideo::join('packages', 'package_id', '=', 'b_v_p_id')->join('category', 'category_id', '=', 'p_cat_id')->join('calender', 'calender.calender_id', '=', 'b_v_calender_id')->where('b_v_p_id', $package_id)->where('b_v_calender_id', $calen)->orderby('brint_videos.video_name', 'ASC')->get();

    $access = SingleAccess::where('s_a_user_id', auth()->user()->id)->where('s_a_p_id', $package_id)->where('s_a_order_id', $order_id)->count();
    $date = date('Y-m-d');
    $calender = Calender::where('c_p_id', $package_id)->where('status', 'active')->where('starting_date', '>', $date)->count();
    return view('pages.brint_v2')->with(['title' => $title, 'details' => $details, 'order' => $order, 'uploaded_files' => $uploaded_files, 'admin_uploaded_files' => $admin_uploaded_files, 'brint_reg' => $brint_reg, 'videos' => $videos, 'access' => $access, 'calender' => $calender, 'order_id' => $order_id]);
  }






  public function brintuploadfiles(Request $request)
  {

    if ($request->ajax()) {

      //   $doc = $request->file('file_name');
      // $ext = $doc->getClientOriginalExtension();
      // $new_name = date('YmD').'SP_PK_OPEN_Brint'.date('YmD').'Doc'.rand().'.'.$ext;

      $path = Storage::disk('s3')->put('BRINT_FILE_USER_TO_ADMIN', $request->file('file_name'));
      $path = Storage::disk('s3')->url($path);


      $new = new BrintUpload;
      $new->user_id = auth()->user()->id;
      $new->p_id = $request->p_id;
      $new->order_id = $request->order_id;
      $new->file_name = $path;
      $new->desc = $request->desc;
      $new->status = 1;
      $new->uploader = 'user';
      $save = $new->save();

      if ($save) {
        $pk = Packages::find($request->p_id);
        //$doc->move('assets/fileupload', $new_name);
        Mail::to('hello@swiftprofile.com', 'Admin')->send(new FileUploadMail(auth()->user()->name, $request->order_id, $pk->p_name));
        return response()->json('success');
      } else {

        return response()->json('Error, Please Try Again.');
      }
    }
  }




  public function deletebrintuploadfiles(Request $request)
  {


    if ($request->ajax()) {


      $new = BrintUpload::find($request->id);

      \File::delete('assets/fileupload' . $new->file_name);
      $delete = $new->delete();

      if ($delete) {

        return response()->json('success');
      } else {

        return response()->json('Error, Try Later');
      }
    }
  }





  public function resetsetup(Request $request)
  {

    if ($request->ajax()) {


      $delete = BrintReg::where('b_p_id', $request->package)->where('b_order_id', $request->order)->delete();

      if ($delete) {

        return response(1);
      } else {

        return response('Error, Try Later');
      }
    }
  }



  public function watch($name, $video_id, $order_id)
  {

    $title = $name;

    $view = new VideoView;
    $view->user_id = auth()->user()->id;
    $view->video_id = $video_id;
    $view->save();

    $videos = BrintVideo::join('packages', 'package_id', '=', 'b_v_p_id')->join('order_details', 'packages.package_id', '=', 'detail_p_id')->join('calender', 'c_p_id', '=', 'detail_p_id')->join('category', 'category_id', '=', 'p_cat_id')->where('brint_video_id', $video_id)->where('order_details.detail_order_id', $order_id)->where('calender.access', 1)->groupBy('brint_video_id')->get();

    return view('pages.watchbrint')->with(['videos' => $videos, 'title' => $title, 'name' => $name]);
  }





  public function badges()
  {

    $title = "Certificate and Badges";

    //$badges = Badge::join('packages','package_id','badge_p_id')->join('calender','calender_id','badge_cohort_id')->where('badge_user_id', auth()->user()->id)->where('badge_status',1)->select('*','badge.created_at As date')->get();

    $badges = OrderDetails::join('brint_reg', 'b_order_id', 'order_details.detail_order_id')->join('calender', 'calender.calender_id', 'brint_reg.b_calender_id')->where('detail_user_id', auth()->user()->id)->groupBy('order_details.detail_p_id')->with(['package'])->with(['cert' => function ($query) {

      $query->where('user_id', auth()->user()->id);
    }])->get();

    return view('pages.badges.badges')->with(['title' => $title, 'badges' => $badges]);
  }
}