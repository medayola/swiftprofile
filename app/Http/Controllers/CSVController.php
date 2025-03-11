<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use DB;
use App\Consultation;
use App\Orders;
use App\Packages;
use App\OrderDetails;
use App\TrtgEvent;
use App\FreeBrint;
use App\Calender;

class CSVController extends Controller
{


    public function index()
    {

        $fileName = 'users.csv';
        $users = User::all();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Email');

        $callback = function () use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);


            foreach ($users as $user) {
                $row['Email']  = $user->email;


                fputcsv($file, array($row['Email']));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }



    public function exportFreeBrints($calender_id){

        $calender = Calender::find($calender_id);

        $fileName = $calender->batch_name.'-Free.csv';

         $regs = FreeBrint::where('calender_id',$calender_id)->with(['user'])->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'Name', 'Email','Phone','Location','Status','At');

        $callback = function () use ($regs, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($regs as $reg) {
                $row['Name']  = $reg->user->name;
                $row['Row ID'] = $no;
                $row['Email']  = $reg->user->email;
                $row['Phone'] = $reg->user->phone_no;
                $row['Location']  = $reg->user->country_name;
                $row['Status'] = $reg->status;
                $row['At']  = $reg->created_at;
                



                fputcsv($file, array($row['Row ID'], $row['Name'], $row['Email'], $row['Phone'], $row['Location'], $row['Status'], $row['At']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);

    }


    public function unconsultedusers()
    {


        $fileName = 'unconsultedusers.csv';

        $users = User::doesnthave('consult')->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'User Email Address');

        $callback = function () use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($users as $user) {
                $row['User Email Address']  = $user->email;
                $row['Row ID'] = $no;


                fputcsv($file, array($row['Row ID'], $row['User Email Address']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }





    public function users()
    {


        $fileName = 'users.csv';

        $users = User::with('jobber')->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'Full Name', 'User Email Address', 'Job Status', 'Location');

        $callback = function () use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($users as $user) {
                $row['Full Name']  = $user->name;
                $row['Location']  = $user->country_name;
                $row['User Email Address']  = $user->email;
                $row['Row ID'] = $no;

                if ($user->jobber->count() > 0) {
                    $job_status = 'Gotten a Job';
                } else {
                    $job_status = 'No Job';
                }


                fputcsv($file, array($row['Row ID'], $row['Full Name'], $row['User Email Address'], $job_status, $row['Location']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }






    public function consulted()
    {


        $fileName = 'consultedusers.csv';

        $users = Consultation::join('users', 'users.id', 'user_id')->select('*', 'users.created_at As time_created')->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'Full Name', 'User Email Address', 'Location');

        $callback = function () use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($users as $user) {
                $row['Full Name']  = $user->name;
                $row['Location']  = $user->country_name;
                $row['User Email Address']  = $user->email;
                $row['Row ID'] = $no;


                fputcsv($file, array($row['Row ID'], $row['Full Name'], $row['User Email Address'], $row['Location']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }





    public function brintpackagebreakdownNew($package_id, $country, $cohort, $payment)
    {

        $pac = Packages::find($package_id);



        $fileName = str_replace(array(
            '\'', '"',
            ',', ';', '<', '>'
        ), '', $pac->p_name) . '.csv';

        if ($cohort == 'e' and $payment == 'e' and $country != 'e') {
            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount', 'phone_no', 'order_payment_type')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

                $query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
            }])->where('users.country_name', $country)->get();
        } else if ($cohort == 'e' and $payment != 'e' and $country == 'e') {
            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount', 'phone_no', 'order_payment_type')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

                $query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
            }])->where('payment_status', $payment)->get();
        } else if ($cohort == 'e' and $payment != 'e' and $country != 'e') {
            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount', 'phone_no', 'order_payment_type')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

                $query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
            }])->where('payment_status', $payment)->where('users.country_name', $country)->get();
        } else if ($cohort != 'e' and $payment == 'e' and $country == 'e') {

            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->join('brint_reg', 'b_order_id', 'order_unique_id')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount', 'phone_no', 'order_payment_type')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

                $query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
            }])->where('b_calender_id', $cohort)->get();
        } else if ($cohort == 'e' and $payment != 'e' and $country != 'e') {

            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount', 'phone_no', 'order_payment_type')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

                $query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
            }])->get();
        } else if ($cohort != 'e' and $payment == 'e' and $country != 'e') {

            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->join('brint_reg', 'b_order_id', 'order_unique_id')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount', 'phone_no', 'order_payment_type')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

                $query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
            }])->where('b_calender_id', $cohort)->where('users.country_name', $country)->get();
        } else if ($cohort != 'e' and $payment != 'e' and $country == 'e') {

            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->join('brint_reg', 'b_order_id', 'order_unique_id')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount', 'phone_no', 'order_payment_type')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

                $query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
            }])->where('b_calender_id', $cohort)->where('payment_status', $payment)->get();
        } else if ($cohort != 'e' and $payment != 'e' and $country != 'e') {

            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->join('brint_reg', 'b_order_id', 'order_unique_id')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount', 'phone_no', 'order_payment_type')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

                $query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
            }])->where('b_calender_id', $cohort)->where('payment_status', $payment)->where('users.country_name', $country)->get();
        } else {

            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount', 'phone_no', 'order_payment_type')->where('detail_cat_id', 1)->with(['jobber', 'usercohort' => function ($query) use ($package_id) {

                $query->join('calender', 'calender_id', 'b_calender_id')->where('c_p_id', $package_id);
            }])->get();
        }



        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'UserName', 'User Phone Number', 'User Email Address', 'Location', 'Cohort', 'Total Amount', 'Payment Type', 'Payment Status', 'Balance', 'Job Status');

        //return $brints;

        $callback = function () use ($brints, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($brints as $brint) {
                $row['UserName']  = $brint->name;
                $row['Location']  = $brint->country_name;
                $row['User Email Address']  = $brint->email;
                $row['User Phone Number']  = $brint->phone_no;
                $row['Row ID'] = $no;

                if ($brint->usercohort == null) {
                    $cohort = $row['Cohort']  = 'No Setup';
                } else {
                    $cohort = $row['Cohort']  = $brint->usercohort->batch_name;
                }

                
                $row['Total Amount'] = $brint->payment_code . ' ' . number_format($brint->total_amount - $brint->coupon_amount, 2);
                $row['Payment Status'] = $brint->payment_status;
                $row['Payment Type'] = $brint->order_payment_type;


                /////////////////////////////////////////

                $c = $brint->coupon_amount;
                $p = $brint->amount_paid;
                $a = $c + $p;
                $b = abs($a - $brint->total_amount);

                /////////////////////////////////////////


                if ($brint->payment_status == 'half') {
                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'first payment') {
                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'second payment') {

                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'placement') {

                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'manual') {

                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else {
                    $balance = $row['Balance']  = 'Full Payment';
                }


                


              

                if ($brint->jobber != null) {
                    $job_status = 'Gotten a Job';
                } else {
                    $job_status = 'No Job';
                }

                


                


                fputcsv($file, array($row['Row ID'], $row['UserName'], $row['User Phone Number'], $row['User Email Address'], $row['Location'], $cohort, $row['Total Amount'], $row['Payment Type'], $row['Payment Status'], $balance, $job_status));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }




    public function nocohortusers()
    {



        $fileName = 'nocohortusers.csv';

        $users = User::whereDoesntHave('order_no_cohort', function ($query) {
            $query->where('detail_cat_id', 1);
        })->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'Full Name', 'User Email Address', 'Location');

        $callback = function () use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($users as $user) {
                $row['Full Name']  = $user->name;
                $row['Location']  = $user->country_name;
                $row['User Email Address']  = $user->email;

                $row['Row ID'] = $no;


                fputcsv($file, array($row['Row ID'], $row['Full Name'], $row['User Email Address'], $row['Location']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }






    public function resumepackagebreakdownNew($package_id, $country, $payment)
    {

        $pac = Packages::find($package_id);



        $fileName = str_replace(array(
            '\'', '"',
            ',', ';', '<', '>'
        ), '', $pac->p_name) . '.csv';

        if ($payment == 'e' and $country != 'e') {
            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 2)->where('users.country_name', $country)->get();
        } else if ($payment != 'e' and $country == 'e') {
            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 2)->where('payment_status', $payment)->get();
        } else if ($payment != 'e' and $country != 'e') {
            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 2)->where('payment_status', $payment)->where('users.country_name', $country)->get();
        } else {

            $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('package_id', $package_id)->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_symbol', 'amount_paid', 'coupon_amount')->where('detail_cat_id', 2)->get();
        }

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'UserName', 'User Email Address', 'Location');

        $callback = function () use ($brints, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($brints as $brint) {
                $row['UserName']  = $brint->name;
                $row['Location']  = $brint->country_name;
                $row['User Email Address']  = $brint->email;
                $row['Row ID'] = $no;



                fputcsv($file, array($row['Row ID'], $row['UserName'], $row['User Email Address'], $row['Location']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }





    public function AllBrintPaymentRecord()
    {


        $fileName = 'BrintpaymentRecord.csv';

        $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->join('users', 'detail_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_code', 'p_name', 'amount_paid', 'coupon_amount', 'order_payment_type')->where('detail_cat_id', 1)->with(['usercohort' => function ($query) {

            $query->join('calender', 'calender_id', 'b_calender_id');
        }])->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'UserName', 'User Email Address', 'Location', 'Package Name', 'Cohort', 'Total Amount', 'Payment Type', 'Payment Status', 'Balance');

        $callback = function () use ($brints, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($brints as $brint) {
                $row['UserName']  = $brint->name;
                $row['Location']  = $brint->country_name;
                $row['User Email Address']  = $brint->email;
                $row['Row ID'] = $no;
                $row['Package Name'] = $brint->p_name;
                if ($brint->usercohort == null) {
                    $cohort = $row['Cohort']  = 'No Setup';
                } else {
                    $cohort = $row['Cohort']  = $brint->usercohort->batch_name;
                }
                $row['Total Amount'] = $brint->payment_code . ' ' . number_format($brint->total_amount - $brint->coupon_amount, 2);
                $row['Payment Status'] = $brint->payment_status;
                $row['Payment Type'] = $brint->order_payment_type;


                /////////////////////////////////////////

                $c = $brint->coupon_amount;
                $p = $brint->amount_paid;
                $a = $c + $p;
                $b = abs($a - $brint->total_amount);

                /////////////////////////////////////////


                if ($brint->payment_status == 'half') {
                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'first payment') {
                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'second payment') {

                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'placement') {

                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'manual') {

                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else {
                    $balance = $row['Balance']  = 'Full Payment';
                }


                fputcsv($file, array($row['Row ID'], $row['UserName'], $row['User Email Address'], $row['Location'], $row['Package Name'], $cohort, $row['Total Amount'], $row['Payment Type'], $row['Payment Status'], $balance));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }







    public function paymentLog()
    {


        $fileName = 'PaymentLogs.csv';

        $brints = Orders::join('users', 'order_user_id', 'users.id')->join('payment_system', 'payment_system.abbr', '=', 'users.country_name')->select('orders.payment_status', 'order_unique_id', 'name', 'id', 'payment_system.country_name', 'email', 'total_amount', 'payment_code', 'amount_paid', 'coupon_amount', 'order_payment_type')->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'UserName', 'User Email Address', 'Location', 'OrderID', 'Total Amount', 'Payment Type', 'Payment Status', 'Balance');

        $callback = function () use ($brints, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($brints as $brint) {
                $row['UserName']  = $brint->name;
                $row['Location']  = $brint->country_name;
                $row['User Email Address']  = $brint->email;
                $row['Row ID'] = $no;
                $row['OrderID'] = $brint->order_unique_id;


                $row['Total Amount'] = $brint->payment_code . ' ' . number_format($brint->total_amount - $brint->coupon_amount, 2);
                $row['Payment Status'] = $brint->payment_status;
                $row['Payment Type'] = $brint->order_payment_type;


                /////////////////////////////////////////

                $c = $brint->coupon_amount;
                $p = $brint->amount_paid;
                $a = $c + $p;
                $b = abs($a - $brint->total_amount);

                /////////////////////////////////////////


                if ($brint->payment_status == 'half') {
                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'first payment') {
                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'second payment') {

                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'placement') {

                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else if ($brint->payment_status == 'manual') {

                    $balance = $row['Balance']  = $brint->payment_code . ' ' . number_format($b, 2);
                } else {
                    $balance = $row['Balance']  = 'Full Payment';
                }


                fputcsv($file, array($row['Row ID'], $row['UserName'], $row['User Email Address'], $row['Location'], $row['OrderID'], $row['Total Amount'], $row['Payment Type'], $row['Payment Status'], $balance));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }






    public function trtgEvent()
    {


        $fileName = 'trtgEventRegRecord.csv';

        $users = TrtgEvent::orderBy('trtg_event_id', 'DESC')->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'Full Name', 'User Email Address', 'Location', 'School', 'Phone', 'Date');

        $callback = function () use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($users as $user) {
                $row['Full Name']  = $user->name;
                $row['Location']  = $user->country_name;
                $row['User Email Address']  = $user->email;
                $row['School']  = $user->school_name;
                $row['Phone']  = $user->phone_no;
                $row['Date']  = (string)date('Y-m-d', strtotime($user->created_at));
                $row['Row ID'] = $no;


                fputcsv($file, array($row['Row ID'], $row['Full Name'], $row['User Email Address'], $row['Location'], $row['School'], $row['Phone'], $row['Date']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }





    public function noOrderRecordUsers()
    {

        $fileName = 'noOrderRecordUsers.csv';

        $users = User::doesnthave('orders')->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Row ID', 'Full Name', 'User Email Address', 'Location');

        $callback = function () use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
            foreach ($users as $user) {
                $row['Full Name']  = $user->name;
                $row['Location']  = $user->country_name;
                $row['User Email Address']  = $user->email;
                $row['Row ID'] = $no;


                fputcsv($file, array($row['Row ID'], $row['Full Name'], $row['User Email Address'], $row['Location']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}