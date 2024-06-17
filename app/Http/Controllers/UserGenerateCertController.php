<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\OrderDetails;
use App\Cert;
use Session;
use Redirect;
use Storage;

class UserGenerateCertController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */


    public function generate($order_id, $p_id)
    {
        $base_url = url('/');
        $badge = OrderDetails::join('brint_reg', 'b_order_id', 'order_details.detail_order_id')->join('calender', 'calender.calender_id', 'brint_reg.b_calender_id')->where('detail_user_id', auth()->user()->id)->where('brint_reg.b_order_id', $order_id)->where('order_details.detail_p_id', $p_id)->with(['package'])->with([
            'cert' => function ($query) {

                $query->where('user_id', auth()->user()->id);
            }
        ])->get()->first();



        //return $badge->package->p_name;
        $total_count = count(Cert::all()) + 1;

        if (strlen($total_count) == 1) {
            $total_count_new = '000' . $total_count;
        } elseif (strlen($total_count) == 2) {
            $total_count_new = '00' . $total_count;
        } elseif (strlen($total_count) == 3) {
            $total_count_new = '0' . $total_count;
        } else {
            $total_count_new = $total_count;
        }
        if ($badge) {

            if ($badge->cert != null) {
                \Session::put('success', 'Your certificate has been generated successfully !');
                return Redirect::to('/user/brint/badges');
            } elseif ($badge->ending_date > date('Y-m-d')) {
                \Session::put('error', 'Your certificate will be available on ' . $badge->ending_date);
                return Redirect::to('/user/brint/badges');
            } else {

                ///
                header('content-type:image/png');
                $font1 = 'badges/fonts/Montserrat/static/Montserrat-Bold.ttf';
                $font2 = 'badges/fonts/Belleza/Belleza-Regular.ttf';
                $font3 = 'badges/fonts/Montserrat/static/Montserrat-SemiBold.ttf';
                $font4 = 'badges/fonts/Montserrat/static/Montserrat-Medium.ttf';
                $image = imagecreatefrompng("badges/certtemplates/" . $badge->package->p_name . ".png");
                $black = imagecolorallocate($image, 19, 21, 22);
                $blue = imagecolorallocate($image, 0, 0, 255);
                $name = strtolower(auth()->user()->name);
                // $name = "Lasisipopgeipfyaeldsd";
                $date = date('M, Y');
                $spcode = 'SP' . $total_count_new;


                $namefontsize = '';
                $namewidth = '';
                $nameheight = '';
                $namecolor = '';
                $namefont = '';

                ///


                if (strlen($name) == 10) {
                    $namefontsize = 250;
                    $namewidth = 2530;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 11) {
                    $namefontsize = 250;
                    $namewidth = 2460;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 12) {
                    $namefontsize = 250;
                    $namewidth = 2400;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 13) {
                    $namefontsize = 250;
                    $namewidth = 2350;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 14) {
                    $namefontsize = 250;
                    $namewidth = 2300;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 15) {
                    $namefontsize = 250;
                    $namewidth = 2200;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 16) {
                    $namefontsize = 250;
                    $namewidth = 2100;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 17) {
                    $namefontsize = 250;
                    $namewidth = 2000;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 18) {
                    $namefontsize = 250;
                    $namewidth = 2000;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 19) {
                    $namefontsize = 250;
                    $namewidth = 1950;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 20) {
                    $namefontsize = 250;
                    $namewidth = 1900;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 21) {
                    $namefontsize = 250;
                    $namewidth = 1800;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 22) {
                    $namefontsize = 250;
                    $namewidth = 1740;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 23) {
                    $namefontsize = 250;
                    $namewidth = 1500;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 24) {
                    $namefontsize = 250;
                    $namewidth = 1450;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 25) {
                    $namefontsize = 250;
                    $namewidth = 1450;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) == 26) {
                    $namefontsize = 250;
                    $namewidth = 1400;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } elseif (strlen($name) > 26) {
                    $namefontsize = 250;
                    $namewidth = 1300;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                } else {

                    $namefontsize = 250;
                    $namewidth = 2500;
                    $nameheight = 1900;
                    $namecolor = $black;
                    $namefont = $font2;
                }


                //
                imagettftext($image, $namefontsize, 0, $namewidth, $nameheight, $namecolor, $namefont, ucwords($name));
                imagettftext($image, 88, 0, 4230, 3160, $black, $font3, strtoupper($date));
                imagettftext($image, 60, 0, 4350, 3800, $black, $font4, strtoupper($spcode));
                $certname = "badges/certs/" . strtoupper($spcode) . ".png";
                //imagepng($image, $certname);
                ob_start();
                imagepng($image);
                $image_contents = ob_get_clean();

                if ($base_url == 'http://localhost' || $base_url == 'http://swiftprofile.test' || $base_url == 'https://dev.swiftprofile.com' || $base_url == 'http://dev.swiftprofile.com') {
                    $path = Storage::disk('s3')->put('TESTCERTS/' . strtoupper($spcode), $image_contents, [
                        'ContentDisposition' => 'attachment; filename="TESTCERTS/' . strtoupper($spcode) . '"',
                    ]);
                } else {
                    $path = Storage::disk('s3')->put('LIVECERTS/' . strtoupper($spcode), $image_contents, [
                        'ContentDisposition' => 'attachment; filename="LIVECERTS/' . strtoupper($spcode) . '"',
                    ]);
                }

                $path = Storage::disk('s3')->url($path);
                // imagedestroy($image);

                $insert = new Cert;
                $insert->order_id = $order_id;
                $insert->package_id = $p_id;
                $insert->user_id = auth()->user()->id;
                if ($base_url == 'http://localhost' || $base_url == 'http://swiftprofile.test' || $base_url == 'https://dev.swiftprofile.com' || $base_url == 'http://dev.swiftprofile.com') {
                    $insert->cert_name = "https://spbrintvideos.s3.eu-west-1.amazonaws.com/TESTCERTS/" . strtoupper($spcode);
                } else {
                    $insert->cert_name = "https://spbrintvideos.s3.eu-west-1.amazonaws.com/LIVECERTS/" . strtoupper($spcode);
                }
                $insert->spcode = strtoupper($spcode);
                $insert->save();

                \Session::put('success', 'Generated successfully !');
                return Redirect::to('/user/brint/badges');

                //
            }
        } else {
            \Session::put('error', 'No Record Found !');
            return Redirect::to('/user/brint/badges');
        }
    }
}