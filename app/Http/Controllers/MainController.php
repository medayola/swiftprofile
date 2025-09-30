<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Mail;
use DB;
use App\Mail\ContactUsMail;
use App\Testimony;
use App\Packages;
use App\Category;
use App\Cart;
use App\User;
use App\PaymentSystem;
use App\CourseOverview;
use App\Calender;
use App\CalenderTime;
use App\TrtgEvent;
use App\Mail\TrgtEventMail;
use App\Mail\resetPasswordMail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use App\Mail\CoreManualPaymentMail;

class MainController extends Controller
{



  public function index()
  {

    $geoAPIKey = config('app.geo_key_id');

    $title = "Ultimate platform to build strong profile for #Tech jobs in the UK, Ireland and Germany.";
    // $users = User::take(2)->get();
    // foreach ($users as $us) {
    //   Mail::to($us->email, $us->name)->send(new ContactUsMail($us->name, $us->email, 5234234, 'adsfa', 'user'));
    // }
    //$xml = simplexml_load_file("http://www.geoplugin.net/xml.gp?ip=" . getRealIpAddr());
    //$xml->geoplugin_countryName
    //print_r($xml);
    //      echo "<pre>";
    // foreach ($xml as $key => $value)
    // {
    //     echo $key , "= " , $value ,  " \n" ;
    // }
    // echo "</pre>";

    $testimonys = Testimony::take(6)->inRandomOrder()->get();
    $category = Category::where('status', 'active')->get();
    $code = '';
    $rate = '';
    $symbol = '';

    if (auth()->check()) {

      $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

      foreach ($systems as $sys) {

        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;
      }
    } else {


      // $xml = simplexml_load_file("http://www.geoplugin.net/xml.gp?ip=" . getRealIpAddr());
      // $systems = PaymentSystem::where('abbr', $xml->geoplugin_countryCode)->get();
      //$xml = "US";
      $ip = getRealIpAddr();

      // if($ip != '127.0.0.1'){
      //   $ip = $ip;
      // }else{
      //   $ip = '102.89.24.56';
      // }
      // $xml = json_decode(file_get_contents("http://ipinfo.io/{$ip}/json"));
      // $strArray = explode('/', $xml->timezone);

      $xml = json_decode(file_get_contents("https://api.ipgeolocation.io/ipgeo?apiKey=$geoAPIKey&ip=$ip"));



      $systems = PaymentSystem::where('abbr', $xml->country_code2)->get();

      if (count($systems) > 0) {

        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      } else if ($xml->continent_name == 'Africa') {

        $systems = PaymentSystem::where('abbr', 'US')->get();
        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      } else {

        $systems = PaymentSystem::where('abbr', 'GB')->get();
        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      }
    }

    $countries = PaymentSystem::orderBy('country_name', 'ASC')->get();
    $page = 'home';


    return view('MainPages.index')->with('title')->with('testimonys', $testimonys)->with('category', $category)->with('code', $code)->with('rate', $rate)->with('symbol', $symbol)->with('countries', $countries)->with('page', $page);
  }




  public function under()
  {

    $title = "Coming Soon ...";

    return view('MainPages.under');
  }


