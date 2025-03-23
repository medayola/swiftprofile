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
use App\BrintReg;
use App\Mail\AdminUploadFileMail;
use App\PaymentSystem;
use App\Mail\OrderStatusMail;
use Storage;

class AdminUserPackagesController extends Controller
{
  public function __construct()
  {
    $this->middleware('admin');
  }



  public function index()
  {

    $title = "Record";

    $orders = Orders::join('users', 'users.id', '=', 'orders.order_user_id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->orderBy('order_id', 'DESC')->select('*', 'orders.created_at As time_created')->get();

    return view('AdminPages.record')->with('title', $title)->with('orders', $orders);
  }


  public function invoice($order_id)
  {

    $title = "Invoice";

    $orders = Orders::where('order_unique_id', $order_id)->get();

    foreach ($orders as $key) {
      $id = $key->order_id;
      $user_id = $key->order_user_id;
    }



    // \QrCode::size(500)
    //             ->format('png')
    //             ->generate('Content of qr code will go here', public_path('images/qrcode.png'));

    $order = Orders::find($id);
    $user = User::find($user_id);

    $systems = PaymentSystem::where('abbr', $user->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;
    }

    $order_details = OrderDetails::join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->join('category', 'category.category_id', '=', 'packages.p_cat_id')->where('detail_order_id', $order_id)->get();

    return view('AdminPages.invoice')->with('title', $title)->with('order_id', $order_id)->with('order', $order)->with('order_details', $order_details)->with('user', $user)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);
  }




  public function start($order_id)
  {

    $title = "Start";


    //Mail::to('lasisisaheed5@gmail.com','saheed')->send(new OrderStatusMail('sajjeed','RFJEIJROI','in progress'));
    $orders = Orders::where('order_unique_id', $order_id)->get();

    foreach ($orders as $value) {
      $id = $value->order_id;
      $user_id = $value->order_user_id;
    }

    $order = Orders::find($id);
    $user = User::find($user_id);

    $systems = PaymentSystem::where('abbr', $user->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;
    }

    $categories = Category::join('order_details', 'order_details.detail_cat_id', '=', 'category.category_id')->join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->join('users', 'users.id', '=', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->groupBy('category.category_id')->where('detail_order_id', $order_id)->select('category_id', 'category_name', 'detail_order_id', DB::raw('SUM(detail_price) As amount'), DB::raw('count(detail_p_id) As selected'), 'payment_symbol')->with(['cat_details' => function ($query) use ($order_id) {

      $query->join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->where('detail_order_id', $order_id);
    }])->get();


    return view('AdminPages.start')->with('title', $title)->with('categories', $categories)->with('order', $order)->with('user', $user)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);
  }






  public function cv($category_id, $order_id)
  {

    $title = "Cv";

    $orders = Orders::where('order_unique_id', $order_id)->get();

    foreach ($orders as $key) {
      $id = $key->order_id;
      $user_id = $key->order_user_id;
    }


    $details = OrderDetails::join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->where('detail_cat_id', $category_id)->where('detail_order_id', $order_id)->get();

    $order = Orders::find($id);

    $uploaded_files = FileUpload::orderBy('file_upload_id', 'DESC')->where('cat_id', $category_id)->where('order_id', $order_id)->get();
    $admin_uploaded_files = AdminUploadFile::orderBy('admin_upload_file_id', 'DESC')->where('cat_id', $category_id)->where('order_id', $order_id)->get();
    $user = User::find($user_id);
    $category = Category::find($category_id);
    return view('AdminPages.cv')->with('title', $title)->with('category', $category)->with('order', $order)->with('details', $details)->with('uploaded_files', $uploaded_files)->with('admin_uploaded_files', $admin_uploaded_files)->with('user', $user);
  }





  public function adminuploadfile(Request $request)
  {

    if ($request->ajax()) {

      //   $doc = $request->file('file_name');
      // $ext = $doc->getClientOriginalExtension();
      // $new_name = date('YmD').'Admin_User_SP_PK_OPEN'.date('YmD').'Doc'.rand().'.'.$ext;

      $path = Storage::disk('s3')->put('CV_FILE_ADMIN_TO_USER', $request->file('file_name'));
      $path = Storage::disk('s3')->url($path);


      $new = new AdminUploadFile;
      $new->user_id = $request->user_id;
      $new->cat_id = $request->cat_id;
      $new->order_id = $request->order_id;
      $new->file_name = $path;
      $new->desc = $request->desc;
      $new->status = 1;
      $save = $new->save();

      if ($save) {
        $user = User::find($request->user_id);
        $cat = Category::find($request->cat_id);
        //$doc->move('assets/fileupload', $new_name);
        Mail::to($user->email, $user->name)->send(new AdminUploadFileMail($user->name, $request->order_id, $cat->category_name));
        return response()->json('success');
      } else {

        return response()->json('Error, Please Try Again.');
      }
    }
  }



  public function deleteadminuploadfile(Request $request)
  {


    if ($request->ajax()) {


      $new = AdminUploadFile::find($request->id);


      if ($request->status == 'delete') {
        //	\File::delete('assets/fileupload'.$new->file_name);
        $delete = $new->delete();

        if ($delete) {

          return response()->json('success');
        } else {

          return response()->json('Error, Try Later');
        }
      } else if ($request->status == 'activate') {
        $new->status = 1;
        $save = $new->save();

        if ($save) {

          return response()->json('success');
        } else {

          return response()->json('Error, Try Later');
        }
      } else {

        $new->status = 0;
        $save = $new->save();

        if ($save) {

          return response()->json('success');
        } else {

          return response()->json('Error, Try Later');
        }
      }
    }
  }



  public function orderstatusupdate(Request $request)
  {
    if ($request->ajax()) {

      $update = Orders::find($request->id);
      $update->order_status = $request->status;
      $save = $update->save();


      if ($save) {
        $user = User::find($request->user_id);
        Mail::to($user->email, $user->name)->send(new OrderStatusMail($user->name, $update->order_unique_id, $request->status));
        return response()->json('success');
      } else {
        return response()->json('Error, Try Again !!.');
      }
    }
  }



  public function deleteAll(Request $request)
  {
    if ($request->ajax()) {


      $checkReg = BrintReg::where('b_order_id', $request->id)->count();
      $checkOrder = Orders::where('order_unique_id', $request->id)->count();
      $checkDetail = OrderDetails::where('detail_order_id', $request->id)->count();
      $checkTrans = Transactions::where('tran_order_id', $request->id)->count();

      if ($checkReg > 0) {
        BrintReg::where('b_order_id', $request->id)->delete();
      }

      if ($checkOrder > 0) {
        Orders::where('order_unique_id', $request->id)->delete();
      }

      if ($checkDetail > 0) {
        OrderDetails::where('detail_order_id', $request->id)->delete();
      }

      if ($checkTrans > 0) {
        Transactions::where('tran_order_id', $request->id)->delete();
      }

      return response(1);
    }
  }
}