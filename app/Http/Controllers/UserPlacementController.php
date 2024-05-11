<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\User;
use App\Placement;
use App\Mail\PlacementMail;
use File;
use Storage;
use App\Mail\PlacementPaymentMail;
use App\Orders;
use App\Packages;
use App\PlacementCart;
use App\PaymentSystem;
use App\Category;
use App\OrderDetails;
use App\PlacementFileUpload;
use App\Mail\PlacementFileUploadMail;

class UserPlacementController extends Controller
{
  public function __construct()
  {
    $this->middleware('auth');
  }



  public function indexCreate()
  {

    $title = "Create";
    return view('pages.placement')->with(['title' => $title]);
  }



  public function index()
  {

    $title = "View";

    // Mail::to(auth()->user()->email, auth()->user()->name)->send(new PlacementPaymentMail(auth()->user()->name,'4dkek454','450','Second Payment', 'user'));
    //   Mail::to(auth()->user()->email, auth()->user()->name)->send(new PlacementPaymentMail(auth()->user()->name,'4dkek454','450','Second Payment', 'admin'));

    $placements = Placement::orderBy('placement_id', 'DESC')->where('user_id', auth()->user()->id)->get();
    return view('pages.viewplacementrecord')->with(['title' => $title, 'placements' => $placements]);
  }




