<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\User;
use App\Placement;
use App\Mail\PlacementApprovalMail;
use App\Orders;
use App\PlacementFileUpload;
use Storage;
use App\Mail\PlacementFileUploadMail;
use App\CompanyAssign;
use App\Company;
use App\Mail\PlacementRejectMail;
use App\Packages;
use App\PaymentSystem;
use App\PlacementCart;
use App\OrderDetails;
use App\PlacementCoupon;
use App\Transactions;
use App\Mail\PlacementPaymentMail;
use App\PaymentComment;


class AdminPlacementController extends Controller
{

  public function index()
  {

    $title = "Placement Record";

    //$placements = Placement::join('users','users.id','user_id')->orderBy('placement_id','DESC')->get();

    return view('AdminPages.placement.index')->with(['title' => $title]);
  }



  public function list(Request $request)
  {

    if ($request->ajax()) {

      $placements = Placement::join('users', 'users.id', 'user_id')->orderBy('placement_id', 'DESC')->get();
      return response($placements);
    }
  }


  public function approval(Request $request)
  {
    if ($request->ajax()) {

      $user = User::find($request->user);
      $update = Placement::find($request->id);
      $update->placement_status = 'approved';

      if ($update->save()) {
        Mail::to($user->email, $user->name)->send(new PlacementApprovalMail($user->name, $update->unique_code));
        return response(1);
      } else {
        return response('Error, Try Again Later.');
      }
    }
  }






