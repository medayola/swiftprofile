<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Admin;
use App\User;
use App\Packages;
use App\Orders;
use App\OrderDetails;
use App\Calender;
use App\PaymentReminder;
use App\PaymentReminderDetails;

class AdminPaymentReminderController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }



    public function create()
    {

        $title = "Create";

        //$text = 'Hi {name}, {package}, {cohort}, {total_amount}, {amount_paid}, {balance}, {order_date}, {cohort_starting_date}, {cohort_ending_date}';

        // $cohorts = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->join('users', 'detail_user_id', 'users.id')->join('brint_reg', 'brint_reg.b_order_id', 'orders.order_unique_id')->join('calender', 'calender.calender_id', 'b_calender_id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('calender.calender_id', 'calender.batch_name', 'packages.p_name', 'users.name', 'users.id As user_id', 'packages.package_id', 'orders.total_amount', 'orders.amount_paid', 'orders.coupon_amount', 'payment_system.payment_symbol', 'orders.created_at As order_date', 'calender.starting_date', 'calender.ending_date')->where('payment_status', '!=', 'full')->groupBy('orders.order_unique_id')->get();

        // foreach ($cohorts as $cohort) {

        //     $c = $cohort->coupon_bonus;
        //     $t = $cohort->total_amount - $cohort->coupon_bonus;
        //     $p = $cohort->amount_paid;
        //     $a = $c + $p;
        //     $b = $t - $a;
        //     $s = $cohort->payment_symbol;



        //     $text1 = str_replace("{name}", $cohort->name, $text);
        //     $text2 = str_replace("{package}", $cohort->p_name, $text1);
        //     $text3 = str_replace("{cohort}", $cohort->batch_name, $text2);
        //     $text4 = str_replace("{total_amount}", $s . '' . number_format($t, 2), $text3);
        //     $text5 = str_replace("{amount_paid}", $s . '' . number_format($a, 2), $text4);
        //     $text6 = str_replace("{balance}", $s . '' . number_format($b, 2), $text5);
        //     $text7 = str_replace("{order_date}", date('Y-m-d', strtotime($cohort->order_date)), $text6);
        //     $text8 = str_replace("{cohort_starting_date}", date('Y-m-d', strtotime($cohort->starting_date)), $text7);
        //     $text9 = str_replace("{cohort_ending_date}", date('Y-m-d', strtotime($cohort->ending_date)), $text8);



        //     echo $text9 . '<br/>';
        // }

        $packages = Orders::whereDoesntHave('reminder')->join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->join('users', 'detail_user_id', 'users.id')->select('packages.package_id', 'packages.p_name', DB::raw('COUNT(orders.order_id) As total_orders'))->groupBy('packages.package_id')->where('payment_status', '!=', 'full')->get();

        return view('AdminPages.paymentReminder.create')->with(['title' => $title, 'packages' => $packages]);
    }


    public function getCohorts(Request $request)
    {
        if ($request->ajax()) {

            $cohorts = Orders::whereDoesntHave('reminder')->join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->join('users', 'detail_user_id', 'users.id')->join('brint_reg', 'brint_reg.b_order_id', 'orders.order_unique_id')->join('calender', 'calender.calender_id', 'b_calender_id')->select('calender.calender_id', 'calender.batch_name', DB::raw('COUNT(orders.order_id) As total_orders'))->where('payment_status', '!=', 'full')->groupBy('calender.calender_id')->where('packages.package_id', $request->package_id)->get();
            return response($cohorts);
        }
    }



    public function upload(Request $request)
    {
        if ($request->ajax()) {

            $package = Packages::find($request->package_id);
            $calender = Calender::find($request->calender_id);
            $admin = Admin::find(auth()->guard('admin')->user()->id);

            $total_count = count(PaymentReminder::all());

            if (strlen($total_count) == 1) {
                $total_count_new =  '000' . $total_count;
            } elseif (strlen($total_count) == 2) {
                $total_count_new =  '00' . $total_count;
            } elseif (strlen($total_count) == 3) {
                $total_count_new =  '0' . $total_count;
            } else {
                $total_count_new =  $total_count;
            }

            $title = $package->p_name . '_' . $calender->batch_name . '_' . $total_count_new;


            $create = new PaymentReminder;
            $create->title = $title;
            $create->package_id = $request->package_id;
            $create->calender_id = $request->calender_id;
            $create->status = 'active';
            $create->by = $admin->id;
            $create->original_msg = $request->msg;
            if ($create->save()) {

                $cohorts = Orders::whereDoesntHave('reminder')->join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->join('users', 'detail_user_id', 'users.id')->join('brint_reg', 'brint_reg.b_order_id', 'orders.order_unique_id')->join('calender', 'calender.calender_id', 'b_calender_id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('calender.calender_id', 'calender.batch_name', 'packages.p_name', 'users.name', 'users.id As user_id', 'packages.package_id', 'orders.total_amount', 'orders.amount_paid', 'orders.coupon_amount', 'payment_system.payment_symbol', 'orders.created_at As order_date', 'calender.starting_date', 'calender.ending_date', 'orders.order_unique_id')->where('payment_status', '!=', 'full')->groupBy('orders.order_unique_id')->where('packages.package_id', $request->package_id)->where('calender.calender_id', $request->calender_id)->get();

                foreach ($cohorts as $cohort) {

                    $c = $cohort->coupon_bonus;
                    $t = $cohort->total_amount - $cohort->coupon_bonus;
                    $p = $cohort->amount_paid;
                    $a = $c + $p;
                    $b = $t - $a;
                    $s = $cohort->payment_symbol;



                    $text1 = str_replace("{name}", $cohort->name, $request->msg);
                    $text2 = str_replace("{package}", $cohort->p_name, $text1);
                    $text3 = str_replace("{cohort}", $cohort->batch_name, $text2);
                    $text4 = str_replace("{total_amount}", $s . '' . number_format($t, 2), $text3);
                    $text5 = str_replace("{amount_paid}", $s . '' . number_format($a, 2), $text4);
                    $text6 = str_replace("{balance}", $s . '' . number_format($b, 2), $text5);
                    $text7 = str_replace("{order_date}", date('Y-m-d', strtotime($cohort->order_date)), $text6);
                    $text8 = str_replace("{cohort_starting_date}", date('Y-m-d', strtotime($cohort->starting_date)), $text7);
                    $text9 = str_replace("{cohort_ending_date}", date('Y-m-d', strtotime($cohort->ending_date)), $text8);

                    $add = new PaymentReminderDetails;
                    $add->p_r_id = $create->payment_reminder_id;
                    $add->user_id = $cohort->user_id;
                    $add->package_id = $cohort->package_id;
                    $add->calender_id = $cohort->calender_id;
                    $add->order_id = $cohort->order_unique_id;
                    $add->msg = $text9;
                    $add->status = 'pending';
                    $add->real_msg = $request->msg;
                    $add->save();
                }

                return response()->json(1);
            } else {
                return response()->json('Error, Please Try Again Later !!!');
            }
        }
    }



    public function index()
    {

        $title = "View";

        // $record = PaymentReminder::orderBy('payment_reminder_id','DESC')->join('payment_reminder_details', 'p_r_id', 'payment_reminder_id')->join('orders', 'order_unique_id', 'payment_reminder_details.order_id')->select('payment_reminder_id', 'title', DB::raw('COUNT(p_r_id) As total'), 'payment_reminder.status', DB::raw('count(IF(payment_reminder_details.status = "pending", 1, NULL)) As pending'), DB::raw('count(IF(payment_reminder_details.status = "sent", 1, NULL)) As sent'), DB::raw('count(IF(orders.payment_status = "full", 1, NULL)) As paid'), DB::raw('count(IF(orders.payment_status != "full", 1, NULL)) As owing'),'payment_reminder.created_at')->where('by', auth()->guard('admin')->user()->id)->groupBy('payment_reminder_id')->get();

        return view('AdminPages.paymentReminder.index')->with(['title' => $title]);
    }


    public function list(Request $request)
    {
        if ($request->ajax()) {
            $record = PaymentReminder::orderBy('payment_reminder_id', 'DESC')->join('payment_reminder_details', 'p_r_id', 'payment_reminder_id')->join('orders', 'order_unique_id', 'payment_reminder_details.order_id')->select('payment_reminder_id', 'title', DB::raw('COUNT(p_r_id) As total'), 'payment_reminder.status', DB::raw('count(IF(payment_reminder_details.status = "pending", 1, NULL)) As pending'), DB::raw('count(IF(payment_reminder_details.status = "sent", 1, NULL)) As sent'), DB::raw('count(IF(orders.payment_status = "full", 1, NULL)) As paid'), DB::raw('count(IF(orders.payment_status != "full", 1, NULL)) As owing'), 'payment_reminder.created_at')->where('by', auth()->guard('admin')->user()->id)->groupBy('payment_reminder_id')->get();
            return response($record);
        }
    }


    public function actionBtn(Request $request)
    {
        if ($request->ajax()) {

            if ($request->value == 'restart') {
                //active


                $pp = PaymentReminder::find($request->id);

                $cohorts = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->join('users', 'detail_user_id', 'users.id')->join('brint_reg', 'brint_reg.b_order_id', 'orders.order_unique_id')->join('calender', 'calender.calender_id', 'b_calender_id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->join('payment_reminder_details', 'orders.order_unique_id', 'payment_reminder_details.order_id')->select('calender.calender_id', 'calender.batch_name', 'packages.p_name', 'users.name', 'users.id As user_id', 'packages.package_id', 'orders.total_amount', 'orders.amount_paid', 'orders.coupon_amount', 'payment_system.payment_symbol', 'orders.created_at As order_date', 'calender.starting_date', 'calender.ending_date', 'orders.order_unique_id', 'real_msg')->where('payment_status', '!=', 'full')->groupBy('orders.order_unique_id')->where('packages.package_id', $pp->package_id)->where('calender.calender_id', $pp->calender_id)->where('p_r_id', $pp->payment_reminder_id)->get();
                if ($cohorts->count() != '') {

                    //return response($p->original_msg);
                    foreach ($cohorts as $cohort) {
                        //$p = PaymentReminder::find($request->id);
                        $c = $cohort->coupon_bonus;
                        $t = $cohort->total_amount - $cohort->coupon_bonus;
                        $p = $cohort->amount_paid;
                        $a = $c + $p;
                        $b = $t - $a;
                        $s = $cohort->payment_symbol;



                        $text1 = str_replace("{name}", $cohort->name, $cohort->real_msg);
                        $text2 = str_replace("{package}", $cohort->p_name, $text1);
                        $text3 = str_replace("{cohort}", $cohort->batch_name, $text2);
                        $text4 = str_replace("{total_amount}", $s . '' . number_format($t, 2), $text3);
                        $text5 = str_replace("{amount_paid}", $s . '' . number_format($a, 2), $text4);
                        $text6 = str_replace("{balance}", $s . '' . number_format($b, 2), $text5);
                        $text7 = str_replace("{order_date}", date('Y-m-d', strtotime($cohort->order_date)), $text6);
                        $text8 = str_replace("{cohort_starting_date}", date('Y-m-d', strtotime($cohort->starting_date)), $text7);
                        $text9 = str_replace("{cohort_ending_date}", date('Y-m-d', strtotime($cohort->ending_date)), $text8);
                        PaymentReminderDetails::where('p_r_id', $request->id)->where('package_id', $pp->package_id)->where('calender_id', $pp->calender_id)->where('order_id', $cohort->order_unique_id)->where('user_id', $cohort->user_id)->update(['status' => 'pending', 'msg' => $text9]);
                    }

                    PaymentReminder::where('payment_reminder_id', $request->id)->update(['status' => 'active']);
                    return response(1);
                }

                //PaymentReminder::where('payment_reminder_id', $request->id)->update(['status' => 'active']);
                //PaymentReminderDetails::join('orders', 'order_unique_id', 'payment_reminder_details.order_id')->where('p_r_id', $request->id)->where('orders.payment_status', '!=', 'full')->select('payment_reminder_details.status', 'payment_reminder_details.created_at', 'payment_reminder_details.updated_at')->update(['payment_reminder_details.status' => 'pending']);
                return response(1);
            } else if ($request->value == 'stopped') {
                //stopped
                PaymentReminder::where('payment_reminder_id', $request->id)->update(['status' => 'stopped']);

                return response(1);
            } else if ($request->value == 'delete') {
                //delete
                PaymentReminder::where('payment_reminder_id', $request->id)->delete();
                PaymentReminderDetails::where('p_r_id', $request->id)->delete();

                return response(1);
            } else {
                PaymentReminder::where('payment_reminder_id', $request->id)->update(['status' => 'active']);

                return response(1);
                //continue
            }
        }
    }




    public function view($id)
    {

        $paymentReminder = PaymentReminder::find($id);
        $title = $paymentReminder->title;

        $records = PaymentReminderDetails::join('users', 'id', 'user_id')->join('orders', 'order_unique_id', 'payment_reminder_details.order_id')->where('p_r_id', $id)->get();
        return view('AdminPages.paymentReminder.view')->with(['title' => $title, 'paymentReminder' => $paymentReminder, 'records' => $records]);
    }


    public function all()
    {

        $title = "View all";

        $records = PaymentReminder::orderBy('payment_reminder_id', 'DESC')->join('payment_reminder_details', 'p_r_id', 'payment_reminder_id')->join('orders', 'order_unique_id', 'payment_reminder_details.order_id')->select('payment_reminder_id', 'title', DB::raw('COUNT(p_r_id) As total'), 'payment_reminder.status', DB::raw('count(IF(payment_reminder_details.status = "pending", 1, NULL)) As pending'), DB::raw('count(IF(payment_reminder_details.status = "sent", 1, NULL)) As sent'), DB::raw('count(IF(orders.payment_status = "full", 1, NULL)) As paid'), DB::raw('count(IF(orders.payment_status != "full", 1, NULL)) As owing'), 'payment_reminder.created_at', 'payment_reminder.by')->groupBy('payment_reminder_id')->with('admin')->get();

        return view('AdminPages.paymentReminder.all')->with(['title' => $title, 'records' => $records]);
    }
}