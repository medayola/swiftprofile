<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Mail;
use App\Category;
use App\PaymentSystem;
use App\Packages;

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
        $rate = PaymentSystem::where('country_name', auth()->user()->country_name)->select('payment_system_id', 'country_name', 'abbr', 'rate', 'payment_code', 'payment_symbol')->get();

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

        return response()->json(['success' => true, 'data' => $packages->get(), 'rate' => $rate], 200);
    }



    //
}