  public function create(Request $request)
  {

    if ($request->ajax()) {

      $check = Placement::where('placement_status', 'pending')->where('user_id', auth()->user()->id)->count();

      $total_count = count(Placement::all());

      if (strlen($total_count) == 1) {
        $total_count_new = '000' . $total_count;
      } elseif (strlen($total_count) == 2) {
        $total_count_new = '00' . $total_count;
      } elseif (strlen($total_count) == 3) {
        $total_count_new = '0' . $total_count;
      } else {
        $total_count_new = $total_count;
      }

      $unique_code = 'SPP' . '' . auth()->user()->id . '' . $total_count_new;

      // $doc = $request->file('cv');
      // $ext = $doc->getClientOriginalExtension();
      // $new_name = date('YmD').'SP_PK_CV'.date('YmD').'Doc'.rand().'.'.$ext;

      $path = Storage::disk('s3')->put('CV_PLACEMENT_BY_USER', $request->file('cv'));
      $path = Storage::disk('s3')->url($path);



      if ($check > 0) {
        return response('You have a pending request.');
      } else {

        $new = new Placement;
        $new->user_id = auth()->user()->id;
        $new->unique_code = $unique_code;
        $new->first_name = $request->first_name;
        $new->second_name = $request->second_name;
        $new->contact_number = $request->contact_number;
        $new->school_name = $request->school_name;
        $new->course = $request->course;
        $new->starting_date = $request->starting_date;
        $new->ending_date = $request->ending_date;
        $new->cv = $path;
        $new->placement_status = 'pending';
        $new->amount = '1800';
        $new->paid = '0';
        $new->payment_status = 'pending';
        $new->coupon = '';
        $new->coupon_percentage = '';
        $new->coupon_amount = '0';

        if ($new->save()) {
          //$doc->move('assets/fileupload', $new_name);
          Mail::to(auth()->user()->email, auth()->user()->name)->send(new PlacementMail($request->first_name, 'user'));
          Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new PlacementMail($request->first_name, 'admin'));
          //support@swiftprofile.com
          return response(1);
        } else {
          return response('Error, Please Try Again.');
        }


      }



    }
  }




  public function payment($id)
  {

    $title = "Placement First Payment";

    $placements = Placement::where('unique_code', $id)->get();

    foreach ($placements as $key) {
      $placement_id = $key->placement_id;
    }

    $placement = Placement::find($placement_id);


    return view('pages.placementInc.payment')->with(['title' => $title, 'placement' => $placement]);

  }




  public function payment2($id)
  {

    $title = "Placement Second Payment";

    $placements = Placement::where('unique_code', $id)->get();

    foreach ($placements as $key) {
      $placement_id = $key->placement_id;
    }

    $placement = Placement::find($placement_id);


    return view('pages.placementInc.payment2')->with(['title' => $title, 'placement' => $placement]);

  }



  public function payment3($id)
  {

    $title = "Placement Third Payment";

    $placements = Placement::where('unique_code', $id)->get();

    foreach ($placements as $key) {
      $placement_id = $key->placement_id;
    }

    $placement = Placement::find($placement_id);


    return view('pages.placementInc.payment3')->with(['title' => $title, 'placement' => $placement]);

  }



  public function payment4($id)
  {

    $title = "Placement Fourth Payment";

    $placements = Placement::where('unique_code', $id)->get();

    foreach ($placements as $key) {
      $placement_id = $key->placement_id;
    }

    $placement = Placement::find($placement_id);


    $orders = Orders::where('order_unique_id', $id)->get();

    foreach ($orders as $value) {
      $order_id = $value->order_id;
    }

    $order = Orders::find($order_id);


    return view('pages.placementInc.payment4')->with(['title' => $title, 'placement' => $placement, 'order' => $order]);

  }



  public function payment5($id)
  {

    $title = "Placement Fifth Payment";

    $placements = Placement::where('unique_code', $id)->get();

    foreach ($placements as $key) {
      $placement_id = $key->placement_id;
    }

    $placement = Placement::find($placement_id);


    return view('pages.placementInc.payment5')->with(['title' => $title, 'placement' => $placement]);

  }



  public function details($id)
  {

    $title = "Placement Details";

    $placements = Placement::where('unique_code', $id)->get();

    foreach ($placements as $key) {
      $placement_id = $key->placement_id;
    }

    $placement = Placement::find($placement_id);

    $order_count = Orders::where('order_unique_id', $id)->count();
    $packages = Packages::where('p_cat_id', 1)->where('p_price', '<', 600)->where('p_status', 'active')->get();

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }


    $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('order_user_id', auth()->user()->id)->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id')->where('detail_cat_id', 1)->with([
      'reg' => function ($query) use ($id) {

        $query->join('calender', 'calender_id', 'b_calender_id')->join('order_details', 'detail_p_id', 'b_p_id')->where('detail_user_id', auth()->user()->id)->where('b_order_id', $id);

      }
    ])->where('order_unique_id', $id)->get();

    $uploaded_files = PlacementFileUpload::orderBy('placement_file_upload_id', 'DESC')->where('placement_id', $id)->where('user_id', auth()->user()->id)->where('uploader', 'user')->get();
    $admin_uploaded_files = PlacementFileUpload::orderBy('placement_file_upload_id', 'DESC')->where('placement_id', $id)->where('status', 1)->where('uploader', 'admin')->get();

    //return $sum = PlacementCart::join('packages','package_id','cart_p_id')->where('cart_user_id', auth()->user()->id)->sum('p_price');

    return view('pages.placementInc.details')->with(['title' => $title, 'placement' => $placement, 'order_count' => $order_count, 'packages' => $packages, 'symbol' => $symbol, 'code' => $code, 'rate' => $rate, 'id' => $id, 'brints' => $brints, 'uploaded_files' => $uploaded_files, 'admin_uploaded_files' => $admin_uploaded_files]);

  }



  public function add(Request $request)
  {

    if ($request->ajax()) {



      $count = PlacementCart::where('cart_user_id', auth()->user()->id)->count();

      $check = count(PlacementCart::where('cart_p_id', $request->package_id)->where('cart_user_id', auth()->user()->id)->get());

      if ($count == 2) {
        return response('Sorry, Limit Reached!!!');
      } elseif ($check > 0) {
        return response(1);
      } else {

        $new = new PlacementCart;
        $new->cart_p_id = $request->package_id;
        $new->cart_user_id = auth()->user()->id;
        $save = $new->save();

        if ($save) {

          return response(1);

        } else {

          return response('Error, Try again later');

        }


      }






    }

  }



  public function fetch(Request $request)
  {

    if ($request->ajax()) {

      $carts = PlacementCart::join('packages', 'package_id', 'cart_p_id')->join('category', 'category.category_id', '=', 'packages.p_cat_id')->where('cart_user_id', auth()->user()->id)->get();


      return response($carts);

    }
  }






  public function remove(Request $request)
  {

    if ($request->ajax()) {


      $delete = PlacementCart::where('cart_p_id', $request->id)->where('cart_user_id', auth()->user()->id)->delete();

      if ($delete) {
        return response(1);
      } else {
        return response('Error, Try again Later');

      }


    }

  }




  public function submit(Request $request)
  {

    if ($request->ajax()) {

      $count = PlacementCart::where('cart_user_id', auth()->user()->id)->count();
      $sum = PlacementCart::join('packages', 'package_id', 'cart_p_id')->where('cart_user_id', auth()->user()->id)->sum('p_price');
      $carts = PlacementCart::join('packages', 'package_id', '=', 'placement_cart.cart_p_id')->join('category', 'category.category_id', '=', 'p_cat_id')->where('cart_user_id', auth()->user()->id)->get();

      $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

      foreach ($systems as $sys) {

        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;

      }


      if ($count == 0) {
        return response('Please select two(2) packages.');
      } else if ($count == 1) {
        return response('Please add one(1) more package.');
      } else if ($count > 2) {
        return response('Sorry, you can only submit two(2) packages.');
      } else {

        $order = new Orders;
        $order->order_user_id = auth()->user()->id;
        $order->order_unique_id = $request->placement_code;
        $order->total_amount = $sum * $rate;
        $order->charges = '0';
        $order->order_payment_type = 'paypal';
        $order->amount_paid = '450';
        $order->selected = 2;
        $order->payment_status = 'placement';
        $order->order_status = 'processing';
        $order->coupon = '';
        $order->coupon_percentage = '';
        $order->coupon_amount = '0';
        $order->user_notify = 0;
        $order->admin_notify = 1;
        $save = $order->save();


        if ($save) {

          foreach ($carts as $cart) {

            $orderDetail = new OrderDetails;
            $orderDetail->detail_order_id = $request->placement_code;
            $orderDetail->detail_user_id = auth()->user()->id;
            $orderDetail->detail_p_id = $cart->package_id;
            $orderDetail->detail_price = $cart->p_price * $rate;
            $orderDetail->detail_cat_id = $cart->p_cat_id;
            $orderDetail->save();

            PlacementCart::where('placement_cart_id', $cart->placement_cart_id)->delete();

          }

          return response(1);

        } else {


        }




      }






    }
  }




  public function upload(Request $request)
  {

    if ($request->ajax()) {


      $path = Storage::disk('s3')->put('PLACEMENT_FILE_USER_TO_ADMIN', $request->file('file_name'));
      $path = Storage::disk('s3')->url($path);


      $new = new PlacementFileUpload;
      $new->user_id = auth()->user()->id;
      $new->placement_id = $request->placement_code;
      $new->file_name = $path;
      $new->desc = $request->desc;
      $new->status = 1;
      $new->uploader = 'user';
      $save = $new->save();

      if ($save) {
        $pk = Packages::find($request->p_id);
        //$doc->move('assets/fileupload', $new_name);
        Mail::to('hello@swiftprofile.com', 'Admin')->send(new PlacementFileUploadMail(auth()->user()->name, $request->placement_code, 'user'));
        return response()->json('success');
      } else {

        return response()->json('Error, Please Try Again.');
      }




    }


  }



  public function delete(Request $request)
  {


    if ($request->ajax()) {


      $new = PlacementFileUpload::find($request->id);

      //\File::delete('assets/fileupload'.$new->file_name);
      $delete = $new->delete();

      if ($delete) {

        return response()->json('success');

      } else {

        return response()->json('Error, Try Later');

      }



    }
  }










}