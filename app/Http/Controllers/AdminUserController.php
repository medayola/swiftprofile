<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
use App\PaymentSystem;

class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(){

    	$title = "Users";

    // $users = User::join('payment_system','payment_system.abbr', '=','users.country_name')->orderBy('id','DESC')->select('*', 'users.created_at As time_created')->with('consulted')->get();

    	return view('AdminPages.user')->with(['title' => $title]);

    }


    public function delete(Request $request){

    	if ($request->ajax()) {
    	

    		$user = User::find($request->id);
    		$delete = $user->delete();

    		if ($delete) {
    		
            return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }

    	}

    }



    public function account($id){

    	$title = "User Account";
    	$user = User::find($id);

        $systems = PaymentSystem::where('abbr',$user->country_name)->get();

    foreach ($systems as $sys) {
        
        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;

    }

    	$coupon = Coupon::join('orders', 'coupon.code', '=', 'orders.coupon')->where('user_id',$id)->select('*', 'orders.created_at As time_created')->get();
$orders = Orders::orderBy('order_id', 'DESC')->where('order_user_id',$id)->get();
  $referral = ReferralBonus::join('users', 'users.id', '=', 'referral_bonus.referral')->where('referral_bonus.referred_by',$id)->select('*', 'referral_bonus.created_at As time_created')->get();

  return view('AdminPages.account')->with('title', $title)->with('coupon',$coupon)->with('referral',$referral)->with('user',$user)->with('orders', $orders)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);


    }






    public function updateaccount(Request $request){

        if ($request->ajax()) {
            

                $user = User::find($request->user_id);
                $user->name = $request->name; 

                if ($request->email != $user->email) {

                       $user->email = $request->email;
                $user->account_status = 'inactive';
                
                   }else{


                   }   
                
                $user->phone_no = $request->phone_no;
                $user->country_name = $request->country_name;

                if ($request->password == '') {
                	
                }else{

                	$user->password = bcrypt($request->password);

                }
                $save =  $user->save();


               if ($save) {

                return response()->json('success');
                
               }else{

                return response()->json('Error, Please Try Again.');

               }




        }
    }






public function fetchUsers(Request $request){

    if ($request->ajax()) {
        
        $users = User::join('payment_system','payment_system.abbr', '=','users.country_name')->orderBy('id','DESC')->select('*', 'users.created_at As time_created')->with('consulted')->get();

        return response($users);
    }
}









public function noOrderRecordUsers(){


    $title = "no Order Record Users";

    $no_order_record_users = User::doesnthave('orders')->get();

    return view('AdminPages.user.noOrderRecordUsers')->with(['no_order_record_users'=>$no_order_record_users,'title'=>$title]);
}








}
