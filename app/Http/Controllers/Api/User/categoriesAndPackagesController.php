<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Mail;
use App\Category;
use App\PaymentSystem;
use App\Packages;
use App\CourseOverview;
use App\Calender;

class categoriesAndPackagesController extends Controller
{


    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        # By default we are using here auth:api middleware
        $this->middleware('auth:api');
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */



    public function categoriesList()
    {
        $categories = Category::where('status', 'active')->select('category_id', 'category_name')->get();
        return response()->json(['success' => true, 'data' => $categories], 200);
        //
    }



    public function packagesList(Request $request)
    {

        // ->with(['category' => function ($query) {

        //         $query->where('status', 'active')->select('category_id', 'category_name');
        //     }
        // ])
        $rate = PaymentSystem::where('country_name', auth()->user()->country_name)->select('payment_system_id', 'country_name', 'abbr', 'rate', 'payment_code', 'payment_symbol')->get()->first();

        $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->select('package_id', 'category_id', 'category_name', 'p_name As package_name', 'p_icon As icon', 'app_image As package_image', 'p_price As package_price', 'p_old_price As package_old_price', 'p_desc As package_desc', 'p_instruction As package_instruction')->with([
            'cart' => function ($query) {

                $query->where('cart_user_id', auth()->user()->id)->select('cart_id', 'cart_p_id', 'cart_user_id');
            }
        ])->orderBy('special', 'ASC');

        if ($request->search) {
            $packages->where('p_name', 'LIKE', "%{$request->search}%");
        }

        if ($request->category_id) {

            $packages->where('p_cat_id', $request->category_id);
        }

        $packages = $packages->paginate(10);

        foreach ($packages as $package) {
            $package['package_price'] *= $rate->rate;
            if ($package->p_old_price == '') {
                $package['package_old_price'] = '';
            } else {
                $package['package_old_price'] *= $rate->rate;
            }
        }

        return response()->json(['success' => true, 'data' => $packages, 'payment_code' => $rate->payment_code, 'payment_symbol' => $rate->payment_symbol], 200);
    }



    public function getPackagesByCatID($id)
    {

        $rate = PaymentSystem::where('country_name', auth()->user()->country_name)->select('payment_system_id', 'country_name', 'abbr', 'rate', 'payment_code', 'payment_symbol')->get()->first();

        $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->select('package_id', 'category_id', 'category_name', 'p_name As package_name', 'p_icon As icon', 'app_image As package_image', 'p_price As package_price', 'p_old_price As package_old_price', 'p_desc As package_desc', 'p_instruction As package_instruction')->with([
            'cart' => function ($query) {

                $query->where('cart_user_id', auth()->user()->id)->select('cart_id', 'cart_p_id', 'cart_user_id');
            }
        ])->where('p_cat_id', $id)->orderBy('special', 'ASC')->get();

        foreach ($packages as $package) {
            $package['package_price'] *= $rate->rate;
            if ($package->p_old_price == '') {
                $package['package_old_price'] = '';
            } else {
                $package['package_old_price'] *= $rate->rate;
            }
        }


        return response()->json(['success' => true, 'data' => $packages, 'payment_code' => $rate->payment_code, 'payment_symbol' => $rate->payment_symbol], 200);


    }



    public function getPackageDetails($id)
    {

        $rate = PaymentSystem::where('country_name', auth()->user()->country_name)->select('payment_system_id', 'country_name', 'abbr', 'rate', 'payment_code', 'payment_symbol')->get()->first();

        $package = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->select('package_id', 'category_id', 'category_name', 'p_name As package_name', 'p_icon As icon', 'app_image As package_image', 'p_price As package_price', 'p_old_price As package_old_price', 'p_desc As package_desc', 'p_instruction As package_instruction')->with([
            'cart' => function ($query) {

                $query->where('cart_user_id', auth()->user()->id)->select('cart_id', 'cart_p_id', 'cart_user_id');
            }
        ])->where('package_id', $id)->orderBy('special', 'ASC')->get()->first();

        $package['package_price'] *= $rate->rate;
        if ($package->p_old_price == '') {
            $package['package_old_price'] = '';
        } else {
            $package['package_old_price'] *= $rate->rate;
        }


        return response()->json(['success' => true, 'data' => $package, 'payment_code' => $rate->payment_code, 'payment_symbol' => $rate->payment_symbol], 200);

    }




    public function courseOverview($id)
    {
        $date = date('Y-m-d');
        $course_overview = CourseOverview::where('package_id', $id)->select('file_name As page_file', 'duration', 'course_overview', 'file_type', 'format', 'course_outline', 'learning_outcome', 'fee_and_payment')->get()->first();
        $up_coming_event = Calender::where('c_p_id', $id)->where('status', 'active')->where('starting_date', '>', $date)->select('calender_id', 'calender_id', 'batch_name', 'starting_date', 'ending_date')->with([
            'times' => function ($query) {

                $query->where('time_status', 'active')->select('time_c_id', 'starting_time', 'ending_time', 'day_name', 'day_abbr_name');
            }
        ])->get();
        return response()->json(['success' => true, 'course_overview' => $course_overview, 'up_coming_event' => $up_coming_event], 200);
    }



