<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Mail;
use App\User;
use App\AwsAvatar;
use Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Aws\S3\S3Client;

class AccountController extends Controller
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


    public function update(Request $request)
    {
        $update = User::find(auth()->user()->id);

        if ($request->name != '') {
            $update->name = $request->name;
        }

        if ($request->phone_no != '') {
            $update->phone_no = $request->phone_no;
        }

        if ($request->country_name != '') {
            $update->country_name = $request->country_name;
        }


        if ($request->other_names != '') {
            $update->other_names = $request->other_names;
        }


        if ($request->city != '') {
            $update->city = $request->city;
        }


        if ($request->bio != '') {
            $update->bio = $request->bio;
        }

        if ($request->portfolio != '') {
            $update->portfolio = $request->portfolio;
        }

        if ($request->linkedin != '') {
            $update->linkedin = $request->linkedin;
        }

        if ($request->twitter != '') {
            $update->twitter = $request->twitter;
        }

        if ($request->instagram != '') {
            $update->instagram = $request->instagram;
        }

        if ($update->save()) {
            return response()->json(['success' => true, 'message' => 'Updated Successfully'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
        }

        //return response()->json();
    }





    public function avatars()
    {
        $icons = AwsAvatar::where('url', '!=', auth()->user()->icon)->select('url')->get();
        return response()->json(['success' => true, 'data' => $icons], 200);
    }




    public function avatarChange(Request $request)
    {

        $update = User::find(auth()->user()->id);
        if ($request->url == '') {
            return response()->json(['success' => false, 'message' => 'Url is required'], 400);
        } else {

            $get_avatar = AwsAvatar::where('url', auth()->user()->icon)->count();
            if ($get_avatar == 0) {
                //Delete from aws
                $delete_path = str_replace('https://spbrintvideos.s3.eu-west-1.amazonaws.com/', '', auth()->user()->icon);
                //return response()->json($delete_path);
                Storage::disk('s3')->delete($delete_path);

            }

            $update->icon = $request->url;
            $save = $update->save();

            if ($save) {

                return response()->json(['success' => true, 'message' => 'Updated Successfully'], 200);
            } else {

                return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
            }

        }

        // return response()->json('okay');
    }



    public function uploadPicture(Request $request)
    {

        $request->validate([
            'file' => 'required|max:2048', // Validate file type and size
            //'file' => 'required|max:10240',
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        $originalName = $file->getClientOriginalName();
        $fileNameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);

        $newFileName = auth()->user()->name . '_' . auth()->user()->id . '.' . $extension;


        if ($extension === 'jpg' || $extension === 'jpeg' || $extension === 'png') {

            $get_avatar = AwsAvatar::where('url', auth()->user()->icon)->count();
            if ($get_avatar == 0) {
                //Delete from aws
                $delete_path = str_replace('https://spbrintvideos.s3.eu-west-1.amazonaws.com/', '', auth()->user()->icon);
                //return response()->json($delete_path);
                Storage::disk('s3')->delete($delete_path);

            }
            //$path = Storage::disk('s3')->put('SP_PROFILE_PICS', $request->file('file'));
            $path = Storage::disk('s3')->putFileAs('SP_PROFILE_PICS', $request->file('file'), str_replace(' ', '', $newFileName));
            $path = Storage::disk('s3')->url($path);

            $update = User::find(auth()->user()->id);

            $update->icon = $path;
            $save = $update->save();



            if ($save) {

                return response()->json(['success' => true, 'message' => 'Uploaded Successfully'], 200);
            } else {

                return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'This app only supports jpeg,png,jpg'], 400);
        }



        //return response()->json('okay');
    }




    public function changePassword(Request $request)
    {

        if ($request->old_password == '') {
            return response()->json(['success' => false, 'message' => 'Old password field is required'], 400);
        }

        if ($request->new_password == '') {
            return response()->json(['success' => false, 'message' => 'New password field is required'], 400);
        }


        if ($request->confirm_password == '') {
            return response()->json(['success' => false, 'message' => 'Confirm password field is required'], 400);
        }

        if ($request->confirm_password != $request->new_password) {
            return response()->json(['success' => false, 'message' => 'Password not match!'], 400);
        }

        if (Auth::validate(['email' => auth()->user()->email, 'password' => $request->old_password])) {

            $update = User::find(auth()->user()->id);
            $update->password = bcrypt($request->new_password);
            $save = $update->save();
            if ($save) {

                return response()->json(['success' => true, 'message' => 'Changed Successfully'], 200);
            } else {

                return response()->json(['success' => false, 'message' => 'Error, try again'], 400);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Incorrect Old Password'], 400);
        }



        //return response()->json('oaky');

    }








    ///
}