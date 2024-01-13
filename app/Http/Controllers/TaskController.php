<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\Packages;
use App\Category;
use App\Orders;
use App\OrderDetails;
use App\Admin;
use App\Task;
use App\Mail\TaskMail;
use Storage;
use App\Mail\TaskAdminStatusUpdateMail;
use App\Mail\TaskAdminFileUploadMail;
use App\Mail\TaskFileUploadMail;
use App\Mail\TaskStatusMail;

class TaskController extends Controller
{
	public function __construct()
	{
		$this->middleware('admin');
	}


	public function index()
	{

		$title = "View Record";

		$tasks = Task::join('category', 'category_id', 'task_cat_id')->join('admins', 'id', 'task_admin_id')->where('task_assigned_by', auth()->guard('admin')->user()->id)->orderBy('task_id', 'DESC')->with([
			'detail' => function ($query) {

				$query->join('users', 'detail_user_id', 'id')->join('packages', 'package_id', 'detail_p_id');
			}
		])->with([
					'cohort' => function ($query) {

						$query->join('brint_reg', 'b_order_id', 'detail_order_id')->join('calender', 'calender_id', 'b_calender_id');
					}
				])->get();

		//Mail::to('lasisisaheed5@gmail.com', 'Saheed')->send(new TaskAdminFileUploadMail('Irawo','66767-IOF_6','file','user'));

		return view('AdminPages.task.index')->with(['title' => $title, 'tasks' => $tasks]);
	}




	public function overall()
	{

		$title = "View Record";

		$tasks = Task::join('category', 'category_id', 'task_cat_id')->join('admins As Admin', 'Admin.id', 'task_admin_id')->join('admins As Assigned', 'Assigned.id', 'task_assigned_by')->orderBy('task_id', 'DESC')->with([
			'detail' => function ($query) {

				$query->join('users', 'detail_user_id', 'id')->join('packages', 'package_id', 'detail_p_id');
			}
		])->with([
					'cohort' => function ($query) {

						$query->join('brint_reg', 'b_order_id', 'detail_order_id')->join('calender', 'calender_id', 'b_calender_id');
					}
				])->select('*', 'Admin.name As admin_name', 'Assigned.name As assigned_name')->get();

		//Mail::to('lasisisaheed5@gmail.com', 'Saheed')->send(new TaskAdminFileUploadMail('Irawo','66767-IOF_6','file','user'));

		return view('AdminPages.task.overall')->with(['title' => $title, 'tasks' => $tasks]);
	}



	public function mytask()
	{

		$title = "My Task";

		$tasks = Task::join('category', 'category_id', 'task_cat_id')->join('admins', 'id', 'task_assigned_by')->where('task_admin_id', auth()->guard('admin')->user()->id)->orderBy('task_id', 'DESC')->with([
			'detail' => function ($query) {

				$query->join('users', 'detail_user_id', 'id')->join('packages', 'package_id', 'detail_p_id');
			}
		])->with([
					'cohort' => function ($query) {

						$query->join('brint_reg', 'b_order_id', 'detail_order_id')->join('calender', 'calender_id', 'b_calender_id');
					}
				])->get();

		//Mail::to('lasisisaheed5@gmail.com', 'Saheed')->send(new TaskAdminFileUploadMail('Irawo','66767-IOF_6','file','user'));

		return view('AdminPages.task.mytask')->with(['title' => $title, 'tasks' => $tasks]);
	}


	public function create()
	{

		$title = "Create Task";
		$category = Category::all();
		$admins = Admin::all();

		//Mail::to('lasisisaheed5@gmail.com', 'Saheed')->send(new TaskMail('Lasisi Eje Saheed','352-kaska','Resume','Cv','','hellosadfjasldkfjaklsdjflkasdjfas','admin'));
		//return $packages = OrderDetails::doesnthave('task')->where('detail_cat_id',1)->join('users','detail_user_id','id')->join('packages','package_id','detail_p_id')->get();
		return view('AdminPages.task.create')->with(['title' => $title, 'category' => $category, 'admins' => $admins]);
	}



