<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use DB;
use App\Consultation;
use App\Orders;
use App\Packages;

class CSVController extends Controller
{


    public function index(){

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

        $callback = function() use($users, $columns) {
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


    public function unconsultedusers(){


    	 $fileName = 'unconsultedusers.csv';

   $users = User::doesnthave('consult')->get();

   $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

   $columns = array('Row ID','User Email Address');

        $callback = function() use($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
                  foreach ($users as $user) {
                $row['User Email Address']  = $user->email;
                $row['Row ID'] = $no;
                

                fputcsv($file, array($row['Row ID'],$row['User Email Address']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);



    }





    public function users(){


         $fileName = 'users.csv';

   $users = User::all();

   $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

   $columns = array('Row ID','Full Name','User Email Address','Location');

        $callback = function() use($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
                  foreach ($users as $user) {
                    $row['Full Name']  = $user->name;
                    $row['Location']  = $user->country_name;
                    $row['User Email Address']  = $user->email;
                    $row['Row ID'] = $no;
                

                fputcsv($file, array($row['Row ID'],$row['Full Name'],$row['User Email Address'],$row['Location']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);



    }






    public function consulted(){


         $fileName = 'consultedusers.csv';

   $users = Consultation::join('users', 'users.id','user_id')->select('*','users.created_at As time_created')->get();

   $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

   $columns = array('Row ID','Full Name','User Email Address','Location');

        $callback = function() use($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
                  foreach ($users as $user) {
                    $row['Full Name']  = $user->name;
                    $row['Location']  = $user->country_name;
                    $row['User Email Address']  = $user->email;
                    $row['Row ID'] = $no;
                

                fputcsv($file, array($row['Row ID'],$row['Full Name'],$row['User Email Address'],$row['Location']));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);



    }



    public function brintpackagebreakdown($package_id){

        $pac = Packages::find($package_id);



         $fileName = $pac->p_name.'.csv';

   $brints = Orders::join('order_details','order_details.detail_order_id','orders.order_unique_id')->join('packages','packages.package_id','detail_p_id')->where('package_id',$package_id)->join('users','detail_user_id', 'users.id')->select('packages.p_name','orders.payment_status','package_id','order_unique_id','p_cat_id','name','id','country_name','email')->where('detail_cat_id',1)->with(['usercohort'=> function ($query) use ($package_id){ 

  $query->join('calender','calender_id', 'b_calender_id')->where('c_p_id',$package_id);

 }])->get();

   $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

   $columns = array('Row ID','UserName','User Email Address','Location','Cohort');

        $callback = function() use($brints, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $no = 1;
                  foreach ($brints as $brint) {
                    $row['UserName']  = $brint->name;
                    $row['Location']  = $brint->country_name;
                    $row['User Email Address']  = $brint->email;
                    $row['Row ID'] = $no;

                    if ($brint->usercohort == null) {
                        $cohort = $row['Cohort']  = 'No Setup';
                    }else{
                        $cohort = $row['Cohort']  = $brint->usercohort->batch_name;
                    }
                

                fputcsv($file, array($row['Row ID'],$row['UserName'],$row['User Email Address'],$row['Location'],$cohort));
                $no++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);


    }









}
