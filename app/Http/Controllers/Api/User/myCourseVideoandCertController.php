<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Mail;
use App\Orders;
use App\VideoView;
use App\BrintVideo;
use App\OrderDetails;
use App\Cert;
use Storage;
use App\BrintReg;
use App\Mail\BrintRegMail;

class myCourseVideoandCertController extends Controller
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



    public function videoCategories()
    {
        $user_id = auth()->user()->id;
        $categories = Orders::where('order_user_id', $user_id)->join('brint_reg', 'b_order_id', 'order_unique_id')->join('calender', 'calender_id', 'b_calender_id')->join('brint_videos', 'b_v_calender_id', 'calender_id')->join('packages', 'package_id', '=', 'c_p_id')->join('category', 'category_id', '=', 'p_cat_id')->orderBy('brint_reg_id', 'ASC')->groupBy('calender_id')->select('calender_id', 'batch_name', 'access', 'package_id', 'p_name', 'p_icon', 'app_image', DB::raw('count(brint_video_id) As total_count'))->get();

        return response()->json(['success' => true, 'data' => $categories], 200);
    }


    public function videoList($package_id, $calender_id)
    {
        $user_id = auth()->user()->id;
        $videos = Orders::where('order_user_id', $user_id)->join('brint_reg', 'b_order_id', 'order_unique_id')->join('calender', 'calender_id', 'b_calender_id')->join('brint_videos', 'b_v_calender_id', 'calender_id')->join('packages', 'package_id', '=', 'c_p_id')->join('category', 'category_id', '=', 'p_cat_id')->orderBy('brint_videos.by_text', 'ASC')->groupBy('brint_video_id')->where('package_id', $package_id)->where('calender_id', $calender_id)->select('order_unique_id', 'category_id', 'category_name', 'package_id', 'p_name', 'p_icon', 'app_image', 'calender_id', 'batch_name', 'access', 'brint_video_id', 'video_name', 'video_server_name', 'cover_image')->get();

        return response()->json(['success' => true, 'data' => $videos], 200);
    }



    public function video($video_id, $order_id)
    {

        $user_id = auth()->user()->id;
        $view = new VideoView;
        $view->user_id = $user_id;
        $view->video_id = $video_id;
        $view->save();

        $video = BrintVideo::join('packages', 'package_id', '=', 'b_v_p_id')->join('order_details', 'packages.package_id', '=', 'detail_p_id')->join('calender', 'c_p_id', '=', 'detail_p_id')->join('category', 'category_id', '=', 'p_cat_id')->where('brint_video_id', $video_id)->where('order_details.detail_order_id', $order_id)->where('calender.access', 1)->groupBy('brint_video_id')->where('detail_user_id', $user_id)->select('brint_video_id', 'video_name', 'video_server_name', 'cover_image', 'package_id', 'p_name', 'p_icon', 'app_image', 'detail_order_id As order_unique_id', 'calender_id', 'batch_name', 'access', 'category_id', 'category_name')->get();

        return response()->json(['success' => true, 'data' => $video], 200);
    }





    public function altvideoCategories()
    {
        $user_id = auth()->user()->id;
        $alts = BrintVideo::join('alt_video_access', 'brint_video_id', '=', 'b_a_a_b_v_id')->join('packages', 'package_id', '=', 'b_a_a_p_id')->join('category', 'category_id', '=', 'p_cat_id')->join('calender', 'calender.calender_id', 'b_v_calender_id')->where('b_a_a_user_id', $user_id)->orderBy('brint_videos.video_name', 'ASC')->groupBy('b_v_calender_id')->select('calender_id', 'batch_name', 'access', 'package_id', 'p_name', 'p_icon', 'app_image', DB::raw('count(brint_video_id) As total_count'))->get();

        return response()->json(['success' => true, 'data' => $alts], 200);
    }

    public function altvideoList($package_id, $calender_id)
    {
        $user_id = auth()->user()->id;
        $videos = BrintVideo::join('alt_video_access', 'brint_video_id', '=', 'b_a_a_b_v_id')->join('packages', 'package_id', '=', 'b_a_a_p_id')->join('category', 'category_id', '=', 'p_cat_id')->join('calender', 'calender.calender_id', 'b_v_calender_id')->where('b_a_a_user_id', $user_id)->groupBy('brint_video_id')->orderBy('brint_videos.by_text', 'ASC')->where('package_id', $package_id)->where('calender_id', $calender_id)->select('category_id', 'category_name', 'package_id', 'p_name', 'p_icon', 'app_image', 'calender_id', 'batch_name', 'access', 'brint_video_id', 'video_name', 'video_server_name', 'cover_image')->get();

        return response()->json(['success' => true, 'data' => $videos], 200);
    }


    public function altvideo($video_id)
    {

        $user_id = auth()->user()->id;
        $view = new VideoView;
        $view->user_id = $user_id;
        $view->video_id = $video_id;
        $view->save();

        $video = BrintVideo::join('alt_video_access', 'b_v_p_id', '=', 'b_a_a_p_id')->join('packages', 'package_id', '=', 'b_a_a_p_id')->join('category', 'category_id', '=', 'p_cat_id')->join('calender', 'calender.calender_id', 'b_v_calender_id')->where('b_a_a_user_id', $user_id)->groupBy('brint_video_id')->where('brint_video_id', $video_id)->select('brint_video_id', 'video_name', 'video_server_name', 'cover_image', 'package_id', 'p_name', 'p_icon', 'app_image', 'calender_id', 'batch_name', 'access', 'category_id', 'category_name')->get();

        return response()->json(['success' => true, 'data' => $video], 200);
    }






    public function certificateandbadges()
    {
        $badges = OrderDetails::join('brint_reg', 'b_order_id', 'order_details.detail_order_id')->join('calender', 'calender.calender_id', 'brint_reg.b_calender_id')->where('detail_user_id', auth()->user()->id)->groupBy('order_details.detail_p_id')->with([
            'package' => function ($query) {

                $query->select('package_id', 'p_name', 'p_icon', 'app_image', 'p_cat_id As category_id');
            }
        ])->with([
                    'cert' => function ($query) {

                        $query->where('user_id', auth()->user()->id);
                    }
                ])->select('detail_order_id', 'calender_id', 'batch_name', 'detail_p_id', 'calender.status As cohort_status', 'starting_date', 'ending_date')->get();

        return response()->json(['success' => true, 'data' => $badges], 200);
    }



    public function certificateandbadgesGenerate($order_id, $p_id)
    {
        $badge = OrderDetails::join('brint_reg', 'b_order_id', 'order_details.detail_order_id')->join('calender', 'calender.calender_id', 'brint_reg.b_calender_id')->where('detail_user_id', auth()->user()->id)->where('brint_reg.b_order_id', $order_id)->where('order_details.detail_p_id', $p_id)->with(['package'])->with([
            'cert' => function ($query) {

                $query->where('user_id', auth()->user()->id);
            }
        ])->get()->first();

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
                return response()->json(['success' => true, 'message' => 'Your certificate has been generated successfully !'], 200);
            } elseif ($badge->ending_date > date('Y-m-d')) {
                return response()->json(['success' => false, 'message' => 'Your certificate will be available on ' . $badge->ending_date], 400);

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

                $path = Storage::disk('s3')->put('LIVECERTS/' . strtoupper($spcode), $image_contents, [
                    'ContentDisposition' => 'attachment; filename="LIVECERTS/' . strtoupper($spcode) . '"',
                ]);
                $path = Storage::disk('s3')->url($path);
                // imagedestroy($image);
//TESTCERTS
//LIVECERTS
                $insert = new Cert;
                $insert->order_id = $order_id;
                $insert->package_id = $p_id;
                $insert->user_id = auth()->user()->id;
                $insert->cert_name = "https://spbrintvideos.s3.eu-west-1.amazonaws.com/LIVECERTS/" . strtoupper($spcode);
                $insert->spcode = strtoupper($spcode);
                $insert->save();

                return response()->json(['success' => true, 'message' => 'Generated successfully !'], 200);
            }

        } else {
            return response()->json(['success' => false, 'message' => 'No Record Found !'], 400);

        }


    }






    public function mycourses()
    {
        $brints = Orders::join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('order_user_id', auth()->user()->id)->select('package_id', 'packages.p_name', 'p_icon', 'app_image', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id As category_id')->where('detail_cat_id', 1)->with([
            'reg' => function ($query) {

                $query->join('calender', 'calender_id', 'b_calender_id')->join('order_details', 'detail_p_id', 'b_p_id')->where('detail_user_id', auth()->user()->id);

            }
        ])->with([
                    'cert' => function ($query) {

                        $query->where('user_id', auth()->user()->id);
                    }
                ])->get();

        return response()->json(['success' => true, 'data' => $brints], 200);
    }




    public function courseSetup(Request $request)
    {

        if ($request->package_id == '') {
            return response()->json(['success' => false, 'message' => 'Package ID is required!'], 400);
        }

        if ($request->category_id == '') {
            return response()->json(['success' => false, 'message' => 'Category ID is required!'], 400);
        }

        if ($request->order_id == '') {
            return response()->json(['success' => false, 'message' => 'Order ID is required!'], 400);
        }

        if ($request->calender_id == '') {
            return response()->json(['success' => false, 'message' => 'Calendar ID is required!'], 400);
        }

        $check = BrintReg::where('b_p_id', $request->package_id)->where('b_order_id', $request->order_id)->count();

        if ($check > 0) {
            return response()->json(['success' => true, 'message' => 'Your cohort was setup successfully!'], 200);

        } else {

            $new = new BrintReg;
            $new->b_p_id = $request->package_id;
            $new->b_c_id = $request->category_id;
            $new->b_order_id = $request->order_id;
            $new->b_calender_id = $request->calender_id;
            $new->b_time_id = 1;
            $save = $new->save();

            if ($save) {
                Mail::to(auth()->user()->email, auth()->user()->name)->send(new BrintRegMail(auth()->user()->id, $request->package_id, $request->category_id, $request->order_id, $request->calender_id, 1, 'user'));
                Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new BrintRegMail(auth()->user()->id, $request->package_id, $request->category_id, $request->order_id, $request->calender_id, 1, 'admin'));
                return response()->json(['success' => true, 'message' => 'Your cohort has been setup successfully!'], 200);

            } else {
                return response()->json(['success' => false, 'message' => 'Error, Please try again later !!!'], 400);

            }

        }


    }



    ///
}