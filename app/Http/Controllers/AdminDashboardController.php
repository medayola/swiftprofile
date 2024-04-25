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
use App\Admin;
use App\PaymentSystem;
use App\Packages;
use App\Cert;
use App\OrderDetails;


class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }



    public function index()
    {

        $title = "Dashboard";

        //Orders::where('coupon_amount','')->update(['coupon_amount'=>'0']);
        $users = User::count();
        $consulted = Consultation::join('users', 'users.id', 'user_id')->select('*', 'users.created_at As time_created')->count();
        $consultation = User::doesnthave('consult')->with('consulted')->count();
        $orders = Orders::count();

        $cat_one = Category::where('category_id', 1)->withCount('cat_details')->get();
        $cat_two = Category::where('category_id', 2)->withCount('cat_details')->get();
        $cat_three = Category::where('category_id', 3)->withCount('cat_details')->get();
        $cat_four = Category::where('category_id', 4)->withCount('cat_details')->get();
        $placement = Placement::count();
        $cohort = Calender::count();
        $badge = Badge::count();
        $no_order_record_users = User::doesnthave('orders')->count();


        // $videos = BrintVideo::all();

        // foreach ($videos as $video) {

        //     $new = new AltVideoAccess;
        //     $new->b_a_a_user_id = 1;
        //     $new->b_a_a_p_id = $video->b_v_p_id;
        //     $new->b_a_a_b_v_id = $video->brint_video_id;
        //     $new->save();
        // }

        return view('AdminPages.index')->with(['title' => $title, 'users' => $users, 'consulted' => $consulted, 'consultation' => $consultation, 'orders' => $orders, 'cat_one' => $cat_one, 'cat_two' => $cat_two, 'cat_three' => $cat_three, 'cat_four' => $cat_four, 'placement' => $placement, 'cohort' => $cohort, 'badge' => $badge, 'no_order_record_users' => $no_order_record_users]);
    }





    public function passwordsettings()
    {

        $title = "Password Reset";
        return view('AdminPages.passwordsettings')->with(['title' => $title]);
    }


    public function passwordupdate(Request $request)
    {
        if ($request->ajax()) {

            if (auth()->guard('admin')->validate(['email' => auth()->guard('admin')->user()->email, 'password' => $request->old_password])) {

                $update = Admin::find(auth()->guard('admin')->user()->id);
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







    public function accountsettings()
    {

        $title = "Account Settings";
        return view('AdminPages.accountsettings')->with(['title' => $title]);
    }


    public function accountupdate(Request $request)
    {
        if ($request->ajax()) {

            $update = Admin::find(auth()->guard('admin')->user()->id);
            $update->name = $request->name;
            $update->email = $request->email;
            $update->phone_no = $request->phone_no;
            $save = $update->save();


            if ($save) {

                return response()->json('success');

            } else {

                return response()->json('Error, Please Try Again.');

            }
        }
    }




    public function overview(Request $request)
    {

        $title = "Overview";
        $to_date = $request->query('to_date');
        $from_date = $request->query('from_date');


        $countries = PaymentSystem::select('country_name')->get();


        if ($from_date != "" and $to_date != "") {

            //users overview
            $uk = User::where('country_name', 'GB')->whereBetween('created_at', array($from_date, $to_date))->count();
            $us = User::where('country_name', 'US')->whereBetween('created_at', array($from_date, $to_date))->count();
            $ireland = User::where('country_name', 'IE')->whereBetween('created_at', array($from_date, $to_date))->count();
            $canada = User::where('country_name', 'CA')->whereBetween('created_at', array($from_date, $to_date))->count();
            $germany = User::where('country_name', 'DE')->whereBetween('created_at', array($from_date, $to_date))->count();
            $belgium = User::where('country_name', 'BE')->whereBetween('created_at', array($from_date, $to_date))->count();
            $netherlands = User::where('country_name', 'NL')->whereBetween('created_at', array($from_date, $to_date))->count();
            $ng = User::where('country_name', 'NG')->whereBetween('created_at', array($from_date, $to_date))->count();

            $overall = "From: " . $from_date . ", To: " . $to_date;

            //Category
            $category = Category::whereBetween('created_at', array($from_date, $to_date))->count();

            //Package
            $packages = Packages::whereBetween('created_at', array($from_date, $to_date))->count();

            //Calendar
            $calendar = Calender::whereBetween('created_at', array($from_date, $to_date))->count();

            //Video
            $videos = BrintVideo::whereBetween('created_at', array($from_date, $to_date))->count();

            //Cert
            $cert = Cert::whereBetween('created_at', array($from_date, $to_date))->count();

            //Orders
            $orders = OrderDetails::whereBetween('created_at', array($from_date, $to_date))->count();

            // //GBP
            // $gbp = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'GBP')->whereBetween('order_details.created_at', array($from_date, $to_date))->sum('order_details.detail_price');
            // //USD
            // $usd = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'USD')->whereBetween('order_details.created_at', array($from_date, $to_date))->sum('order_details.detail_price');
            // //EUR
            // $eur = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'EUR')->whereBetween('order_details.created_at', array($from_date, $to_date))->sum('order_details.detail_price');
            // //CAD
            // $cad = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'CAD')->whereBetween('order_details.created_at', array($from_date, $to_date))->sum('order_details.detail_price');

            //GBP
            $gbp = Orders::join('users', 'users.id', 'orders.order_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'GBP')->whereBetween('orders.created_at', array($from_date, $to_date))->sum('orders.amount_paid');
            //USD
            $usd = Orders::join('users', 'users.id', 'orders.order_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'USD')->whereBetween('orders.created_at', array($from_date, $to_date))->sum('orders.amount_paid');
            //EUR
            $eur = Orders::join('users', 'users.id', 'orders.order_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'EUR')->whereBetween('orders.created_at', array($from_date, $to_date))->sum('orders.amount_paid');
            //CAD
            $cad = Orders::join('users', 'users.id', 'orders.order_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'CAD')->whereBetween('orders.created_at', array($from_date, $to_date))->sum('orders.amount_paid');


            //
            $ng_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'NG')->whereBetween('order_details.created_at', array($from_date, $to_date))->count();
            $uk_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'GB')->whereBetween('order_details.created_at', array($from_date, $to_date))->count();
            $us_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'US')->whereBetween('order_details.created_at', array($from_date, $to_date))->count();
            $ireland_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'IE')->whereBetween('order_details.created_at', array($from_date, $to_date))->count();
            $belgium_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'BE')->whereBetween('order_details.created_at', array($from_date, $to_date))->count();
            $germany_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'DE')->whereBetween('order_details.created_at', array($from_date, $to_date))->count();
            $canada_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'CA')->whereBetween('order_details.created_at', array($from_date, $to_date))->count();
            $netherlands_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'NL')->whereBetween('order_details.created_at', array($from_date, $to_date))->count();

            //Years
            $years = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->selectRaw('YEAR(users.created_at) as year, COUNT(*) as total')
                ->groupBy('year')
                ->orderBy('year', 'asc')->whereBetween('users.created_at', array($from_date, $to_date))->pluck('year');

            $years_total = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->selectRaw('YEAR(users.created_at) as year, COUNT(*) as total')
                ->groupBy('year')
                ->orderBy('year', 'asc')->whereBetween('users.created_at', array($from_date, $to_date))->pluck('total');

            $one = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereYear('users.created_at', 2021)->count();
            $two = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereYear('users.created_at', 2022)->count();
            $three = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereYear('users.created_at', 2023)->count();
            $four = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereYear('users.created_at', 2024)->count();

            $alt_overall = date('Y', strtotime($from_date));

            $jan = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '01')->whereYear('users.created_at', $alt_overall)->count();
            $feb = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '02')->whereYear('users.created_at', $alt_overall)->count();
            $mar = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '03')->whereYear('users.created_at', $alt_overall)->count();
            $apr = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '04')->whereYear('users.created_at', $alt_overall)->count();
            $may = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '05')->whereYear('users.created_at', $alt_overall)->count();
            $jun = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '06')->whereYear('users.created_at', $alt_overall)->count();
            $jul = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '07')->whereYear('users.created_at', $alt_overall)->count();
            $aug = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '08')->whereYear('users.created_at', $alt_overall)->count();
            $sep = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '09')->whereYear('users.created_at', $alt_overall)->count();
            $oct = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '10')->whereYear('users.created_at', $alt_overall)->count();
            $nov = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '11')->whereYear('users.created_at', $alt_overall)->count();
            $dec = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '12')->whereYear('users.created_at', $alt_overall)->count();


        } else {
            //users overview
            $uk = User::where('country_name', 'GB')->count();
            $us = User::where('country_name', 'US')->count();
            $ireland = User::where('country_name', 'IE')->count();
            $canada = User::where('country_name', 'CA')->count();
            $germany = User::where('country_name', 'DE')->count();
            $belgium = User::where('country_name', 'BE')->count();
            $netherlands = User::where('country_name', 'NL')->count();
            $ng = User::where('country_name', 'NG')->count();

            $overall = "Overall";


            //Category
            $category = Category::count();

            //Package
            $packages = Packages::count();

            //Calender
            $calendar = Calender::count();

            //Video
            $videos = BrintVideo::count();

            //Cert
            $cert = Cert::count();

            //Orders
            $orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->count();


            // //GBP
            // $gbp = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'GBP')->sum('order_details.detail_price');
            // //USD
            // $usd = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'USD')->sum('order_details.detail_price');
            // //EUR
            // $eur = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'EUR')->sum('order_details.detail_price');
            // //CAD
            // $cad = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'CAD')->sum('order_details.detail_price');

            //GBP
            $gbp = Orders::join('users', 'users.id', 'orders.order_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'GBP')->sum('orders.amount_paid');
            //USD
            $usd = Orders::join('users', 'users.id', 'orders.order_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'USD')->sum('orders.amount_paid');
            //EUR
            $eur = Orders::join('users', 'users.id', 'orders.order_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'EUR')->sum('orders.amount_paid');
            //CAD
            $cad = Orders::join('users', 'users.id', 'orders.order_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_system.payment_code', 'CAD')->sum('orders.amount_paid');
            //
            $ng_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'NG')->count();
            $uk_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'GB')->count();
            $us_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'US')->count();
            $ireland_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'IE')->count();
            $belgium_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'BE')->count();
            $germany_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'DE')->count();
            $canada_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'CA')->count();
            $netherlands_orders = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('users.country_name', 'NL')->count();

            //Years
            $years = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->selectRaw('YEAR(users.created_at) as year, COUNT(*) as total')
                ->groupBy('year')
                ->orderBy('year', 'asc')->pluck('year');

            $years_total = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->selectRaw('YEAR(users.created_at) as year, COUNT(*) as total')
                ->groupBy('year')
                ->orderBy('year', 'asc')->pluck('total');

            $one = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereYear('users.created_at', 2021)->count();
            $two = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereYear('users.created_at', 2022)->count();
            $three = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereYear('users.created_at', 2023)->count();
            $four = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereYear('users.created_at', 2024)->count();


            $jan = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '01')->whereYear('users.created_at', date('Y'))->count();
            $feb = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '02')->whereYear('users.created_at', date('Y'))->count();
            $mar = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '03')->whereYear('users.created_at', date('Y'))->count();
            $apr = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '04')->whereYear('users.created_at', date('Y'))->count();
            $may = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '05')->whereYear('users.created_at', date('Y'))->count();
            $jun = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '06')->whereYear('users.created_at', date('Y'))->count();
            $jul = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '07')->whereYear('users.created_at', date('Y'))->count();
            $aug = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '08')->whereYear('users.created_at', date('Y'))->count();
            $sep = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '09')->whereYear('users.created_at', date('Y'))->count();
            $oct = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '10')->whereYear('users.created_at', date('Y'))->count();
            $nov = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '11')->whereYear('users.created_at', date('Y'))->count();
            $dec = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->whereMonth('users.created_at', '12')->whereYear('users.created_at', date('Y'))->count();


            //return $formattedString = '"' . implode('", "', $years) . '"';

            // $years = implode(', ', $years);
            // $years_total = implode(', ', $years_total);
            $alt_overall = date('Y');
        }

        // $records = User::all();
        // return $years = $records->map(function ($record) {
        //     return $record->created_at->format('Y');
        // });

        // return $years = User::join('payment_system', 'payment_system.abbr', 'users.country_name')->selectRaw('YEAR(users.created_at) as year, COUNT(*) as total')
        //     ->groupBy('year')
        //     ->orderBy('year', 'asc')->pluck('year');
        //return $gbp = OrderDetails::join('users', 'users.id', 'order_details.detail_user_id')->join('payment_system', 'payment_system.abbr', 'users.country_name')->where('payment_code', 'EUR')->sum('order_details.detail_price');

        return view('AdminPages.dashboard.overview')->with([
            'alt_overall' => $alt_overall,
            'dec' => $dec,
            'nov' => $nov,
            'oct' => $oct,
            'sep' => $sep,
            'aug' => $aug,
            'jul' => $jul,
            'jun' => $jun,
            'may' => $may,
            'apr' => $apr,
            'mar' => $mar,
            'feb' => $feb,
            'jan' => $jan,
            'one' => $one,
            'two' => $two,
            'three' => $three,
            'four' => $four,
            'years_total' => $years_total,
            'years' => $years,
            'netherlands_orders' => $netherlands_orders,
            'canada_orders' => $canada_orders,
            'germany_orders' => $germany_orders,
            'belgium_orders' => $belgium_orders,
            'ireland_orders' => $ireland_orders,
            'us_orders' => $us_orders,
            'uk_orders' => $uk_orders,
            'ng_orders' => $ng_orders,
            'cad' => $cad,
            'eur' => $eur,
            'usd' => $usd,
            'gbp' => $gbp,
            'orders' => $orders,
            'cert' => $cert,
            'videos' => $videos,
            'calendar' => $calendar,
            'packages' => $packages,
            'category' => $category,
            'overall' => $overall,
            'ng' => $ng,
            'netherlands' => $netherlands,
            'belgium' => $belgium,
            'germany' => $germany,
            'canada' => $canada,
            'ireland' => $ireland,
            'uk' => $uk,
            'us' => $us,
            'title' => $title
        ]);
    }


    //


}