  public function contactuspost(Request $request)
  {

    if ($request->ajax()) {

      // $s_key = '6LeqoVoeAAAAAM1ASY-3ieS7CnEP129LXL_FWfCW';
      $res = 'g-recaptcha-response';
      // $res_key = $request->$res;
      // $ip = $_SERVER['REMOTE_ADDR'];
      // $url = "https://www.google.com/recaptcha/api/siteverify?secret=$s_key&response=$res_key&remoteip=$id";

      if ($request->$res == '') {

        return response()->json("Please, Kindly prove you`re human being by ticking the RECAPTCHA field.");
      } else {


        Mail::to($request->email, $request->name)->send(new ContactUsMail($request->email, $request->name, $request->phone_no, $request->msg, 'user'));

        Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new ContactUsMail($request->email, $request->name, $request->phone_no, $request->msg, 'admin'));

        return response()->json(1);
      }
    }
  }





  public function fetchPackages(Request $request)
  {

    if ($request->ajax()) {


      if ($request->p_name == '' and $request->p_cat_id != '') {


        if (auth()->check()) {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_cat_id', $request->p_cat_id)->where('p_status', 'active')->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', auth()->user()->id);
            }
          ])->orderBy('special', 'ASC')->take(8)->get();
        } else {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_cat_id', $request->p_cat_id)->where('p_status', 'active')->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', 0);
            }
          ])->orderBy('special', 'ASC')->take(8)->get();
        }
      } else if ($request->p_name != '' and $request->p_cat_id == '') {



        if (auth()->check()) {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->where('p_name', 'LIKE', "%{$request->p_name}%")->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', auth()->user()->id);
            }
          ])->orderBy('special', 'ASC')->take(8)->get();
        } else {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->where('p_name', 'LIKE', "%{$request->p_name}%")->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', 0);
            }
          ])->orderBy('special', 'ASC')->take(8)->get();
        }
      } else if ($request->p_name != '' and $request->p_cat_id != '') {



        if (auth()->check()) {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->where('p_name', 'LIKE', "%{$request->p_name}%")->where('p_cat_id', $request->p_cat_id)->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', auth()->user()->id);
            }
          ])->orderBy('special', 'ASC')->take(8)->get();
        } else {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->where('p_name', 'LIKE', "%{$request->p_name}%")->where('p_cat_id', $request->p_cat_id)->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', 0);
            }
          ])->orderBy('special', 'ASC')->take(8)->get();
        }
      } else {


        if (auth()->check()) {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', auth()->user()->id);
            }
          ])->orderBy('special', 'ASC')->take(8)->get();
        } else {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->with([
            'usercart' => function ($query) {

              $query->where('cart_user_id', 0);
            }
          ])->orderBy('special', 'ASC')->take(8)->get();
        }
      }




      return response($packages);
    }
  }









  public function addTocart(Request $request)
  {

    if ($request->ajax()) {



      if (auth()->check()) {

        $check = count(Cart::where('cart_p_id', $request->id)->where('cart_user_id', auth()->user()->id)->get());

        if ($check > 0) {
          return response()->json(1);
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
      } else {

        return response(2);
      }
    }
  }









  public function logMeIn(Request $request)
  {

    if ($request->ajax()) {


      if (Auth::attempt(['email' => $request->login_email, 'password' => $request->login_password])) {
        // Authentication passed...
        //return redirect()->intended('dashboard');

        return response(1);
      } else {

        return response('You have provided combinations of wrong email or password!');
      }
    }
  }








  public function RegisterMe(Request $request)
  {

    if ($request->ajax()) {

      $check_email = count(User::where('email', $request->register_email)->get());
      $check_phone = count(User::where('phone_no', $request->register_phone_no)->get());

      // else if ($request->register_password_again == '') {
      //   return response()->json('Password Again field is required!');
      // } else if ($request->register_password != $request->register_password_again) {
      //   return response()->json('Password do not match !');
      // }

      // return response($request->register_password_again);
      if ($request->register_name == '') {
        return response()->json('Name field is required!');
      } else if ($request->register_email == '') {
        return response()->json('Email field is required!');
      } else if ($request->register_phone_no == '') {
        return response()->json('Phone Number field is required!');
      } else if ($request->register_country_name == '') {
        return response()->json('Country field is required!');
      } else if ($request->register_password == '') {
        return response()->json('Password field is required!');
      } else if ($check_email > 0) {
        return response()->json('Email has been taken !');
      } else if ($check_phone > 0) {
        return response()->json('Phone Number has been taken !');
      } else if (strpos($request->register_name, '.') !== false) {
        return response()->json('You cannot use the sign .');
      } else if (strpos($request->register_name, 'http') !== false) {
        return response()->json('You cannot use http in your name');
      } else if (strpos($request->register_name, 'https') !== false) {
        return response()->json('You cannot use https in your name');
      } else if (strpos($request->register_name, '@') !== false) {
        return response()->json('You cannot use @ in your name');
      } else if (strpos($request->name, '.ru') !== false) {
        return response()->json('You cannot use .ru in your name');
      } else if (strpos($request->register_email, '.ru') !== false) {
        return response()->json('You cannot use .ru in your email');
      } else if (strpos($request->register_email, 'http') !== false) {
        return response()->json('You cannot use http in your email');
      } else if (strpos($request->register_phone_no, 'http') !== false) {
        return response()->json('You cannot use http in your phone');
      } else if (strpos($request->register_phone_no, '.') !== false) {
        return response()->json('You cannot use . in your phone');
      } else if (strpos($request->register_country_name, '.') !== false) {
        return response()->json('You cannot use . in your country');
      } else if (strpos($request->register_country_name, 'http') !== false) {
        return response()->json('You cannot use http in your country');
      } else if (strpos($request->referred_by, '.') !== false) {
        return response()->json('You cannot use . in your referred_by');
      } else if (strpos($request->referred_by, 'http') !== false) {
        return response()->json('You cannot use http in your referred_by');
      } else if ($request->register_phone_no != true) {
        return response()->json('Phone number must be integer !');
      } else {

        $new = new User;
        $new->name = $request->register_name;
        $new->email = $request->register_email;
        $new->icon = 'https://spbrintvideos.s3.eu-west-1.amazonaws.com/Avatars/noimage.jpg';
        $new->phone_no = $request->register_phone_no;
        $new->country_name = $request->register_country_name;
        $new->password = bcrypt($request->register_password);
        $new->account_status = 'inactive';
        $new->wallet = 0;
        $new->referral_link = '';
        if ($request->referred_by == '') {
          $new->referred_by = '';
        } else {

          $new->referred_by = $request->referred_by;
        }

        $new->verification_code = md5($request->register_email);
        $new->sent_number = 0;
        $save = $new->save();

        if ($save) {

          if (Auth::attempt(['email' => $request->register_email, 'password' => $request->register_password])) {
            // Authentication passed...
            //return redirect()->intended('dashboard');

            return response()->json(1);
          } else {

            return response()->json('Error, Try again later');
          }
        } else {


          return response()->json('Error, Try again later');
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

      $geoAPIKey = config('app.geo_key_id');

      $code = '';
      $rate = '';
      $symbol = '';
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


        // $xml = simplexml_load_file("http://www.geoplugin.net/xml.gp?ip=" . getRealIpAddr());
        // $systems = PaymentSystem::where('abbr', $xml->geoplugin_countryCode)->get();

        //$xml = "US";
        $ip = getRealIpAddr();
      //   if($ip != '127.0.0.1'){
      //   $ip = $ip;
      // }else{
      //   $ip = '102.89.24.56';
      // }
        // $xml = json_decode(file_get_contents("http://ipinfo.io/{$ip}/json"));
        // $strArray = explode('/', $xml->timezone);
        $xml = json_decode(file_get_contents("https://api.ipgeolocation.io/ipgeo?apiKey=$geoAPIKey&ip=$ip"));

        $systems = PaymentSystem::where('abbr', $xml->country_code2)->get();

        if (count($systems) > 0) {

          foreach ($systems as $sys) {

            $symbol = $sys->payment_symbol;
            $code = $sys->payment_code;
            $rate = $sys->rate;
          }
        } else if ($xml->continent_name == 'Africa') {

          $systems = PaymentSystem::where('abbr', 'US')->get();
          foreach ($systems as $sys) {

            $symbol = $sys->payment_symbol;
            $code = $sys->payment_code;
            $rate = $sys->rate;
          }
        } else {

          $systems = PaymentSystem::where('abbr', 'GB')->get();
          foreach ($systems as $sys) {

            $symbol = $sys->payment_symbol;
            $code = $sys->payment_code;
            $rate = $sys->rate;
          }
        }

        $total_num = 0;
        $total_amount = '0.00';
        // $symbol = '$';
      }

      return response(['total_num' => $total_num, 'total_amount' => $total_amount, 'symbol' => $symbol]);
    }
  }




  public function fetchcountries(Request $request)
  {

    if ($request->ajax()) {


      $countries = PaymentSystem::orderBy('country_name', 'ASC')->get();

      return response($countries);
    }
  }





  public function packages()
  {

    $geoAPIKey = config('app.geo_key_id');

    $title = "Packages";
    $page = "packages";

    $code = '';
    $rate = '';
    $symbol = '';
    if (auth()->check()) {

      $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

      foreach ($systems as $sys) {

        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;
      }
    } else {

      // $xml = simplexml_load_file("http://www.geoplugin.net/xml.gp?ip=" . getRealIpAddr());
      // $systems = PaymentSystem::where('abbr', $xml->geoplugin_countryCode)->get();

      //$xml = "US";
      $ip = getRealIpAddr();
      // if($ip != '127.0.0.1'){
      //   $ip = $ip;
      // }else{
      //   $ip = '102.89.24.56';
      // }
      // $xml = json_decode(file_get_contents("http://ipinfo.io/{$ip}/json"));
      // $strArray = explode('/', $xml->timezone);
      $xml = json_decode(file_get_contents("https://api.ipgeolocation.io/ipgeo?apiKey=$geoAPIKey&ip=$ip"));

      $systems = PaymentSystem::where('abbr', $xml->country_code2)->get();

      if (count($systems) > 0) {

        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      } else if ($xml->continent_name == 'Africa') {

        $systems = PaymentSystem::where('abbr', 'US')->get();
        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      } else {

        $systems = PaymentSystem::where('abbr', 'GB')->get();
        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      }
    }



    // function getRealIpAddr()
    // {
    //   if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    //   {
    //     $ip=$_SERVER['HTTP_CLIENT_IP'];
    //   }
    //   elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    //   {
    //     $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    //   }
    //   else
    //   {
    //     $ip=$_SERVER['REMOTE_ADDR'];
    //   }
    //   return $ip;
    // }


    $countries = PaymentSystem::orderBy('country_name', 'ASC')->get();
    $category = Category::where('status', 'active')->get();
    return view('MainPages.packages')->with(['title' => $title, 'category' => $category, 'code' => $code, 'rate' => $rate, 'symbol' => $symbol, 'page' => $page, 'countries' => $countries]);
  }






  public function fetchPackages_page(Request $request)
  {

    if ($request->ajax()) {


      if ($request->p_name == '' and $request->p_cat_id != '') {


        if (auth()->check()) {

          $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_cat_id', $request->p_cat_id)->where('p_status', 'active')->with([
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







  public function package($name)
  {

    $geoAPIKey = config('app.geo_key_id');
    $title = $name;
    $page = "packages";

    $code = '';
    $rate = '';
    $symbol = '';

    if (auth()->check()) {

      $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

      foreach ($systems as $sys) {

        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;
      }
    } else {

      // $xml = simplexml_load_file("http://www.geoplugin.net/xml.gp?ip=" . getRealIpAddr());
      // $systems = PaymentSystem::where('abbr', $xml->geoplugin_countryCode)->get();

      //$xml = "US";
      // $systems = PaymentSystem::where('abbr', 'US')->get();
      $ip = getRealIpAddr();
      // if($ip != '127.0.0.1'){
      //   $ip = $ip;
      // }else{
      //   $ip = '102.89.24.56';
      // }
      // $xml = json_decode(file_get_contents("http://ipinfo.io/{$ip}/json"));
      // $strArray = explode('/', $xml->timezone);
      //if($ip != '127.0.0.1'){

      $xml = json_decode(file_get_contents("https://api.ipgeolocation.io/ipgeo?apiKey=$geoAPIKey&ip=$ip"));

   //}else{
    //   $xml = json_decode(file_get_contents("https://api.ipgeolocation.io/ipgeo?apiKey=$geoAPIKey&ip="));
    // }

      $systems = PaymentSystem::where('abbr', $xml->country_code2)->get();

      if (count($systems) > 0) {

        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      } else if ($xml->continent_name == 'Africa') {

        $systems = PaymentSystem::where('abbr', 'US')->get();
        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      } else {

        $systems = PaymentSystem::where('abbr', 'GB')->get();
        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      }
    }



    // function getRealIpAddr()
    // {
    //   if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    //   {
    //     $ip=$_SERVER['HTTP_CLIENT_IP'];
    //   }
    //   elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    //   {
    //     $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    //   }
    //   else
    //   {
    //     $ip=$_SERVER['REMOTE_ADDR'];
    //   }
    //   return $ip;
    // }

    $contents = CourseOverview::join('packages', 'packages.package_id', '=', 'course_overview.package_id')->orderBy('course_overview_id', 'DESC')->where('p_name', $name)->where('p_cat_id', 1)->get();

    foreach ($contents as $con) {
      $package_id = $con->package_id;
      $course_id = $con->course_overview_id;
    }

    $overview = CourseOverview::find($course_id);
    $package = Packages::find($package_id);
    $date = date('Y-m-d');

    $calenders = Calender::join('packages', 'package_id', '=', 'c_p_id')->where('status', 'active')->where('c_p_id', $package->package_id)->where('starting_date', '>', $date)->with([
      'times' => function ($query) {

        $query->where('time_status', 'active');
      }
    ])->get();
    $countries = PaymentSystem::orderBy('country_name', 'ASC')->get();
    return view('MainPages.package')->with(['title' => $title, 'overview' => $overview, 'package' => $package, 'code' => $code, 'rate' => $rate, 'symbol' => $symbol, 'calenders' => $calenders, 'page' => $page, 'countries' => $countries]);
  }






  public function isOnline(Request $request)
  {

    if ($request->ajax()) {

      if (auth()->check()) {

        return response(1);
      } else {

        return response(2);
      }
    }
  }






  public function trtgEvent()
  {

    $title = "TRTG EVENT";

    return view('trtg.event')->with(['title' => $title]);
  }


  public function eventForm(Request $request)
  {
    if ($request->ajax()) {

      $check_email = TrtgEvent::where('email', $request->email)->count();
      $check_phone = TrtgEvent::where('phone_no', $request->phone_no)->count();

      if ($check_email > 0) {
        return response()->json('Email Address has been Taken!!');
      } elseif ($check_phone > 0) {
        return response()->json('Phone Number has been Taken!!');
      } else {

        $new = new TrtgEvent;
        $new->name = $request->name;
        $new->email = $request->email;
        $new->phone_no = $request->phone_no;
        $new->school_name = $request->school_name;
        $new->country_name = $request->country_name;

        if ($new->save()) {

          Mail::to($request->email, $request->name)->send(new TrgtEventMail($request->name, 'user'));

          Mail::to('support@swiftprofile.com', 'SwiftProfile')->send(new TrgtEventMail($request->name, 'admin'));
          return response()->json(1);
        } else {
          return response()->json('Error, Try Again Later!!');
        }
      }
    }
  }





  public function locationChanger(Request $request)
  {
    if ($request->ajax()) {

      $geoAPIKey = config('app.geo_key_id');

      if (auth()->check()) {
        //$ip = getRealIpAddr();
        // $xml = json_decode(file_get_contents("https://api.ipgeolocation.io/ipgeo?apiKey=$geoAPIKey&ip=$ip"));

        // if ($xml->country_code2 != auth()->user()->country_name and $xml->country_code2 != '') {
        //   //User::where('id', auth()->user()->id)->update(['country_name' => $xml->country_code2]);
        // } else {
        //   //
        // }
      } else {
        //
      }
    }
  }


  public function contactus()
  {

    $title = 'Contact Us';
    $page = 'contact';

    return view('MainPages.contactus')->with(['title' => $title, 'page' => $page]);
  }


  public function aboutus()
  {

    $title = 'About Us';
    $page = 'about';

    return view('MainPages.aboutus')->with(['title' => $title, 'page' => $page]);
  }



  public function Career()
  {

    $title = 'Career Consulting';
    $page = 'services';

    return view('MainPages.Career')->with(['title' => $title, 'page' => $page]);
  }




  public function Interview()
  {

    $title = 'Interview Preparation';
    $page = 'services';

    return view('MainPages.Interview')->with(['title' => $title, 'page' => $page]);
  }



  public function Tech()
  {

    $title = 'Break into Tech';
    $page = 'services';

    return view('MainPages.Tech')->with(['title' => $title, 'page' => $page]);
  }





  public function search($name)
  { 

    $geoAPIKey = config('app.geo_key_id');

    $title = "Search";
    $page = "search";

    $code = '';
    $rate = '';
    $symbol = '';
    if (auth()->check()) {

      $systems = PaymentSystem::where('abbr', auth()->user()->country_name)->get();

      foreach ($systems as $sys) {

        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;
      }
    } else {

      // $xml = simplexml_load_file("http://www.geoplugin.net/xml.gp?ip=" . getRealIpAddr());
      // $systems = PaymentSystem::where('abbr', $xml->geoplugin_countryCode)->get();

      //$xml = "US";
      // $systems = PaymentSystem::where('abbr', 'US')->get();
      $ip = getRealIpAddr();
      // if($ip != '127.0.0.1'){
      //   $ip = $ip;
      // }else{
      //   $ip = '102.89.24.56';
      // }
      // $xml = json_decode(file_get_contents("http://ipinfo.io/{$ip}/json"));
      // $strArray = explode('/', $xml->timezone);
      $xml = json_decode(file_get_contents("https://api.ipgeolocation.io/ipgeo?apiKey=$geoAPIKey&ip=$ip"));

      $systems = PaymentSystem::where('abbr', $xml->country_code2)->get();

      if (count($systems) > 0) {

        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      } else if ($xml->continent_name == 'Africa') {

        $systems = PaymentSystem::where('abbr', 'US')->get();
        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      } else {

        $systems = PaymentSystem::where('abbr', 'GB')->get();
        foreach ($systems as $sys) {

          $symbol = $sys->payment_symbol;
          $code = $sys->payment_code;
          $rate = $sys->rate;
        }
      }
    }



    // function getRealIpAddr()
    // {
    //   if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    //   {
    //     $ip=$_SERVER['HTTP_CLIENT_IP'];
    //   }
    //   elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    //   {
    //     $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    //   }
    //   else
    //   {
    //     $ip=$_SERVER['REMOTE_ADDR'];
    //   }
    //   return $ip;
    // }


    $countries = PaymentSystem::orderBy('country_name', 'ASC')->get();
    $category = Category::where('status', 'active')->get();
    return view('MainPages.search')->with(['title' => $title, 'category' => $category, 'code' => $code, 'rate' => $rate, 'symbol' => $symbol, 'page' => $page, 'countries' => $countries, 'name' => $name]);
  }





  public function signup(Request $request)
  {

    if ($request->ajax()) {

      // $res = 'g-recaptcha-response';
      // else if ($request->res != '') {
      //   return response()->json('RECAPTCHA field is required!');
      // }

      // else if ($request->password_confirmation == '') {
      //   return response()->json('Password Again field is required!');
      // } else if ($request->password != $request->password_confirmation) {
      //   return response()->json('Password do not match !');
      // }

      $check_email = User::where('email', $request->email)->count();
      $check_phone = User::where('phone_no', $request->phone_no)->count();

      //return response()->json($request->res);

      if ($request->name == '') {
        return response()->json('Name field is required!');
      } else if ($request->email == '') {
        return response()->json('Email field is required!');
      } else if ($request->phone_no == '') {
        return response()->json('Phone Number field is required!');
      } else if ($request->country_name == '') {
        return response()->json('Country field is required!');
      } else if ($request->password == '') {
        return response()->json('Password field is required!');
      } else if ($check_email > 0) {
        return response()->json('Email has been taken !');
      } else if ($check_phone > 0) {
        return response()->json('Phone Number has been taken !');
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
      } else if (strpos($request->referred_by, '.') !== false) {
        return response()->json('You cannot use . in your referred_by');
      } else if (strpos($request->referred_by, 'http') !== false) {
        return response()->json('You cannot use http in your referred_by');
      } else if ($request->phone_no != true) {
        return response()->json('Phone number must be integer !');
      } else {



        $new = new User;
        $new->name = $request->name;
        $new->email = $request->email;
        $new->icon = 'https://spbrintvideos.s3.eu-west-1.amazonaws.com/Avatars/noimage.jpg';
        $new->phone_no = $request->phone_no;
        $new->country_name = $request->country_name;
        $new->password = bcrypt($request->password);
        $new->account_status = 'inactive';
        $new->wallet = 0;
        $new->referral_link = '';
        if ($request->referred_by == '') {
          $new->referred_by = '';
        } else {

          $new->referred_by = $request->referred_by;
        }

        $new->verification_code = md5($request->register_email);
        $new->sent_number = 0;
        $save = $new->save();

        if ($save) {

          if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // Authentication passed...
            //return redirect()->intended('dashboard');

            return response()->json(1);
          } else {

            return response()->json('Error, Try again later');
          }
        } else {


          return response()->json('Error, Try again later');
        }


        ////
      }



      /////
    }
  }





  public function resetPassword(Request $request)
  {
    if ($request->ajax()) {
      $user = DB::table('users')->where('email', '=', $request->email)
        ->get();

      if (count($user) < 1) {
        return response()->json('User does not exist');
      } else {
        //Create Password Reset Token
        $token = Str::random(64);
        DB::table('password_resets')->insert([
          'email' => $request->email,
          'token' => Hash::make($token),
          'created_at' => Carbon::now()
        ]);

        //Get the token just created above
        $tokenData = DB::table('password_resets')
          ->where('email', $request->email)->first();
        $user2 = DB::table('users')->where('email', '=', $request->email)
          ->first();
        Mail::to($request->email, $user2->name)->send(new resetPasswordMail($token));

        return response()->json(1);
      }
    }
  }


  public function resetPasswordGet($token)
  {

    return view('auth.passwords.reset')->with(['token' => $token]);
  }


  public function passwordPost(Request $request)
  {
    if ($request->ajax()) {

      $user = DB::table('users')->where('email', '=', $request->email)
        ->get();

      if (count($user) < 1) {
        return response()->json('User does not exist');
      } else {
        $check_email = DB::table('password_resets')
          ->where('email', $request->email)->orderBy('created_at', 'DESC')->take(1)->get();
        if ($check_email->count() > 0) {
          foreach ($check_email as $data) {

            if (password_verify($request->token, $data->token)) {

              //change password
              User::where('email', $request->email)->update(['password' => bcrypt($request->password)]);
              //delete
              DB::table('password_resets')
                ->where('email', $request->email)->delete();
              //auth
              if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                // Authentication passed...
                //return redirect()->intended('dashboard');

                return response()->json(1);
              } else {

                return response()->json('Error, Try again later');
              }
            } else {
              return response()->json('Invalid or expired token');
            }
          }

          #return response()->json($check_email);
        } else {
          return response()->json('No request was made for this email address');
        }
      }
    }
  }






public function coreManualPaymentEmail(Request $request){


  if ($request->ajax()) {
   


    Mail::to(auth()->user()->email, auth()->user()->name)->send(new CoreManualPaymentMail(auth()->user()->name, $request->course, auth()->user()->id, 'user'));

        Mail::to('payments@swiftprofile.com', 'Payment')->send(new CoreManualPaymentMail('Admin', $request->course, auth()->user()->id, 'admin'));
    
    return response()->json(1);




   ///
  }

}

















  ///////////End
}