    public function courseCohorts($id)
    {

        $date = date('Y-m-d');
        $cohorts = Calender::where('c_p_id', $id)->where('status', 'active')->where('starting_date', '>', $date)->select('calender_id', 'calender_id', 'batch_name', 'starting_date', 'ending_date')->get();
        return response()->json(['success' => true, 'cohorts' => $cohorts], 200);

    }




    public function recommendedforyou()
    {
        $rate = PaymentSystem::where('country_name', auth()->user()->country_name)->select('payment_system_id', 'country_name', 'abbr', 'rate', 'payment_code', 'payment_symbol')->get()->first();
        //$eleven = Packages::find(11);

        $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->select('package_id', 'category_id', 'category_name', 'p_name As package_name', 'p_icon As icon', 'app_image As package_image', 'p_price As package_price', 'p_old_price As package_old_price', 'p_desc As package_desc', 'p_instruction As package_instruction')->with([
            'cart' => function ($query) {

                $query->where('cart_user_id', auth()->user()->id)->select('cart_id', 'cart_p_id', 'cart_user_id');
            }
        ])->with([
                    'authour' => function ($query) {

                        $query->orderBy('f_c_a_id', 'DESC')->join('facilitators', 'facilitators.id', 'facilitator_id')->select('name', 'package_id')->get();
                    }
                ])->with([
                    'subscribers' => function ($query) {
                        $query->select('detail_p_id');
                    }
                ])->whereIn('package_id', array(11, 2, 1, 3, 15, 8))->orderByRaw('package_id = 11 DESC')->orderBy('package_id')->get();

        foreach ($packages as $package) {
            $package['package_price'] *= $rate->rate;
            if ($package->p_old_price == '') {
                $package['package_old_price'] = '';
            } else {
                $package['package_old_price'] *= $rate->rate;
            }

            $total = $package->subscribers->count() + 265;
            if ($package->subscribers->count() == 0) {
                $package['engagements'] = $package->subscribers->count();
            } else {
                $package['engagements'] = $total;
            }


            if ($total < 100) {
                $stars = 1.7; // 1 star if total views are less than 100
            } elseif ($total < 200) {
                $stars = 2.9; // 2 stars if total views are less than 500
            } elseif ($total < 300) {
                $stars = 3.8; // 3 stars if total views are less than 1000
            } elseif ($total < 400) {
                $stars = 4.0; // 4 stars if total views are less than 5000
            } else {
                $stars = 5.0; // 5 stars for any other case
            }

            $package['stars'] = $stars;







            unset($package->subscribers);

            // $subscribers = $package->subscribers->count();

            // if ($subscribers == 0) {
            //     $package['subscribers'] = $subscribers;
            // } else {
            //     $package['subscribers'] = $subscribers;
            // }

            //$package->subscribers = [''];
            // if ($package->subscribers->isEmpty()) {
            //     $package->subscribers = ['hello'];
            // }


        }


        return response()->json(['success' => true, 'data' => $packages, 'payment_code' => $rate->payment_code, 'payment_symbol' => $rate->payment_symbol], 200);

    }




    public function popularcourses()
    {
        $rate = PaymentSystem::where('country_name', auth()->user()->country_name)->select('payment_system_id', 'country_name', 'abbr', 'rate', 'payment_code', 'payment_symbol')->get()->first();

        $packages = Packages::join('category', 'category.category_id', '=', 'p_cat_id')->where('p_status', 'active')->select('package_id', 'category_id', 'category_name', 'p_name As package_name', 'p_icon As icon', 'app_image As package_image', 'p_price As package_price', 'p_old_price As package_old_price', 'p_desc As package_desc', 'p_instruction As package_instruction')->with([
            'cart' => function ($query) {

                $query->where('cart_user_id', auth()->user()->id)->select('cart_id', 'cart_p_id', 'cart_user_id');
            }
        ])->with([
                    'authour' => function ($query) {

                        $query->orderBy('f_c_a_id', 'DESC')->join('facilitators', 'facilitators.id', 'facilitator_id')->select('name', 'package_id')->get();
                    }
                ])->with([
                    'subscribers' => function ($query) {
                        $query->select('detail_p_id');
                    }
                ])->whereIn('package_id', array(11, 13, 10, 8))->where('p_cat_id', 1)->orderByRaw('package_id = 11 DESC')->orderBy('package_id')->limit(6)->get();

        foreach ($packages as $package) {
            $package['package_price'] *= $rate->rate;
            if ($package->p_old_price == '') {
                $package['package_old_price'] = '';
            } else {
                $package['package_old_price'] *= $rate->rate;
            }


            $total = $package->subscribers->count() + 265;
            if ($package->subscribers->count() == 0) {
                $package['engagements'] = $package->subscribers->count();
            } else {
                $package['engagements'] = $total;
            }


            if ($total < 100) {
                $stars = 1.7; // 1 star if total views are less than 100
            } elseif ($total < 200) {
                $stars = 2.9; // 2 stars if total views are less than 500
            } elseif ($total < 300) {
                $stars = 3.8; // 3 stars if total views are less than 1000
            } elseif ($total < 400) {
                $stars = 4.0; // 4 stars if total views are less than 5000
            } else {
                $stars = 5.0; // 5 stars for any other case
            }

            $package['stars'] = $stars;







            unset($package->subscribers);





        }


        return response()->json(['success' => true, 'data' => $packages, 'payment_code' => $rate->payment_code, 'payment_symbol' => $rate->payment_symbol], 200);



    }



    //
}