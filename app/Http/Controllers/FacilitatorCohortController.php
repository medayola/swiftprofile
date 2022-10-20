<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use Storage;
use App\Facilitator;
use App\Packages;
use App\FCA;
use App\Calender;
use App\CohortCoordinator;
use App\Admin;
use App\FCP;
use App\User;
use App\BrintReg;
use App\BrintVideo;

class FacilitatorCohortController extends Controller
{


	public function __construct()
	{
		$this->middleware('facilitator');
	}


	public function index()
	{

		$title = "Packages";

		$fcas = FCA::orderBy('f_c_a_id', 'DESC')->with(['package', 'cohort', 'reg', 'videos', 'admin'])->where('facilitator_id', auth()->guard('facilitator')->user()->id)->get();

		return view('FacilitatorPages.cohort.index')->with(['title' => $title, 'fcas' => $fcas]);
	}



	public function Students($id, $cohort_id)
	{

		$title = "Students";
		$fca = FCA::find($id);
		$students = BrintReg::join('orders', 'b_order_id', 'orders.order_unique_id')->join('users', 'id', 'orders.order_user_id')->where('b_calender_id', $cohort_id)->select('*', 'brint_reg.created_at As time_created')->orderBy('users.name', 'ASC')->get();

		return view('FacilitatorPages.cohort.students')->with(['title' => $title, 'students' => $students, 'fca' => $fca]);
	}




	public function videoCategories()
	{

		$title = "video Categories";

		$videos = FCA::with(['package', 'cohort', 'videos'])->where('facilitator_id', auth()->guard('facilitator')->user()->id)->get();

		return view('FacilitatorPages.cohort.videoCategories')->with(['title' => $title, 'videos' => $videos]);
	}





	public function videos($id, $cohort_id)
	{

		$title = "Videos";

		$fca = FCA::find($id);

		$videos = BrintVideo::join('packages', 'package_id', '=', 'b_v_p_id')->join('category', 'category_id', '=', 'p_cat_id')->join('calender', 'calender_id', 'b_v_calender_id')->groupBy('brint_video_id')->orderBy('brint_videos.by_text', 'ASC')->where('calender_id', $cohort_id)->get();

		return view('FacilitatorPages.cohort.videos')->with(['title' => $title, 'videos' => $videos, 'fca' => $fca]);
	}



	public function watchVideo($name, $id)
	{

		$title = $name;

		$videos = BrintVideo::join('packages', 'package_id', '=', 'b_v_p_id')->join('category', 'category_id', '=', 'p_cat_id')->groupBy('brint_video_id')->where('brint_video_id', $id)->get();

		return view('FacilitatorPages.cohort.watchVideo')->with(['videos' => $videos, 'title' => $title, 'name' => $name]);
	}






	public function details($id)
	{

		$title = "Cohort Details";
		$fca = FCA::find($id);
		$id = $id;




		$facilitators = Facilitator::all();
		$packages = Packages::where('p_cat_id', 1)->where('p_status', 'active')->get();
		$coors = CohortCoordinator::orderBy('cohort_coordinator_id', 'ASC')->where('f_c_a_id', $id)->with(['admin'])->get();

		$payments = FCP::orderBy('f_c_p_id', 'DESC')->where('f_c_a_id', $id)->where('facilitator_id', auth()->guard('facilitator')->user()->id)->get();

		return view('FacilitatorPages.cohort.details')->with(['title' => $title, 'fca' => $fca, 'facilitators' => $facilitators, 'packages' => $packages, 'coors' => $coors, 'payments' => $payments]);
	}









	public function transactions()
	{

		$title = "Transactions";

		$payments = FCP::with(['cohort', 'assigned_cohort'])->where('facilitator_id', auth()->guard('facilitator')->user()->id)->get();


		return view('FacilitatorPages.cohort.transactions')->with(['title' => $title, 'payments' => $payments]);
	}
}