	public function fetchPackages(Request $request)
	{

		if ($request->ajax()) {

			if ($request->category_id == 1) {
				$packages = OrderDetails::doesnthave('task')->where('detail_cat_id', $request->category_id)->join('users', 'detail_user_id', 'id')->join('packages', 'package_id', 'detail_p_id')->join('brint_reg', 'b_order_id', 'detail_order_id')->join('calender', 'calender_id', 'b_calender_id')->where('calender.status', '!=', 'ended')->where('p_status', 'active')->select('*', 'order_details.created_at As date')->get();

				return response($packages);
			}

			$packages = OrderDetails::doesnthave('task')->where('detail_cat_id', $request->category_id)->join('users', 'detail_user_id', 'id')->join('packages', 'package_id', 'detail_p_id')->where('p_status', 'active')->select('*', 'order_details.created_at As date')->get();

			return response($packages);
		}
	}





	public function upload(Request $request)
	{

		if ($request->ajax()) {


			$total_count = count(Task::all());

			if (strlen($total_count) == 1) {
				$total_count_new = '000' . $total_count;
			} elseif (strlen($total_count) == 2) {
				$total_count_new = '00' . $total_count;
			} elseif (strlen($total_count) == 3) {
				$total_count_new = '0' . $total_count;
			} else {
				$total_count_new = $total_count;
			}

			$code = 'SPT' . auth()->guard('admin')->user()->id . '' . $total_count_new . '' . $request->admin_id;
			$check = Task::where('task_order_detail_id', $request->order_detail_id)->count();

			if ($check > 0) {
				return response()->json('Assigned Already');
			} else {

				$create = new Task;
				$create->task_unique_code = $code;
				$create->task_cat_id = $request->category_id;
				$create->task_order_detail_id = $request->order_detail_id;
				$create->task_admin_id = $request->admin_id;
				$create->task_desc = $request->desc;
				$create->task_assigned_by = auth()->guard('admin')->user()->id;
				$create->task_assigned_date = date('Y-m-d');
				$create->task_admin_status = 'pending';
				$create->task_status = 'active';
				if ($request->deadline != '') {
					$create->deadline = $request->deadline;
					$deadline = $request->deadline;
				} else {
					$create->deadline = '';
					$deadline = '';
				}
				$create->task_admin_file = '';


				if ($request->file('task_file') != '') {

					$path = Storage::disk('s3')->put('TASK_FILE', $request->file('task_file'));
					$path = Storage::disk('s3')->url($path);
					$create->task_file = $path;
				} else {
					$create->task_file = '';
				}

				if ($create->save()) {

					$admin = Admin::find($request->admin_id);
					$cat = Category::find($request->category_id);
					$d = OrderDetails::find($request->order_detail_id);
					$pac = Packages::find($d->detail_p_id);

					Mail::to($admin->email, $admin->name)->send(new TaskMail($admin->name, $code, $cat->category_name, $pac->p_name, $deadline, $request->desc, 'user'));

					Mail::to('task@swiftprofile.com', 'Task Mail')->send(new TaskMail($admin->name, $code, $cat->category_name, $pac->p_name, $deadline, $request->desc, 'admin'));



					return response()->json(1);
				} else {
					return response()->json('Error, Please Try Again Later.');
				}
			}
		}
	}



	public function adminUpdateStatus(Request $request)
	{
		if ($request->ajax()) {

			$update = Task::find($request->id);
			$update->task_admin_status = 'in progress';
			$update->task_status = 'pending';
			if ($update->save()) {

				$admin = Admin::find($update->task_assigned_by);

				Mail::to($admin->email, $admin->name)->send(new TaskAdminStatusUpdateMail($admin->name, $update->task_unique_code, 'user'));

				Mail::to('task@swiftprofile.com', 'Task Mail')->send(new TaskAdminStatusUpdateMail($admin->name, $update->task_unique_code, 'admin'));


				return response(1);
			} else {
				return response('Error, Try Again later');
			}
		}
	}



	public function adminFileUpload($id)
	{

		$title = "Admin File Upload";
		$task = Task::find($id);
		return view('AdminPages.task.adminFileUpload')->with(['title' => $title, 'task' => $task]);
	}




	public function adminUploadFile(Request $request)
	{
		if ($request->ajax()) {

			$update = Task::find($request->id);
			$path = Storage::disk('s3')->put('ADMIN_TASK_FILE', $request->file('admin_task_file'));
			$path = Storage::disk('s3')->url($path);
			$update->task_admin_file = $path;
			$update->task_admin_status = 'file uploaded';
			$update->task_status = 'pending';

			if ($update->save()) {

				$admin = Admin::find($update->task_assigned_by);

				Mail::to($admin->email, $admin->name)->send(new TaskAdminFileUploadMail($admin->name, $update->task_unique_code, $path, 'user'));

				Mail::to('task@swiftprofile.com', 'Task Mail')->send(new TaskAdminFileUploadMail($admin->name, $update->task_unique_code, $path, 'admin'));


				return response()->json(1);
			} else {
				return response()->json('Error, Try Again later');
			}
		}
	}