  public function details($id)
  {

    $title = "Placement Details";

    $placements = Placement::where('unique_code', $id)->get();

    foreach ($placements as $key) {
      $placement_id = $key->placement_id;
      $user_id = $key->user_id;
    }

    $user = User::find($user_id);

    $systems = PaymentSystem::where('abbr', $user->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;
    }

    $placement = Placement::find($placement_id);

    $order_count = Orders::where('order_unique_id', $id)->count();
    $packages = Packages::where('p_cat_id', 1)->where('p_status', 'active')->get();


    $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('order_user_id', $user_id)->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id')->where('detail_cat_id', 1)->with(['reg' => function ($query) use ($id, $user_id) {

      $query->join('calender', 'calender_id', 'b_calender_id')->join('order_details', 'detail_p_id', 'b_p_id')->where('detail_user_id', $user_id)->where('b_order_id', $id);
    }])->where('order_unique_id', $id)->get();

    $uploaded_files = PlacementFileUpload::orderBy('placement_file_upload_id', 'DESC')->where('placement_id', $id)->where('uploader', 'user')->get();
    $admin_uploaded_files = PlacementFileUpload::orderBy('placement_file_upload_id', 'DESC')->where('placement_id', $id)->where('uploader', 'admin')->get();

    $coms = CompanyAssign::join('company', 'company.company_id', 'assigned_company_id')->where('placement_code', $id)->get();

    $companys = Company::where('company_status', 1)->get();

    return view('AdminPages.placement.details')->with(['title' => $title, 'placement' => $placement, 'id' => $id, 'brints' => $brints, 'uploaded_files' => $uploaded_files, 'admin_uploaded_files' => $admin_uploaded_files, 'user' => $user, 'coms' => $coms, 'companys' => $companys, 'order_count' => $order_count, 'packages' => $packages, 'symbol' => $symbol, 'code' => $code, 'rate' => $rate]);
  }










  public function add_to_cart(Request $request)
  {

    if ($request->ajax()) {



      $count = PlacementCart::where('cart_user_id', $request->cart_user_id)->count();

      $check = count(PlacementCart::where('cart_p_id', $request->cart_package_id)->where('cart_user_id', $request->cart_user_id)->get());

      $audit = count(PlacementCart::join('packages', 'package_id', 'cart_p_id')->join('category', 'category.category_id', '=', 'packages.p_cat_id')->where('cart_user_id', $request->cart_user_id)->where('p_price', '>', '600')->get());

      $checker = count(Packages::where('package_id', $request->cart_package_id)->where('p_price', '>', '600')->get());



      if ($count == 2) {
        return response('Sorry, Limit Reached!!!');
      } elseif ($audit > 0) {
        return response('Sorry, Limit Reached!!!');
      } elseif ($audit == 1 and $checker > 0) {
        return response('Sorry, Limit Reached!!!');
      } elseif ($count == 1 and $checker > 0) {
        return response('Sorry, Limit Reached!!!');
      } elseif ($check > 0) {
        return response(1);
      } else {

        $new = new PlacementCart;
        $new->cart_p_id = $request->cart_package_id;
        $new->cart_user_id = $request->cart_user_id;
        $save = $new->save();

        if ($save) {

          return response(1);
        } else {

          return response('Error, Try again later');
        }
      }
    }
  }







  public function list_cart(Request $request)
  {

    if ($request->ajax()) {

      $carts = PlacementCart::join('packages', 'package_id', 'cart_p_id')->join('category', 'category.category_id', '=', 'packages.p_cat_id')->where('cart_user_id', $request->cart_user_id)->get();


      return response($carts);
    }
  }








  public function remove_from_cart(Request $request)
  {

    if ($request->ajax()) {


      $delete = PlacementCart::where('cart_p_id', $request->id)->where('cart_user_id', $request->cart_user_id)->delete();

      if ($delete) {
        return response(1);
      } else {
        return response('Error, Try again Later');
      }
    }
  }









  public function submit_from_cart(Request $request)
  {

    if ($request->ajax()) {

      $count = PlacementCart::where('cart_user_id', $request->cart_user_id)->count();
      $sum = PlacementCart::join('packages', 'package_id', 'cart_p_id')->where('cart_user_id', $request->cart_user_id)->sum('p_price');
      $carts = PlacementCart::join('packages', 'package_id', '=', 'placement_cart.cart_p_id')->join('category', 'category.category_id', '=', 'p_cat_id')->where('cart_user_id', $request->cart_user_id)->get();

      $user = User::find($request->cart_user_id);

      $systems = PaymentSystem::where('abbr', $user->country_name)->get();

      foreach ($systems as $sys) {

        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;
      }

      //   else if ($count == 1) {
      //   return response('Please add one(1) more package.');
      // }


      if ($count == 0) {
        return response('Please select a package.');
      } else if ($count > 2) {
        return response('Sorry, you can only submit two(2) packages.');
      } else {

        $order = new Orders;
        $order->order_user_id = $request->cart_user_id;
        $order->order_unique_id = $request->cart_placement_code;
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
            $orderDetail->detail_order_id = $request->cart_placement_code;
            $orderDetail->detail_user_id = $request->cart_user_id;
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


      $path = Storage::disk('s3')->put('PLACEMENT_FILE_ADMIN_TO_USER', $request->file('file_name'));
      $path = Storage::disk('s3')->url($path);


      $new = new PlacementFileUpload;
      $new->user_id = $request->user_id;
      $new->placement_id = $request->placement_code;
      $new->file_name = $path;
      $new->desc = $request->desc;
      $new->status = 1;
      $new->uploader = 'admin';
      $save = $new->save();

      if ($save) {

        $user = User::find($request->user_id);
        //$doc->move('assets/fileupload', $new_name);
        Mail::to($user->email, $user->name)->send(new PlacementFileUploadMail($user->name, $request->placement_code, 'admin'));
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


      if ($request->status == 'delete') {
        // \File::delete('assets/fileupload'.$new->file_name);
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






  public function assign(Request $request)
  {
    if ($request->ajax()) {

      $check = CompanyAssign::where('user_id', $request->user_id)->where('placement_code', $request->placement_code)->where('placement_id', $request->placement_id)->count();


      if ($check > 0) {
        $update = CompanyAssign::where('user_id', $request->user_id)->where('placement_code', $request->placement_code)->where('placement_id', $request->placement_id)->update(['assigned_company_id' => $request->company_id]);
        if ($update) {
          return response(1);
        } else {
          return response('Error, Try Again.');
        }
      } else {

        $create = new CompanyAssign;
        $create->user_id = $request->user_id;
        $create->placement_id = $request->placement_id;
        $create->assigned_company_id = $request->company_id;
        $create->placement_code = $request->placement_code;

        if ($create->save()) {
          return response(1);
        } else {
          return response('Error, Try Again.');
        }
      }
    }
  }





  public function reject(Request $request)
  {
    if ($request->ajax()) {

      $user = User::find($request->user);
      $update = Placement::find($request->id);
      $update->placement_status = 'rejected';

      if ($update->save()) {
        Mail::to($user->email, $user->name)->send(new PlacementRejectMail($user->name));
        return response(1);
      } else {
        return response('Error, Try Again Later.');
      }
    }
  }











  public function manualPayment($unique_code, $placement_id, $user_id)
  {

    $title = "Manual Payment";
    $placement = Placement::find($placement_id);
    $user = User::find($user_id);

    return view('AdminPages.placement.manualPayment')->with(['title' => $title, 'placement' => $placement, 'user' => $user]);
  }




  public function fetchCoupon(Request $request)
  {

    if ($request->ajax()) {

      $coupon = PlacementCoupon::where('code', $request->coupon_code)->where('user_id', $request->user_id)->where('usage', 'active')->get();

      return response($coupon);
    }
  }





  public function makeManualPayment(Request $request)
  {
    if ($request->ajax()) {



      $total_count = count(Placement::all());

      if (strlen($total_count) == 1) {
        $total_count_new =  '000' . $total_count;
      } elseif (strlen($total_count) == 2) {
        $total_count_new =  '00' . $total_count;
      } elseif (strlen($total_count) == 3) {
        $total_count_new =  '0' . $total_count;
      } else {
        $total_count_new =  $total_count;
      }


      $ref_id = 'SPP_MANUAL_PAYMENT_' . auth()->guard('admin')->user()->id . '_' . $request->user_id . '_' . $total_count_new;


      $update = Placement::find($request->placement_id);
      $update->paid = $request->amount;
      $update->payment_status = 'manual';

      if ($request->coupon_code != '') {
        $update->amount = $request->total_amount;
        $update->coupon = $request->coupon_code;
        $update->coupon_percentage = $request->coupon_rate;
        $update->coupon_amount = $request->coupon_bonus;
        PlacementCoupon::where('code', $request->coupon_code)->update(['usage' => 'used', 'user_id' => $request->user_id, 'placement_id' => $request->placement_id]);
      }



      if ($update->save()) {

        $trans = new Transactions;
        $trans->tran_order_id = $request->unique_code;
        $trans->tran_user_id = $request->user_id;
        $trans->amount = $request->amount;
        $trans->ref_id = $ref_id;
        $trans->trans_payment_type = 'manual';
        $trans->save();

        if ($request->comment != '') {

          $comment = new PaymentComment;
          $comment->order_id = $request->unique_code;
          $comment->payment_id = $ref_id;
          $comment->comment = $request->comment;
          $comment->save();
        }

        $user = User::find($request->user_id);

        Mail::to($user->email, $user->name)->send(new PlacementPaymentMail($user->name, $request->unique_code, $request->amount, 'Manual', 'user'));


        Mail::to('hello@swiftprofile.com', 'Admin')->send(new PlacementPaymentMail($user->name, $request->unique_code, $request->amount, 'Manual', 'admin'));


        return response()->json(1);
      } else {

        return response()->json(['Error, Try Again Later !!!']);
      }
    }
  }










  public function makeManualPaymentTwo(Request $request)
  {

    if ($request->ajax()) {


      $placements = Placement::where('unique_code', $request->manual_order_id)->get();

      foreach ($placements as $place) {

        $id = $place->placement_id;
      }



      $user = User::find($request->manual_user_id);

      $total_count = count(Transactions::all());

      if (strlen($total_count) == 1) {
        $total_count_new =  '000' . $total_count;
      } elseif (strlen($total_count) == 2) {
        $total_count_new =  '00' . $total_count;
      } elseif (strlen($total_count) == 3) {
        $total_count_new =  '0' . $total_count;
      } else {
        $total_count_new =  $total_count;
      }


      $ref_id = 'SPP_MANUAL_PAYMENT_' . auth()->guard('admin')->user()->id . '_' . $request->user_id . '_' . $total_count_new;


      $payment_type = '';
      $amount = $request->amount;

      $placement = Placement::find($id);
      $c = $placement->coupon_amount;
      $p = $placement->paid;
      $t = $placement->amount + $placement->coupon_amount;
      // $a = $c + $p;
      $b = abs($p - $placement->amount);

      $money = abs($p + $amount);

      if ($p + $amount == $t) {
        $payment_type = 'manual outstanding payment';
        $placement->payment_status = 'Full';
      } else {
        $payment_type = 'manual part payment';
        $placement->payment_status = 'manual';
      }


      $placement->paid = $money;


      if ($placement->save()) {


        /////////////////////////////
        $trans = new Transactions;
        $trans->tran_order_id = $request->manual_order_id;
        $trans->tran_user_id = $request->manual_user_id;
        $trans->amount = $amount;
        $trans->ref_id = $ref_id;
        $trans->trans_payment_type = 'manual';
        $trans->save();

        if ($request->comment != '') {

          $comment = new PaymentComment;
          $comment->order_id = $request->manual_order_id;
          $comment->payment_id = $ref_id;
          $comment->comment = $request->comment;
          $comment->save();
        }
        /////////////////////////////

        $orders = Orders::where('order_unique_id', $request->manual_order_id)->get();

        if (count($orders) != 0) {


          foreach ($orders as $key) {
            $order_id = $key->order_id;
          }


          $order = Orders::find($order_id);
          $order->amount_paid = $order->total_amount;
          $order->payment_status = 'full';
          $order->save();
        }



        Mail::to($user->email, $user->name)->send(new PlacementPaymentMail($user->name, $request->manual_order_id, $request->amount, $payment_type, 'user'));


        Mail::to('hello@swiftprofile.com', 'Admin')->send(new PlacementPaymentMail($user->name, $request->manual_order_id, $request->amount, $payment_type, 'admin'));

        return response()->json(1);
      } else {
        return response()->json('Error, Please Try Again');
      }
    }
  }



  public function invoice($id)
  {
    $title = "Placement Invoice";
    $placement = Placement::where('unique_code', $id)->get()->first();
    return view('AdminPages.placement.invoice')->with(['title' => $title, 'placement' => $placement, 'id' => $id]);
  }


  ///
}