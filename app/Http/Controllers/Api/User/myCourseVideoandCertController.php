<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use App\Orders;
use App\VideoView;
use App\BrintVideo;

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
        $categories = Orders::where('order_user_id', $user_id)->join('brint_reg', 'b_order_id', 'order_unique_id')->join('calender', 'calender_id', 'b_calender_id')->join('brint_videos', 'b_v_calender_id', 'calender_id')->join('packages', 'package_id', '=', 'c_p_id')->join('category', 'category_id', '=', 'p_cat_id')->orderBy('brint_reg_id', 'ASC')->groupBy('package_id', 'calender_id')->select('calender_id', 'batch_name', 'access', 'package_id', 'p_name', 'p_icon', 'app_image', DB::raw('count(brint_video_id) As total_count'))->get();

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




    ///
}