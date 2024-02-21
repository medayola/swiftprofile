<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Storage;
use DB;
use Mail;
use App\Resume;

class ResumeController extends Controller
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



    public function uploadResume(Request $request)
    {

        $request->validate([
            //'file' => 'required|max:2048', // Validate file type and size
            'file' => 'required|max:10240',
        ]);

        $get_resumes = Resume::where('user_id', auth()->user()->id)->count();

        if ($get_resumes == 6) {

            return response()->json(['success' => false, 'message' => 'You cannot upload more than 6 resumes'], 400);
        }

        $new_resume_count = $get_resumes + 1;

        $file = $request->file('file');

        $extension = $file->getClientOriginalExtension();
        $originalName = $file->getClientOriginalName();
        $fileNameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);

        $newFileName = 'Resume ' . $new_resume_count;
        $newFileNameServer = auth()->user()->name . '_' . auth()->user()->id . 'Resume_' . $new_resume_count . '.' . $extension;

        $fileSizeInBytes = $file->getSize();
        $fileSizeInMB = $fileSizeInBytes / 1048576; // Convert bytes to megabytes

        // Round to 2 decimal places
        $fileSizeInMB = round($fileSizeInMB, 2);
        //return response()->json($fileSizeInMB);

        if ($extension === 'pdf' || $extension === 'docx' || $extension === 'doc' || $extension === 'txt') {

            $path = Storage::disk('s3')->putFileAs('SP_USER_APP_UPLOADED_RESUMES', $request->file('file'), str_replace(' ', '', $newFileNameServer));
            $path = Storage::disk('s3')->url($path);

            $create = new Resume;
            $create->user_id = auth()->user()->id;
            $create->file_name = $newFileName;
            $create->url = $path;
            if ($fileSizeInMB < 1) {
                $create->file_size = $fileSizeInMB . 'KB';
            } else {
                $create->file_size = $fileSizeInMB . 'MB';
            }

            $create->upload_user_type = 'user';
            $create->file_type = $extension;
            $create->feedback = '';
            $create->rate = '';
            $create->status = 1;
            $create->deleteable = 1;

            if ($create->save()) {

                return response()->json(['success' => true, 'message' => 'Uploaded Successfully'], 200);
            } else {

                return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
            }


        } else {
            return response()->json(['success' => false, 'message' => 'This app only supports pdf,docx,doc,txt'], 400);
        }

    }




    public function listuploadedResume()
    {

        $list = Resume::where('user_id', auth()->user()->id)->where('upload_user_type', 'user')->where('status', 1)->select('id', 'file_name', 'url', 'file_size', 'file_type', 'deleteable', 'created_at')->get();

        return response()->json(['success' => true, 'data' => $list], 200);
    }




    public function listdownloadableResume()
    {

        $list = Resume::where('user_id', auth()->user()->id)->where('upload_user_type', 'admin')->where('status', 1)->select('id', 'file_name', 'url', 'file_size', 'file_type', 'feedback', 'rate', 'deleteable', 'created_at')->get();

        return response()->json(['success' => true, 'data' => $list], 200);
    }



    public function feedbackUpdate(Request $request)
    {

        if ($request->resume_id == '') {
            return response()->json(['success' => false, 'message' => 'resume_id field is reqiured'], 400);
        }

        $update = Resume::find($request->resume_id);

        if ($request->feedback != '') {
            $update->feedback = $request->feedback;
        }

        if ($request->rate != '') {
            $update->rate = $request->rate;
        }

        if ($update->save()) {

            return response()->json(['success' => true, 'message' => 'Upated Successfully'], 200);
        } else {

            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }

    }



    public function deleteUploadedResume(Request $request)
    {
        if ($request->resume_id == '') {
            return response()->json(['success' => false, 'message' => 'resume_id field is reqiured'], 400);
        }

        $delete = Resume::find($request->resume_id);

        if ($delete->deleteable == 0) {
            return response()->json(['success' => false, 'message' => 'You cannot delete this resume'], 400);
        }

        if ($delete->delete()) {

            return response()->json(['success' => true, 'message' => 'Deleted Successfully'], 200);
        } else {

            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }

        // return response()->json('okay');
    }



    //
}