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
use Storage;

class UserPackagesController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->middleware('auth', ['except' => ['fetchcalender', 'fetchtime']]);
  }

  /**
   * Show the application dashboard.
   *
   * @return \Illuminate\Http\Response
   */


  public function index()
  {

    $title = "Packages";
    $category = Category::where('status', 'active')->get();

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    return view('pages.packages')->with(['title' => $title, 'category' => $category, 'symbol' => $symbol, 'code' => $code, 'rate' => $rate]);

  }




  public function fetch(Request $request)
  {

    if ($request->ajax()) {

      if ($request->p_name == '' and $request->p_cat_id != '') {


        if (auth()->check()) {

          $packages = Packages::join('category', 'category.category_id', '=', 'packages.p_cat_id')->where('p_cat_id', $request->p_cat_id)->where('p_status', 'active')->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', auth()->user()->id);

            }
          ])->orderBy('special', 'ASC')->get();

        } else {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_cat_id', $request->p_cat_id)->where('p_status', 'active')->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', 0);

            }
          ])->orderBy('special', 'ASC')->get();


        }




      } else if ($request->p_name != '' and $request->p_cat_id == '') {



        if (auth()->check()) {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->where('p_name', 'LIKE', "%{$request->p_name}%")->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', auth()->user()->id);

            }
          ])->orderBy('special', 'ASC')->get();

        } else {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->where('p_name', 'LIKE', "%{$request->p_name}%")->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', 0);

            }
          ])->orderBy('special', 'ASC')->get();

        }



      } else if ($request->p_name != '' and $request->p_cat_id != '') {



        if (auth()->check()) {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->where('p_name', 'LIKE', "%{$request->p_name}%")->where('p_cat_id', $request->p_cat_id)->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', auth()->user()->id);

            }
          ])->orderBy('special', 'ASC')->get();


        } else {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->where('p_name', 'LIKE', "%{$request->p_name}%")->where('p_cat_id', $request->p_cat_id)->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', 0);

            }
          ])->orderBy('special', 'ASC')->get();


        }



      } else {


        if (auth()->check()) {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', auth()->user()->id);

            }
          ])->orderBy('special', 'ASC')->get();

        } else {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', 0);

            }
          ])->orderBy('special', 'ASC')->get();

        }



      }




      return response($packages);



    }

  }










  public function addTocart(Request $request)
  {

    if ($request->ajax()) {





      $check = count(Cart::where('cart_p_id', $request->id)->where('cart_user_id', auth()->user()->id)->get());

      if ($check > 0) {
        return response(1);
      } else {

        $new = new Cart;
        $new->cart_p_id = $request->id;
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





  public function removeFromcart(Request $request)
  {

    if ($request->ajax()) {


      $delete = Cart::where('cart_p_id', $request->id)->where('cart_user_id', auth()->user()->id)->delete();

      if ($delete) {
        return response(1);
      } else {
        return response('Error, Try again Later');

      }


    }

  }







  public function Calculate(Request $request)
  {

    if ($request->ajax()) {


      if (auth()->check()) {

        $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;

        }

        $sum = 0;
        $get = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->where('cart_user_id', auth()->user()->id)->get();

        $total_num = count($get);

        foreach ($get as $key) {
          $sum += $key->p_price;
        }



        $total_amount = ceil($sum * $rate);
      } else {

        $total_num = 0;
        $total_amount = '0.00';
        $symbol = '$';
      }

      return response(['total_num' => $total_num, 'total_amount' => $total_amount, 'symbol' => $symbol]);


    }

  }



  public function cart()
  {

    $title = "Cart";

    // Mail::to(auth()->user()->email, auth()->user()->name)->send(new OrderMail(auth()->user()->name,12000 + 30, 20000,'SP_PK_05051196_OI1J', 'user'));
    // Mail::to(auth()->user()->email, auth()->user()->name)->send(new OrderMail(auth()->user()->name,12000 + 30, 20000,'SP_PK_05051196_OI1J', 'admin'));

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $total_amount = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->where('cart_user_id', auth()->user()->id)->sum('p_price');
    $carts = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->join('category', 'category.category_id', '=', 'p_cat_id')->where('cart_user_id', auth()->user()->id)->get();

    return view('pages.cart')->with('title', $title)->with('total_amount', $total_amount)->with('carts', $carts)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);

  }






  public function checkout()
  {

    $title = "Checkout";

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $total_amount = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->where('cart_user_id', auth()->user()->id)->sum('p_price');
    $carts = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->join('category', 'category.category_id', '=', 'p_cat_id')->where('cart_user_id', auth()->user()->id)->get();

    return view('pages.checkout')->with('title', $title)->with('total_amount', $total_amount)->with('carts', $carts)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);


  }


  public function pay(Request $request)
  {


    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $payment_code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $carts = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->join('category', 'category.category_id', '=', 'p_cat_id')->where('cart_user_id', auth()->user()->id)->get();

    $total_count = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->where('cart_user_id', auth()->user()->id)->count();

    $total_amount = Cart::join('packages', 'package_id', '=', 'cart.cart_p_id')->where('cart_user_id', auth()->user()->id)->sum('p_price');

    $new_total_amount = $total_amount * $rate;

    if ($request->payment_status == 'first payment' and $new_total_amount < 400) {

      Session::flash('error', 'Sorry 3-times payment apply only to payment of ' . $symbol . '400 and above Thanks!');

      return redirect('/user/checkout');
    }

    $half = $new_total_amount / 2;
    $first_payment = $new_total_amount / 3;

    if ($request->payment_status == 'full') {

      $char = (2.90 / 100) * $new_total_amount + 0.50;
    } else if ($request->payment_status == 'first payment') {
      $char = (2.90 / 100) * $first_payment + 0.50;
    } else {
      $char = (2.90 / 100) * $half + 0.50;
    }

    $charge = ceil($char) * $rate;



    if ($request->coupon_code != '') {

      $coupon_code = Coupon::where('code', $request->coupon_code)->where('usage', 'active')->get();

      if (count($coupon_code) != 1) {

        Session::flash('error', 'Invalid Coupon code / Used!');

        return redirect('/user/checkout');
      } else {

        foreach ($coupon_code as $c) {
          $code = $c->percentage;
        }

        $code_cal = ($code / 100) * $new_total_amount;
        $code_cal_new = ceil($code_cal);

      }

      if ($request->payment_status == 'full') {

        $amount = ceil($new_total_amount - $code_cal_new);
      } else if ($request->payment_status == 'first payment') {
        $amount = ceil($first_payment - $code_cal_new);
      } else {
        $amount = ceil($half - $code_cal_new);
      }




    } else {

      if ($request->payment_status == 'full') {

        $amount = ceil($new_total_amount);
      } else if ($request->payment_status == 'first payment') {
        $amount = ceil($first_payment);
      } else {
        $amount = ceil($half);
      }

    }


    $text = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ' . strtoupper('ABCDEFGHIJKLMNOPQRSTUVWXYZ') . rand();
    $text_shuff = str_shuffle($text);
    $half = substr($text_shuff, 7, 4);

    $order_id = 'SP_PK_' . date('hs') . '' . auth()->user()->id . '' . rand(1011, 5) . '_' . $half;



    //////////////////////////////////////////////////////////////////////////////////////////////

    Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
    $pay = Stripe\Charge::create([
      "amount" => $amount * 100,
      "currency" => $payment_code,
      "source" => $request->stripeToken,
      "description" => $order_id

    ]);

    //return dd($pay->status);
    //return $amount;
    //return dd($pay->balance_transaction);

    if ($pay->status == 'succeeded') {

      $order = new Orders;
      $order->order_user_id = auth()->user()->id;
      $order->order_unique_id = $order_id;
      $order->total_amount = $new_total_amount;
      $order->charges = $charge;
      $order->amount_paid = $amount;
      $order->selected = $total_count;
      if ($request->payment_status == 'first payment') {
        $order->payment_status = 'first payment';
      } else {
        $order->payment_status = $request->payment_status;
      }

      $order->order_status = 'processing';

      if ($request->coupon_code == '') {
        $order->coupon = '';
        $order->coupon_percentage = '';
        $order->coupon_amount = '';
      } else {

        $order->coupon = $request->coupon_code;
        $order->coupon_percentage = $code;
        $order->coupon_amount = $code_cal_new;
        Coupon::where('code', $request->coupon_code)->update(['usage' => 'used', 'user_id' => auth()->user()->id, 'order_id' => $order_id]);
      }


      $order->user_notify = 0;
      $order->admin_notify = 1;
      $save = $order->save();


      if ($save) {

        ///////////////////////////////////////////////////////////////
        foreach ($carts as $cart) {

          $orderDetail = new OrderDetails;
          $orderDetail->detail_order_id = $order_id;
          $orderDetail->detail_user_id = auth()->user()->id;
          $orderDetail->detail_p_id = $cart->package_id;
          $orderDetail->detail_price = $cart->p_price * $rate;
          $orderDetail->detail_cat_id = $cart->p_cat_id;
          $orderDetail->save();

          Cart::where('cart_id', $cart->cart_id)->delete();

        }
        //////////////////////////////////////////////////////////////////////////////


        $trans = new Transactions;
        $trans->tran_order_id = $order_id;
        $trans->tran_user_id = auth()->user()->id;
        $trans->amount = $amount;
        $trans->ref_id = $pay->balance_transaction;
        $trans->save();


        //////////////////////////////////////         

        if (auth()->user()->referred_by != '') {

          $admin = Admin::find(1);
          $referral_percentage = $admin->percentage;
          $get_user = User::where('referral_link', auth()->user()->referred_by)->get();

          foreach ($get_user as $user) {
            $user_id = $user->id;
            $balance = $user->wallet;
          }



          $get_user_order = Orders::where('order_user_id', auth()->user()->id)->get();

          if (count($get_user_order) == 1) {

            $r_cal = ($referral_percentage / 100) * $amount;
            $r_money = ceil($r_cal);
            $wallet = $r_money + $balance;

            $refer = new ReferralBonus;
            $refer->percentage = $referral_percentage;
            $refer->amount = $r_money;
            $refer->order_id = $order_id;
            $refer->referral = auth()->user()->id;
            $refer->referred_by = $user_id;
            $refer->user_notify = 1;
            $refer->admin_notify = 1;
            $refer->save();

            User::where('id', $user_id)->update(['wallet' => $wallet]);

          } else {
            //
          }


        }

        ////////////////////////////////////////////////////////
        Mail::to(auth()->user()->email, auth()->user()->name)->send(new OrderMail(auth()->user()->name, ceil($total_amount * $rate), $amount, $order_id, 'user'));

        // Mail::to('lasisisaheed5@gmail.com', 'Admin')->send(new OrderMail(auth()->user()->name,12000 + 30, 20000,'SP_PK_05051196_OI1J', 'user'));

        Mail::to('hello@swiftprofile.com', 'Admin')->send(new OrderMail(auth()->user()->name, ceil($total_amount * $rate), $amount, $order_id, 'admin'));
        ////////////////////////////////////////////////////////
        Session::flash('success', 'Your transaction was successful, Order ID ' . $order_id);

        return redirect('/user/cart');



      } else {

        Session::flash('error', 'Transaction Failed, Please Try Again Later!');

        return redirect('/user/checkout');

      }




    } else {

      Session::flash('error', 'Transaction Failed, Please Try Again Later!');

      return redirect('/user/checkout');

    }



  }





  public function record()
  {

    $title = "Record";

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $debt = Orders::orderBy('order_id', 'DESC')->where('order_user_id', auth()->user()->id)->where('payment_status','!=','full')->count();

    $orders = Orders::orderBy('order_id', 'DESC')->where('order_user_id', auth()->user()->id)->get();

    return view('pages.record')->with('title', $title)->with('orders', $orders)->with('code', $code)->with('rate', $rate)->with(['symbol'=>$symbol, 'debt'=>$debt]);
  }




  public function transactions()
  {

    $title = "Transaction";

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $transactions = Transactions::orderBy('transaction_id', 'DESC')->where('tran_user_id', auth()->user()->id)->get();

    return view('pages.transactions')->with('title', $title)->with('transactions', $transactions)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);

  }




  public function invoice($order_id)
  {

    $title = "Invoice";


    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $orders = Orders::where('order_unique_id', $order_id)->where('order_user_id', auth()->user()->id)->get();

    foreach ($orders as $key) {
      $id = $key->order_id;
    }

    // \QrCode::size(500)
//             ->format('png')
//             ->generate('Content of qr code will go here', public_path('images/qrcode.png'));

    $order = Orders::find($id);

    $order_details = OrderDetails::join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->join('category', 'category.category_id', '=', 'packages.p_cat_id')->where('detail_order_id', $order_id)->get();

    return view('pages.invoice')->with('title', $title)->with('order_id', $order_id)->with('order', $order)->with('order_details', $order_details)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);

  }




  public function start($order_id)
  {

    $title = "Start";



    //return $categories = Orders::join('order_details', 'orders.order_unique_id','=','order_details.detail_order_id')->join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->join('category', 'packages.p_cat_id', '=', 'category.category_id')->groupBy('category.category_id')->where('detail_order_id',$order_id)->select('category_id', 'category_name', 'order_unique_id')->with(['details'=> function ($query) {


    //   $query->join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->join('category', 'packages.p_cat_id', '=', 'category.category_id')->groupBy('detail_p_id'); 

    // }])->get();


    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $categories = Category::join('order_details', 'order_details.detail_cat_id', '=', 'category.category_id')->join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->groupBy('category.category_id')->where('detail_order_id', $order_id)->select('category_id', 'category_name', 'detail_order_id', DB::raw('SUM(detail_price) As amount'), DB::raw('count(detail_p_id) As selected'))->with([
      'cat_details' => function ($query) use ($order_id) {

        $query->join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->where('detail_order_id', $order_id);

      }
    ])->get();


    return view('pages.start')->with('title', $title)->with('categories', $categories)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);


  }






  public function balance($order_id)
  {
    $title = "Balance";

    //Mail::to(auth()->user()->email, auth()->user()->name)->send(new BalanceMail(auth()->user()->name,2000,'FKJLKFJK', 'user'));

    $orders = Orders::where('order_unique_id', $order_id)->where('order_user_id', auth()->user()->id)->get();

    foreach ($orders as $key) {
      $id = $key->order_id;
    }

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $order = Orders::find($id);

    return view('pages.balance')->with('title', $title)->with('order', $order)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);


  }



  public function balanceup(Request $request)
  {

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $order = Orders::find($request->order_id);
    $half = $order->total_amount / 2;
    $old_amount_paid = $order->amount_paid;
    $old_charges = $order->charges;
    $char = (2.90 / 100) * $half + 0.50;
    $charge = ceil($char);

    $amount = $half;
    $new_amount_paid = $amount + $old_amount_paid;
    $new_charges = $old_charges + $charge;

    //////////////////////////////////////////////////////////////////////////////////////////////

    Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
    $pay = Stripe\Charge::create([
      "amount" => $amount * 100,
      "currency" => $code,
      "source" => $request->stripeToken,
      "description" => $order->order_unique_id

    ]);

    if ($pay->status == 'succeeded') {

      $order->amount_paid = $new_amount_paid;
      $order->charges = $new_charges;
      $order->payment_status = 'full';
      $order->user_notify = 0;
      $order->admin_notify = 1;
      $save = $order->save();

      if ($save) {


        //////////////////////////////////////////////////////////////////////////////


        $trans = new Transactions;
        $trans->tran_order_id = $order->order_unique_id;
        $trans->tran_user_id = auth()->user()->id;
        $trans->amount = $amount;
        $trans->ref_id = $pay->balance_transaction;
        $trans->save();


        //////////////////////////////////////

        ////////////////////////////////////////////////////////
        Mail::to(auth()->user()->email, auth()->user()->name)->send(new BalanceMail(auth()->user()->name, $amount, $order->order_unique_id, 'user'));

        // Mail::to('lasisisaheed5@gmail.com', 'Admin')->send(new OrderMail(auth()->user()->name,12000 + 30, 20000,'SP_PK_05051196_OI1J', 'user'));

        Mail::to('hello@swiftprofile.com', 'Admin')->send(new BalanceMail(auth()->user()->name, $amount, $order->order_unique_id, 'admin'));
        ////////////////////////////////////////////////////////
        Session::flash('success', 'Your transaction was successful');
        return redirect('/user/invoice/' . $order->order_unique_id);

      } else {
        Session::flash('error', 'Transaction Failed, Please Try Again Later!');

        return redirect('/user/balance/' . $order->order_unique_id);
      }

    } else {

      Session::flash('error', 'Transaction Failed, Please Try Again Later!');

      return redirect('/user/balance/' . $order->order_unique_id);

    }



  }






  public function cv($category_id, $order_id)
  {

    $title = "Cv";


    $orders = Orders::where('order_unique_id', $order_id)->where('order_user_id', auth()->user()->id)->get();

    foreach ($orders as $key) {
      $id = $key->order_id;
    }


    $details = OrderDetails::join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->where('detail_cat_id', $category_id)->where('detail_order_id', $order_id)->get();

    $order = Orders::find($id);

    $uploaded_files = FileUpload::orderBy('file_upload_id', 'DESC')->where('cat_id', $category_id)->where('order_id', $order_id)->where('user_id', auth()->user()->id)->get();
    $admin_uploaded_files = AdminUploadFile::orderBy('admin_upload_file_id', 'DESC')->where('cat_id', $category_id)->where('order_id', $order_id)->where('status', 1)->get();

    $category = Category::find($category_id);
    return view('pages.cv')->with('title', $title)->with('category', $category)->with('order', $order)->with('details', $details)->with('uploaded_files', $uploaded_files)->with('admin_uploaded_files', $admin_uploaded_files);

  }




  public function uploadcvfile(Request $request)
  {

    if ($request->ajax()) {

      //   $doc = $request->file('file_name');
      // $ext = $doc->getClientOriginalExtension();
      // $new_name = date('YmD').'SP_PK_OPEN'.date('YmD').'Doc'.rand().'.'.$ext;

      $path = Storage::disk('s3')->put('CV_FILE_USER_TO_ADMIN', $request->file('file_name'));
      $path = Storage::disk('s3')->url($path);


      $new = new FileUpload;
      $new->user_id = auth()->user()->id;
      $new->cat_id = $request->cat_id;
      $new->order_id = $request->order_id;
      $new->file_name = $path;
      $new->desc = $request->desc;
      $save = $new->save();

      if ($save) {
        $cat = Category::find($request->cat_id);
        // $doc->move('assets/fileupload', $new_name);
        Mail::to('hello@swiftprofile.com', 'Admin')->send(new FileUploadMail(auth()->user()->name, $request->order_id, $cat->category_name));
        return response()->json('success');
      } else {

        return response()->json('Error, Please Try Again.');
      }




    }


  }






  public function deleteuploadcvfile(Request $request)
  {


    if ($request->ajax()) {


      $new = FileUpload::find($request->id);

      // \File::delete('assets/fileupload'.$new->file_name);
      $delete = $new->delete();

      if ($delete) {

        return response()->json('success');

      } else {

        return response()->json('Error, Try Later');

      }



    }
  }






  public function secondpayment($order_id)
  {
    $title = "Second Payment";

    //Mail::to(auth()->user()->email, auth()->user()->name)->send(new BalanceMail(auth()->user()->name,2000,'FKJLKFJK', 'user'));

    $orders = Orders::where('order_unique_id', $order_id)->where('order_user_id', auth()->user()->id)->get();

    foreach ($orders as $key) {
      $id = $key->order_id;
    }

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $order = Orders::find($id);

    return view('pages.secondpayment')->with('title', $title)->with('order', $order)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);


  }




  public function secondpaymentpay(Request $request)
  {

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $order = Orders::find($request->order_id);
    if ($order->coupon == '') {
      $three = $order->total_amount - $order->amount_paid;
    } else {

      $code_cal = ($order->coupon_percentage / 100) * $order->total_amount;
      $code_cal_new = ceil($code_cal);
      $amount_use = $order->total_amount - $code_cal_new;
      $three = $amount_use - $order->amount_paid;
    }
    $half = $three / 2;
    $old_amount_paid = $order->amount_paid;
    $old_charges = $order->charges;
    $char = (2.90 / 100) * $half + 0.50;
    $charge = ceil($char);

    $amount = $half;
    $new_amount_paid = $amount + $old_amount_paid;
    $new_charges = $old_charges + $charge;

    //////////////////////////////////////////////////////////////////////////////////////////////

    Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
    $pay = Stripe\Charge::create([
      "amount" => $amount * 100,
      "currency" => $code,
      "source" => $request->stripeToken,
      "description" => $order->order_unique_id

    ]);

    if ($pay->status == 'succeeded') {

      $order->amount_paid = $new_amount_paid;
      $order->charges = $new_charges;
      $order->payment_status = 'second payment';
      $order->user_notify = 0;
      $order->admin_notify = 1;
      $save = $order->save();

      if ($save) {


        //////////////////////////////////////////////////////////////////////////////


        $trans = new Transactions;
        $trans->tran_order_id = $order->order_unique_id;
        $trans->tran_user_id = auth()->user()->id;
        $trans->amount = $amount;
        $trans->ref_id = $pay->balance_transaction;
        $trans->save();


        //////////////////////////////////////

        ////////////////////////////////////////////////////////
        Mail::to(auth()->user()->email, auth()->user()->name)->send(new BalanceMail(auth()->user()->name, $amount, $order->order_unique_id, 'user'));

        // Mail::to('lasisisaheed5@gmail.com', 'Admin')->send(new OrderMail(auth()->user()->name,12000 + 30, 20000,'SP_PK_05051196_OI1J', 'user'));

        Mail::to('hello@swiftprofile.com', 'Admin')->send(new BalanceMail(auth()->user()->name, $amount, $order->order_unique_id, 'admin'));
        ////////////////////////////////////////////////////////
        Session::flash('success', 'Your transaction was successful');
        return redirect('/user/invoice/' . $order->order_unique_id);

      } else {
        Session::flash('error', 'Transaction Failed, Please Try Again Later!');

        return redirect('/user/balance/' . $order->order_unique_id);
      }

    } else {

      Session::flash('error', 'Transaction Failed, Please Try Again Later!');

      return redirect('/user/balance/' . $order->order_unique_id);

    }



  }








  public function thirdpayment($order_id)
  {
    $title = "Last Payment";

    //Mail::to(auth()->user()->email, auth()->user()->name)->send(new BalanceMail(auth()->user()->name,2000,'FKJLKFJK', 'user'));

    $orders = Orders::where('order_unique_id', $order_id)->where('order_user_id', auth()->user()->id)->get();

    foreach ($orders as $key) {
      $id = $key->order_id;
    }

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $order = Orders::find($id);

    return view('pages.thirdpayment')->with('title', $title)->with('order', $order)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);


  }





  public function thirdpaymentpay(Request $request)
  {

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $order = Orders::find($request->order_id);
    //   if ($order->coupon == '') {
    //    $three = $order->total_amount - $order->amount_paid;
    // }else{

    //   $code_cal = ($order->coupon_percentage/100) * $order->total_amount;
    //   $code_cal_new = ceil($code_cal);
    //   $amount_use = $order->total_amount - $code_cal_new;
    //    $three = $amount_use - $order->amount_paid;
    // }
    $half = $order->total_amount / 3;
    $old_amount_paid = $order->amount_paid;
    $old_charges = $order->charges;
    $char = (2.90 / 100) * $half + 0.50;
    $charge = ceil($char);

    $amount = $half;
    $new_amount_paid = $amount + $old_amount_paid;
    $new_charges = $old_charges + $charge;

    //////////////////////////////////////////////////////////////////////////////////////////////

    Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
    $pay = Stripe\Charge::create([
      "amount" => $amount * 100,
      "currency" => $code,
      "source" => $request->stripeToken,
      "description" => $order->order_unique_id

    ]);

    if ($pay->status == 'succeeded') {

      $order->amount_paid = $new_amount_paid;
      $order->charges = $new_charges;
      $order->payment_status = 'full';
      $order->user_notify = 0;
      $order->admin_notify = 1;
      $save = $order->save();

      if ($save) {


        //////////////////////////////////////////////////////////////////////////////


        $trans = new Transactions;
        $trans->tran_order_id = $order->order_unique_id;
        $trans->tran_user_id = auth()->user()->id;
        $trans->amount = $amount;
        $trans->ref_id = $pay->balance_transaction;
        $trans->save();


        //////////////////////////////////////

        ////////////////////////////////////////////////////////
        Mail::to(auth()->user()->email, auth()->user()->name)->send(new BalanceMail(auth()->user()->name, $amount, $order->order_unique_id, 'user'));

        // Mail::to('lasisisaheed5@gmail.com', 'Admin')->send(new OrderMail(auth()->user()->name,12000 + 30, 20000,'SP_PK_05051196_OI1J', 'user'));

        Mail::to('hello@swiftprofile.com', 'Admin')->send(new BalanceMail(auth()->user()->name, $amount, $order->order_unique_id, 'admin'));
        ////////////////////////////////////////////////////////
        Session::flash('success', 'Your transaction was successful');
        return redirect('/user/invoice/' . $order->order_unique_id);

      } else {
        Session::flash('error', 'Transaction Failed, Please Try Again Later!');

        return redirect('/user/balance/' . $order->order_unique_id);
      }

    } else {

      Session::flash('error', 'Transaction Failed, Please Try Again Later!');

      return redirect('/user/balance/' . $order->order_unique_id);

    }



  }






  public function package($name)
  {

    $title = $name;

    $contents = CourseOverview::join('packages', 'packages.package_id', '=', 'course_overview.package_id')->orderBy('course_overview_id', 'DESC')->where('p_name', $name)->where('p_cat_id', 1)->get();

    foreach ($contents as $con) {
      $package_id = $con->package_id;
      $course_id = $con->course_overview_id;
    }

    $overview = CourseOverview::find($course_id);
    $package = Packages::find($package_id);

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }

    $date = date('Y-m-d');

    $calenders = Calender::join('packages', 'package_id', '=', 'c_p_id')->where('status', 'active')->where('c_p_id', $package->package_id)->where('starting_date', '>', $date)->with([
      'times' => function ($query) {

        $query->where('time_status', 'active');

      }
    ])->get();


    return view('pages.package')->with(['title' => $title, 'overview' => $overview, 'package' => $package, 'code' => $code, 'rate' => $rate, 'symbol' => $symbol, 'calenders' => $calenders]);


  }



  ///////////////////////////////////////////////////////////


  public function brint_v1($cat_id, $order_id)
  {

    $title = "Brint v1";

    $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

    foreach ($systems as $sys) {

      $symbol = $sys->payment_symbol;
      $code = $sys->payment_code;
      $rate = $sys->rate;

    }
    $orders = Orders::where('order_unique_id', $order_id)->where('order_user_id', auth()->user()->id)->get();

    foreach ($orders as $key) {
      $id = $key->order_id;
    }


    $order = Orders::find($id);

    $order_details = OrderDetails::join('packages', 'packages.package_id', '=', 'order_details.detail_p_id')->join('category', 'category.category_id', '=', 'packages.p_cat_id')->where('p_cat_id', $cat_id)->where('detail_order_id', $order_id)->with([
      'brintRegs' => function ($query) {

        $query->join('packages', 'packages.package_id', '=', 'brint_reg.b_p_id')->join('orders', 'orders.order_unique_id', '=', 'brint_reg.b_order_id')->where('order_user_id', auth()->user()->id);

      }
    ])->get();


    //Mail::to(auth()->user()->email, auth()->user()->name)->send(new BrintRegMail(1,1,1,'FJKLDJKLJDF',1,1,'user'));

    return view('pages.brint_v1')->with(['title' => $title, 'order' => $order, 'order_details' => $order_details, 'symbol' => $symbol, 'code' => $code, 'rate' => $rate]);

  }




  public function fetchcalender(Request $request)
  {

    if ($request->ajax()) {

      $date = date('Y-m-d');
      $calender = Calender::where('c_p_id', $request->package_id)->where('status', 'active')->get();

      return response($calender);


    }

  }




  public function fetchtime(Request $request)
  {
    if ($request->ajax()) {

      $time = CalenderTime::where('time_c_id', $request->calender_id)->where('time_status', 'active')->get();

      return response($time);

    }

  }



  public function brintsetup(Request $request)
  {

    if ($request->ajax()) {


      $check = BrintReg::where('b_p_id', $request->package_id)->where('b_order_id', $request->order_id)->count();

      if ($check > 0) {
        return response(1);
      } else {

        $new = new BrintReg;
        $new->b_p_id = $request->package_id;
        $new->b_c_id = $request->category_id;
        $new->b_order_id = $request->order_id;
        $new->b_calender_id = $request->calender_id;
        $new->b_time_id = 1;
        $save = $new->save();

        if ($save) {
          Mail::to(auth()->user()->email, auth()->user()->name)->send(new BrintRegMail(auth()->user()->id, $request->package_id, $request->category_id, $request->order_id, $request->calender_id, $request->time_id, 'user'));
          Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new BrintRegMail(auth()->user()->id, $request->package_id, $request->category_id, $request->order_id, $request->calender_id, $request->time_id, 'admin'));
          return response(1);
        } else {
          return response('Error, Try Again');
        }


      }

    }

  }













































}