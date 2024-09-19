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
use App\Mail\FacilitatorCohortAssignMail;
use App\Mail\CohortCoordinatorMail;
use App\Mail\CohortPaymentMail;

class FacilitatorCohortAssignController extends Controller
{


	public function __construct()
	{
		$this->middleware('admin');
	}



	public function cohortAssign()
	{

		$title = "Cohort Assign";

		$facilitators = Facilitator::all();
		$packages = Packages::where('p_cat_id', 1)->where('p_status', 'active')->get();
		return view('AdminPages.facilitator.cohortAssign')->with(['title' => $title, 'facilitators' => $facilitators, 'packages' => $packages]);
	}


	public function fetchCohorts(Request $request)
	{

		if ($request->ajax()) {

			$calender = Calender::doesnthave('fca')->where('c_p_id', $request->package_id)->get();
			return response($calender);
		}
	}



	public function cohortAssignUpload(Request $request)
	{
		if ($request->ajax()) {


			$check = FCA::where('cohort_id', $request->calender_id)->count();
			$facilitator = Facilitator::find($request->facilitator_id);
			$package = Packages::find($request->package_id);
			$cohort = Calender::find($request->calender_id);
			if ($check > 1) {

				return response()->json('Assigned Cohort');
			} else {

				$create = new FCA;
				$create->facilitator_id = $request->facilitator_id;
				$create->cohort_id = $request->calender_id;
				$create->package_id = $request->package_id;
				$create->assigned_by = auth()->guard('admin')->user()->id;
				$create->amount = $request->amount;
				$create->paid = 0;
				$create->currency = $facilitator->currency;

				if ($create->save()) {

					//Mail

					Mail::to($facilitator->email, $facilitator->name)->send(new FacilitatorCohortAssignMail($facilitator->name, $package->p_name, $cohort->batch_name, $cohort->starting_date, 'user'));
					Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new FacilitatorCohortAssignMail($facilitator->name, $package->p_name, $cohort->batch_name, $cohort->starting_date, 'admin'));

					//End
					return response()->json(1);
				} else {
					return response()->json('Error, Please Try Again!!!');
				}
			}
		}
	}



	public function assignedCohort()
	{

		$title = "Assigned Cohort";
		$fcas = FCA::orderBy('f_c_a_id', 'DESC')->with(['facilitator', 'cohort', 'reg', 'videos', 'admin'])->get();
		return view('AdminPages.facilitator.assignedCohort')->with(['fcas' => $fcas, 'title' => $fcas]);
	}




	public function assignedCohortSettings($id)
	{

		$title = "Assigned Cohort Settings";
		$fca = FCA::find($id);
		$id = $id;

		//Mail::to('lasisisaheed5@gmail.com', 'SwiftProfile')->send(new CohortCoordinatorMail('Saheedd','Vuserfw','TOF','2000-12-30','Coordinator','user'));

		$admins = Admin::select("*")
			->whereDoesntHave('coor', function ($query) use ($id) {
				$query->where('f_c_a_id', $id);
			})
			->get();

		$facilitators = Facilitator::all();
		$packages = Packages::where('p_cat_id', 1)->where('p_status', 'active')->get();
		return view('AdminPages.facilitator.assignedCohortSettings')->with(['title' => $title, 'admins' => $admins, 'fca' => $fca, 'facilitators' => $facilitators, 'packages' => $packages]);
	}



	public function add_coordinator(Request $request)
	{

		if ($request->ajax()) {


			$check = CohortCoordinator::where('admin_id', $request->admin_id)->where('f_c_a_id', $request->id)->count();
			$admin = Admin::find($request->admin_id);
			$cohort = Calender::find($request->cohort_id);
			$package = Packages::find($cohort->c_p_id);


			if ($check > 0) {
				return response('Existing record !!!!!');
			} else {

				$new = new CohortCoordinator;
				$new->f_c_a_id = $request->id;
				$new->cohort_id = $request->cohort_id;
				$new->admin_id = $request->admin_id;
				$new->role = $request->role;

				if ($new->save()) {

					//Mail
					Mail::to($admin->email, $admin->name)->send(new CohortCoordinatorMail($admin->name, $package->p_name, $cohort->batch_name, $cohort->starting_date, $request->role, 'user'));
					Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new CohortCoordinatorMail($admin->name, $package->p_name, $cohort->batch_name, $cohort->starting_date, $request->role, 'admin'));


					//Mail
					return response(1);
				} else {
					return response('Error, Please Try Again Later !!!');
				}
			}
		}
	}




	public function coordinator_list(Request $request)
	{

		if ($request->ajax()) {

			$coors = CohortCoordinator::orderBy('cohort_coordinator_id', 'DESC')->where('cohort_id', $request->cohort_id)->with(['admin'])->get();

			return response($coors);
		}
	}



	public function delete_coordinator(Request $request)
	{
		if ($request->ajax()) {

			$delete = CohortCoordinator::find($request->id);
			if ($delete->delete()) {
				return response(1);
			} else {
				return response('Error, Please Try Again Later !!!');
			}
		}
	}






	public function add_money(Request $request)
	{
		if ($request->ajax()) {

			$total_count = count(FCP::all());

			if (strlen($total_count) == 1) {
				$total_count_new = '000' . $total_count;
			} elseif (strlen($total_count) == 2) {
				$total_count_new = '00' . $total_count;
			} elseif (strlen($total_count) == 3) {
				$total_count_new = '0' . $total_count;
			} else {
				$total_count_new = $total_count;
			}


			$ref_id = 'SP_FC_PAYMENT_' . auth()->guard('admin')->user()->id . '_' . $request->facilitator_id . '_' . $total_count_new;

			$fca = FCA::find($request->id);
			$total_amount = $fca->amount;
			$paid = $fca->paid;
			$balance = $total_amount - $paid;

			$facilitator = Facilitator::find($request->facilitator_id);
			$package = Packages::find($request->package_id);
			$cohort = Calender::find($request->cohort_id);


			if ($request->amount > $balance) {
				return response('Amount cant be more than balance');
			} else {

				$new_amount = $paid + $request->amount;

				if ($paid > 0 and $balance == $request->amount) {
					$status = 'balance';
				} elseif ($paid == 0 and $total_amount == $request->amount + $paid) {
					$status = 'full';
				} else {
					$status = 'part';
				}

				$create = new FCP;
				$create->f_c_a_id = $request->id;
				$create->facilitator_id = $request->facilitator_id;
				$create->cohort_id = $request->cohort_id;
				$create->package_id = $request->package_id;
				$create->amount = $request->amount;
				$create->ref_id = $ref_id;
				$create->status = $status;
				$create->by = auth()->guard('admin')->user()->id;

				if ($create->save()) {

					$fca->paid = $paid + $request->amount;
					$fca->save();
					//Mail

					Mail::to($facilitator->email, $facilitator->name)->send(new CohortPaymentMail($facilitator->name, $package->p_name, $cohort->batch_name, $request->amount, $fca->currency, $status, 'user'));
					//Mail::to('hello@swiftprofile.com', 'SwiftProfile')->send(new CohortPaymentMail($facilitator->name,$package->p_name,$cohort->batch_name,$request->amount,$fca->currency,$status,'admin'));

					//
					return response(['status' => 1, 'paid' => $paid + $request->amount]);
				} else {

					return response(['Error, Try Again Later !!!']);
				}
			}
		}
	}








	public function fetch_money(Request $request)
	{
		if ($request->ajax()) {

			$records = FCP::orderBy('f_c_p_id', 'DESC')->where('cohort_id', $request->cohort_id)->get();

			return response($records);
		}
	}





	public function delete_money(Request $request)
	{
		if ($request->ajax()) {


			$fca = FCA::find($request->f_c_a_id);
			$paid = $fca->paid;
			$delete = FCP::find($request->id);
			$fca->paid = $paid - $delete->amount;
			$fca->save();
			if ($delete->delete()) {

				return response(['status' => 1, 'paid' => $paid - $delete->amount]);
			} else {

				return response(['Error, Try Again Later !!!']);
			}
		}
	}











	public function update_settings(Request $request)
	{
		if ($request->ajax()) {

			$facilitator = Facilitator::find($request->update_facilitator_id);
			$update = FCA::find($request->id);
			$update->facilitator_id = $request->update_facilitator_id;
			$update->cohort_id = $request->update_calender_id;
			$update->package_id = $request->update_package_id;
			$update->assigned_by = auth()->guard('admin')->user()->id;
			$update->amount = $request->update_amount;
			$update->currency = $facilitator->currency;

			if ($update->save()) {

				$check_c_c = CohortCoordinator::where('f_c_a_id', $request->id)->count();
				$check_c_p = FCP::where('f_c_a_id', $request->id)->count();

				if ($check_c_c > 0) {

					CohortCoordinator::where('f_c_a_id', $request->id)->update(['cohort_id' => $request->update_calender_id]);
				} else {
				}

				if ($check_c_p > 0) {

					FCP::where('f_c_a_id', $request->id)->update(['facilitator_id' => $request->update_facilitator_id, 'cohort_id' => $request->update_calender_id, 'package_id' => $request->update_package_id]);
				} else {
				}

				return response()->json(1);
			} else {
				return response()->json('Error, Please Try Again!!!');
			}
		}	
	}









	public function adminCohortAssign()
	{

		$title = "Cohort Duty";

		$asscohorts = CohortCoordinator::where('admin_id', auth()->guard('admin')->user()->id)->with(['cohort'])->with([
			'others' => function ($query) {

				$query->join('admins', 'id', 'admin_id')->where('admin_id', '!=', auth()->guard('admin')->user()->id);
			}
		])->get();

		return view('AdminPages.facilitator.adminCohortAssign')->with(['asscohorts' => $asscohorts, 'title' => $title]);
	}





	public function transactions()
	{

		$title = "Transactions";

		$payments = FCP::with(['cohort', 'facilitator', 'assigned_cohort'])->get();

		return view('AdminPages.facilitator.transactions')->with(['title' => $title, 'payments' => $payments]);
	}
}