	public function fileUpload($id, $type)
	{

		$title = "File Upload";
		$task = Task::find($id);
		return view('AdminPages.task.fileUpload')->with(['title' => $title, 'task' => $task, 'type' => $type]);
	}




	public function uploadFile(Request $request)
	{
		if ($request->ajax()) {

			$update = Task::find($request->id);
			$path = Storage::disk('s3')->put('TASK_FILE', $request->file('admin_task_file'));
			$path = Storage::disk('s3')->url($path);
			$update->task_file = $path;
			$update->task_desc = $request->desc;
			$update->task_status = 'file changed';
			$update->task_admin_status = 'pending';

			if ($update->save()) {

				$admin = Admin::find($update->task_admin_id);

				Mail::to($admin->email, $admin->name)->send(new TaskFileUploadMail($admin->name, $update->task_unique_code, $request->desc, $path, 'user'));

				Mail::to('task@swiftprofile.com', 'Task Mail')->send(new TaskFileUploadMail($admin->name, $update->task_unique_code, $request->desc, $path, 'admin'));


				return response()->json(1);
			} else {
				return response()->json('Error, Try Again later');
			}
		}
	}





	public function updateStatus(Request $request)
	{
		if ($request->ajax()) {

			$message = '';
			$admin_message = '';

			$update = Task::find($request->id);
			$admin = Admin::find($update->task_admin_id);
			if ($request->task_status == 'OK') {

				$update->task_desc = $request->task_desc;
				$update->task_status = 'OK';
				$message = 'Task: ' . $update->task_unique_code . ' assigned to you status was updated to OK.';
				$admin_message = 'Task: ' . $update->task_unique_code . ' that was assigned to ' . $admin->name . ', status was updated to OK by ' . auth()->guard('admin')->user()->name;
			} elseif ($request->task_status == 'reviewing') {

				$update->task_desc = $request->task_desc;
				$update->task_status = $request->task_status;
				$update->task_admin_status = 'review';

				$message = 'Task: ' . $update->task_unique_code . ' assigned to you status was updated to Reviewing.';
				$admin_message = 'Task: ' . $update->task_unique_code . ' that was assigned to ' . $admin->name . ', status was updated to Reviewing by ' . auth()->guard('admin')->user()->name;
			} elseif ($request->task_status == 'correction') {

				$update->task_desc = $request->task_desc;
				$update->task_status = $request->task_status;
				$update->task_admin_status = 'pending';

				$message = 'Task: ' . $update->task_unique_code . ' assigned to you status was updated to Correction.';
				$admin_message = 'Task: ' . $update->task_unique_code . ' that was assigned to ' . $admin->name . ', status was updated to Correction by ' . auth()->guard('admin')->user()->name;
			} elseif ($request->task_status == 'completed') {
				$update->task_desc = $request->task_desc;
				$update->task_status = $request->task_status;
				$update->task_admin_status = 'completed';

				$message = 'Task: ' . $update->task_unique_code . ' assigned to you status was updated to Completed.';
				$admin_message = 'Task: ' . $update->task_unique_code . ' that was assigned to ' . $admin->name . ', status was updated to Completed by ' . auth()->guard('admin')->user()->name;
			} else {
			}



			if ($update->save()) {

				$admin = Admin::find($update->task_admin_id);

				Mail::to($admin->email, $admin->name)->send(new TaskStatusMail($admin->name, $update->task_unique_code, $request->task_desc, $message, 'user'));

				Mail::to('task@swiftprofile.com', 'Task Mail')->send(new TaskStatusMail($admin->name, $update->task_unique_code, $request->task_desc, $admin_message, 'admin'));


				return response()->json(1);
			} else {
				return response()->json('Error, Try Again later');
			}
		}
	}




	public function delete(Request $request)
	{
		if ($request->ajax()) {

			$delete = Task::find($request->id);

			if ($delete->delete()) {
				return response(1);
			} else {
				return response()->json('Error, Try Again later');
			}
		}
	}
}