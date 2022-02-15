<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use DB;
use App\Consultation;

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

   $users = User::doesnthave('consult')->get();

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









}
