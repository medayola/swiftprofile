<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Mail;
use Storage;
use App\Mail\PlacementMail;
use App\Placement;
use App\Packages;
use App\PlacementCart;
use App\Orders;
use App\PaymentSystem;
use App\OrderDetails;


class PlacementController extends Controller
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




    public function create(Request $request)
    {




        if ($request->first_name == '') {
            return response()->json(['success' => false, 'message' => 'Firstname field is reqiured'], 400);
        }

        if ($request->second_name == '') {
            return response()->json(['success' => false, 'message' => 'Lastname field is reqiured'], 400);
        }


        if ($request->contact_number == '') {
            return response()->json(['success' => false, 'message' => 'Contact field is reqiured'], 400);
        }


        if ($request->school_name == '') {
            return response()->json(['success' => false, 'message' => 'Schoolname field is reqiured'], 400);
        }

        if ($request->course == '') {
            return response()->json(['success' => false, 'message' => 'Course field is reqiured'], 400);
        }

        if ($request->starting_date == '') {
            return response()->json(['success' => false, 'message' => 'Starting date field is reqiured'], 400);
        }

        if ($request->ending_date == '') {
            return response()->json(['success' => false, 'message' => 'Ending date field is reqiured'], 400);
        }


        $request->validate([
            //'file' => 'required|max:2048', // Validate file type and size
            'cv' => 'required|max:10240',
        ]);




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

        if ($check > 0) {

            return response()->json(['success' => false, 'message' => 'You have a pending request.'], 400);

        } else {

            $path = Storage::disk('s3')->put('CV_PLACEMENT_BY_USER', $request->file('cv'));
            $path = Storage::disk('s3')->url($path);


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
                return response()->json(['success' => true, 'message' => 'Created Successfully'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Error, try again'], 400);

            }


        }



    }






    public function record()
    {
        $placements = Placement::orderBy('placement_id', 'DESC')->where('user_id', auth()->user()->id)->get();
        return response()->json(['success' => true, 'data' => $placements], 200);
    }

    public function details($id)
    {

        $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('order_user_id', auth()->user()->id)->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id')->where('detail_cat_id', 1)->with([
            'reg' => function ($query) use ($id) {

                $query->join('calender', 'calender_id', 'b_calender_id')->join('order_details', 'detail_p_id', 'b_p_id')->where('detail_user_id', auth()->user()->id)->where('b_order_id', $id);

            }
        ])->where('order_unique_id', $id)->get();

        $selection_count = Orders::where('order_unique_id', $id)->count();
        $placements = Placement::where('user_id', auth()->user()->id)->where('unique_code', $id)->get()->first();
        return response()->json(['success' => true, 'data' => $placements, 'selection_count' => $selection_count, 'selected' => $brints], 200);
    }


    public function addablecourses()
    {
        $rate = PaymentSystem::where('abbr', auth()->user()->country_name)->select('payment_system_id', 'country_name', 'abbr', 'rate', 'payment_code', 'payment_symbol')->get()->first();

        $packages = Packages::where('p_cat_id', 1)->where('p_price', '<', 600)->where('p_status', 'active')->get();

        foreach ($packages as $package) {
            $package['p_price'] *= $rate->rate;
            if ($package->p_old_price == '') {
                $package['p_old_price'] = '';
            } else {
                $package['p_old_price'] *= $rate->rate;
            }
        }

        return response()->json(['success' => true, 'data' => $packages], 200);
    }



    public function add(Request $request)
    {

        if ($request->package_id == '') {
            return response()->json(['success' => false, 'message' => 'Package ID field is reqiured'], 400);
        }

        $count = PlacementCart::where('cart_user_id', auth()->user()->id)->count();
        $check = count(PlacementCart::where('cart_p_id', $request->package_id)->where('cart_user_id', auth()->user()->id)->get());

        if ($count == 2) {
            return response()->json(['success' => false, 'message' => 'You cannot select more than two courses!'], 400);
        } elseif ($check > 0) {
            return response()->json(['success' => true, 'message' => 'Added Successfully'], 200);
        } else {

            $new = new PlacementCart;
            $new->cart_p_id = $request->package_id;
            $new->cart_user_id = auth()->user()->id;
            $save = $new->save();

            if ($save) {

                return response()->json(['success' => true, 'message' => 'Added Successfully'], 200);

            } else {

                return response()->json(['success' => false, 'message' => 'Error, try again'], 400);

            }

        }

        //
    }





    public function remove(Request $request)
    {

        if ($request->package_id == '') {
            return response()->json(['success' => false, 'message' => 'Package ID field is reqiured'], 400);
        }


        $delete = PlacementCart::where('cart_p_id', $request->package_id)->where('cart_user_id', auth()->user()->id)->delete();

        //return response()->json($delete);
        if ($delete) {
            return response()->json(['success' => true, 'message' => 'Removed Successfully'], 200);
        } else {

            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);

        }


    }




    public function list()
    {

        $rate = PaymentSystem::where('abbr', auth()->user()->country_name)->select('payment_system_id', 'country_name', 'abbr', 'rate', 'payment_code', 'payment_symbol')->get()->first();

        $carts = PlacementCart::join('packages', 'package_id', 'cart_p_id')->join('category', 'category.category_id', '=', 'packages.p_cat_id')->where('cart_user_id', auth()->user()->id)->get();

        foreach ($carts as $package) {
            $package['p_price'] *= $rate->rate;
            if ($package->p_old_price == '') {
                $package['p_old_price'] = '';
            } else {
                $package['p_old_price'] *= $rate->rate;
            }
        }

        return response()->json(['success' => true, 'data' => $carts], 200);

    }





    public function store(Request $request)
    {

        $placements = Placement::where('user_id', auth()->user()->id)->where('unique_code', $request->placement_code)->get()->first();

        if ($placements->placement_status != 'approved') {
            return response()->json(['success' => false, 'message' => 'Your request needs to be approved!'], 400);
        }


        if ($placements->payment_status == 'pending') {
            return response()->json(['success' => false, 'message' => 'You are yet to make your first payment!'], 400);
        }

        if ($request->placement_code == '') {
            return response()->json(['success' => false, 'message' => 'Placement Code field is reqiured'], 400);
        }

        $selection_count = Orders::where('order_unique_id', $request->placement_code)->count();

        if ($selection_count > 0) {
            return response()->json(['success' => false, 'message' => 'You`ve performed this action!'], 400);
        }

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
            return response()->json(['success' => false, 'message' => 'Please select two(2) packages.'], 400);
        } else if ($count == 1) {
            return response()->json(['success' => false, 'message' => 'Please add one(1) more package.'], 400);
        } else if ($count > 2) {
            return response()->json(['success' => false, 'message' => 'Sorry, you can only submit two(2) packages.'], 400);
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

                return response()->json(['success' => true, 'message' => 'Created Successfully'], 200);

            } else {

                return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
            }


        }




    }



    ///
}