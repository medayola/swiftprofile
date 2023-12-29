<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use App\User;
use App\Cart;
use App\Packages;
use App\PaymentSystem;

class cartAndPayment extends Controller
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




    public function addToCart(Request $request)
    {
        $user_id = auth()->user()->id;

        if ($request->package_id == '') {
            return response()->json(['success' => false, 'message' => 'Package ID is required!'], 400);
        }

        $package = Packages::where('package_id', $request->package_id)->count();

        if ($package == 0) {
            return response()->json(['success' => false, 'message' => 'Invalid Package ID!'], 400);
        }

        $check_cart = Cart::where('cart_p_id', $request->package_id)->where('cart_user_id', $user_id)->count();

        if ($check_cart == 0) {
            $add = new Cart;
            $add->cart_p_id = $request->package_id;
            $add->cart_user_id = $user_id;
            if ($add->save()) {
                return response()->json(['success' => true, 'message' => 'Added successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Error, please try again later!'], 400);

            }
        } else {
            return response()->json(['success' => true, 'message' => 'Added successfully!'], 200);

        }


    }





    public function removeToCart(Request $request)
    {

        $user_id = auth()->user()->id;

        if ($request->package_id == '') {
            return response()->json(['success' => false, 'message' => 'Package ID is required!'], 400);
        }

        $package = Packages::where('package_id', $request->package_id)->count();

        if ($package == 0) {
            return response()->json(['success' => false, 'message' => 'Invalid Package ID!'], 400);
        }

        $check_cart = Cart::where('cart_p_id', $request->package_id)->where('cart_user_id', $user_id)->count();

        if ($check_cart == 1) {
            $delete = Cart::where('cart_p_id', $request->package_id)->where('cart_user_id', $user_id)->delete();
            if ($delete) {
                return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Error, please try again later!'], 400);

            }
        } else {
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }

    }




    public function cartList()
    {
        $user_id = auth()->user()->id;

        $rate = PaymentSystem::where('country_name', auth()->user()->country_name)->select('rate', 'payment_code', 'payment_symbol')->get()->first();

        $carts = Cart::join('packages', 'packages.package_id', 'cart.cart_p_id')->join('category', 'p_cat_id', 'category_id')->where('cart_user_id', $user_id)->select('cart_id', 'cart.created_at As added_at', 'package_id', 'p_name', 'p_icon', 'app_image', 'p_price', 'p_old_price', 'category_id', 'category_name')->get();

        $sum = 0;
        foreach ($carts as $cart) {
            $cart['p_price'] *= $rate->rate;
            if ($cart->p_old_price == '') {
                $cart['p_old_price'] = '';
            } else {
                $cart['p_old_price'] *= $rate->rate;
            }
            $sum += $cart['p_price'];
        }

        return response()->json(['success' => true, 'data' => $carts, 'sum' => $sum, 'payment_symbol' => $rate->payment_symbol, 'payment_code' => $rate->payment_code], 200);
    }



}