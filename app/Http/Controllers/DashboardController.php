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

    $referral = 'SP_RF_'.''.rand().''.auth()->user()->id;

        if (auth()->user()->referral_link == '') {
              $user = User::find(auth()->user()->id);
            $user->referral_link = $referral;
            $user->wallet = 0;
            $user->icon = 'noimage.jpg';
            $user->save();
        }else{

        }


        if (auth()->user()->account_status == 'inactive' AND auth()->user()->sent_number == 0) {

        Mail::to(auth()->user()->email, auth()->user()->email)->send(new UserWelcomeMail(auth()->user()->email,auth()->user()->id,auth()->user()->verification_code,'reg_page', 'first'));

            $user = User::find(auth()->user()->id);
            $user->sent_number = 1;
            $user->save();

        }else if (auth()->user()->account_status == 'inactive' AND auth()->user()->sent_number > 0) {


Mail::to(auth()->user()->email, auth()->user()->email)->send(new UserWelcomeMail(auth()->user()->email,auth()->user()->id,auth()->user()->verification_code,'reg_page', 'more'));            
            
        }else{



        }

          $systems = PaymentSystem::where('abbr',auth()->user()->country_name)->get();

    foreach ($systems as $sys) {
        
        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;

    }


        $referred = User::where('referred_by', auth()->user()->id)->count();
        $orders = Orders::where('order_user_id', auth()->user()->id)->count();
        $coupon = Coupon::where('user_id', auth()->user()->id)->count();

        return view('pages.index')->with(['title' => $title, 'referred' => $referred, 'coupon' => $coupon, 'orders' => $orders,'symbol'=> $symbol,'code'=>$code,'rate'=>$rate]);
    }




    public function passwordreset(){

        $title = "Password Reset";

        return view('pages.passwordreset')->with('title', $title);
    }





    public function resetpassword(Request $request){

        if ($request->ajax()) {
            



if (Auth::validate(['email' => auth()->user()->email, 'password' => $request->old_password]))

{

        $update = User::find(auth()->user()->id);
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



    public function verify($code,$id){


    $user = User::find(auth()->user()->id);
    $user->account_status = 'active';
    $user->save();

    return redirect('/user/dashboard')->with('success', 'Congratulation, Your account has been verified.');


}






    public function profilesettings(){

        $title = "Profile Settings";

        return view('pages.profilesettings')->with('title', $title);

    }




    public function updateprofile(Request $request){

        if ($request->ajax()) {
            

                $user = User::find(auth()->user()->id);
                $user->name = $request->name; 

                if ($request->email != $user->email) {

                       $user->email = $request->email;
                $user->account_status = 'inactive';
                
                   }else{


                   }   
                
                $user->phone_no = $request->phone_no;
                $user->country_name = $request->country_name;
                $save =  $user->save();


               if ($save) {

                return response()->json('success');
                
               }else{

                return response()->json('Error, Please Try Again.');

               }




        }
    }





public function profile(){

  $title = "Profile";


      $systems = PaymentSystem::where('abbr',auth()->user()->country_name)->get();

    foreach ($systems as $sys) {
        
        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;

    }


 $coupon = Coupon::join('orders', 'coupon.code', '=', 'orders.coupon')->where('user_id',auth()->user()->id)->select('*', 'orders.created_at As time_created')->get();

  $referral = ReferralBonus::join('users', 'users.id', '=', 'referral_bonus.referral')->where('referral_bonus.referred_by',auth()->user()->id)->select('*', 'referral_bonus.created_at As time_created')->get();

  $icons = Icons::where('icon_name','!=',auth()->user()->icon)->get();

  return view('pages.profile')->with('title', $title)->with('coupon',$coupon)->with('referral',$referral)->with('icons',$icons)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol);

}






public function changeavatar(Request $request){


        if ($request->ajax()) {


            $update = User::find(auth()->user()->id);
            
              $update->icon = $request->icon;
            $save = $update->save();

            if ($save) {

            return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }
        
            

        }
    }










}
