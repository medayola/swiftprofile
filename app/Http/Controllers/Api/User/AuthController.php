<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterAuthRequest;
use Illuminate\Support\Carbon;
use DB;
use App\User;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\PaymentSystem;
use Mail;
use App\Mail\UserWelcomeMail;
use App\Mail\AppAccountVerificationMail;
use App\Mail\AppForgetPassword;
use App\Otp;

class AuthController extends Controller
{

    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        # By default we are using here auth:api middleware
        $this->middleware('auth:api', ['except' => ['login', 'register', 'getcountries', 'accountActivation', 'passwordresetrequest', 'verifyForgetpasswordotp', 'forgetPassword', 'changeEmailAddress']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */

    public $loginAfterSignUp = true;

    public function register(Request $request)
    {

        $total_count = count(User::all());

        if (strlen($total_count) == 1) {
            $total_count_new = '000' . $total_count;
        } elseif (strlen($total_count) == 2) {
            $total_count_new = '00' . $total_count;
        } elseif (strlen($total_count) == 3) {
            $total_count_new = '0' . $total_count;
        } else {
            $total_count_new = $total_count;
        }



        $check_email = count(User::where('email', $request->email)->get());
        $check_phone = count(User::where('phone_no', $request->email)->get());


        if ($request->name == '') {
            return response()->json(['success' => false, 'message' => 'Name field is required!'], 400);
        } else if ($request->email == '') {
            return response()->json(['success' => false, 'message' => 'Email field is required!'], 400);
        } else if ($request->phone_no == '') {
            return response()->json(['success' => false, 'message' => 'Phone Number field is required!'], 400);
        } else if ($request->country_name == '') {
            return response()->json(['success' => false, 'message' => 'Country field is required!'], 400);
        } else if ($request->password == '') {
            return response()->json(['success' => false, 'message' => 'Password field is required!'], 400);
        } else if ($request->password_again == '') {
            return response()->json(['success' => false, 'message' => 'Password Again field is required!'], 400);
        } else if ($request->password != $request->password_again) {
            return response()->json(['success' => false, 'message' => 'Password do not match !'], 400);
        } else if ($check_email > 0) {
            return response()->json(['success' => false, 'message' => 'Email has been taken !'], 400);
        } else if ($check_phone > 0) {
            return response()->json(['success' => false, 'message' => 'Phone Number has been taken !'], 400);
        } else if (strpos($request->name, '.') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use the sign .'], 400);
        } else if (strpos($request->name, 'http') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use http in your name'], 400);
        } else if (strpos($request->name, 'https') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use https in your name'], 400);
        } else if (strpos($request->name, '@') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use @ in your name'], 400);
        } else if (strpos($request->name, '.ru') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use .ru in your name'], 400);
        } else if (strpos($request->email, '.ru') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use .ru in your email'], 400);
        } else if (strpos($request->email, 'http') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use http in your email'], 400);
        } else if (strpos($request->phone_no, 'http') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use http in your phone'], 400);
        } else if (strpos($request->phone_no, '.') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use . in your phone'], 400);
        } else if (strpos($request->country_name, '.') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use . in your country'], 400);
        } else if (strpos($request->country_name, 'http') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use http in your country'], 400);
        } else if (strpos($request->referred_by, '.') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use . in your referred_by'], 400);
        } else if (strpos($request->referred_by, 'http') !== false) {
            return response()->json(['success' => false, 'message' => 'You cannot use http in your referred_by'], 400);
        } else if ($request->phone_no != true) {
            return response()->json(['success' => false, 'message' => 'Phone number must be integer !'], 400);
        } else {

            $new = new User;
            $new->name = $request->name;
            $new->email = $request->email;
            $new->icon = 'https://spbrintvideos.s3.eu-west-1.amazonaws.com/Avatars/noimage.jpg';
            $new->phone_no = $request->phone_no;
            $new->country_name = $request->country_name;
            $new->password = bcrypt($request->password);
            $new->account_status = 'inactive';
            $new->wallet = 0;
            $new->referral_link = '';
            if ($request->referred_by == '') {
                $new->referred_by = '';
            } else {

                $new->referred_by = $request->referred_by;
            }

            $new->verification_code = md5($request->email);
            $new->sent_number = 0;
            if ($new->save()) {

                $referral = 'SR' . '' . $new->id . '' . $total_count_new;
                $update = User::find($new->id);
                $update->referral_link = $referral;
                $update->save();

                //Otp and welcome mail


                //Create Password Reset Token

                DB::table('user_otp')->insert([
                    'email' => $request->email,
                    'otp' => mt_rand(100000, 999999),
                    'expiry_time' => date('Y-m-d H:i:s', strtotime(' +5 minutes ')),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);

                //Get the token just created above
                $tokenData = DB::table('user_otp')
                    ->where('email', $request->email)->orderBy('id', 'DESC')->first();
                $user2 = DB::table('users')->where('email', '=', $request->email)
                    ->first();

                Mail::to($user2->email, $user2->name)->send(new AppAccountVerificationMail($user2->name, $tokenData->otp));

                //

                if ($this->loginAfterSignUp) {
                    return $this->login($request);
                }

                return response()->json([
                    'success' => true,
                    'data' => $new
                ], 200);
            } else {

                return response()->json(['success' => false, 'message' => 'Error, Try again later'], 400);
            }
        }
    }




    public function login(Request $request)
    {

        $input = $request->only('email', 'password');
        $jwt_token = null;

        if (!$jwt_token = JWTAuth::attempt($input)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Email or Password',
            ], 401);
        }


        $user = User::where('email', $request->email)->get()->first();

        return response()->json([
            'success' => true,
            'account_status' => strtoupper($user->account_status),
            'token' => $jwt_token,
            'token_type' => 'Bearer',
        ]);

        // 
    }




    // public function logout(Request $request)
    // {
    //     $this->validate($request, [
    //         'token' => 'required'
    //     ]);

    //     try {
    //         JWTAuth::invalidate($request->token);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'User logged out successfully'
    //         ]);
    //     } catch (JWTException $exception) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Sorry, the user cannot be logged out'
    //         ], 500);
    //     }
    // }



    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout(); # This is just logout function that will destroy access token of current user

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */



    public function getAuthUser()
    {
        $user = auth()->user();
        return response()->json(['user' => $user]);
    }







    public function getcountries()
    {

        $countries = PaymentSystem::select('country_name', 'abbr')->get();

        if ($countries) {
            return response()->json(['success' => true, 'message' => $countries], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Not Found'], 404);
        }
    }




    public function sendverificationcode(Request $request)
    {
        $this->validate($request, [
            'token' => 'required'
        ]);

        $user = JWTAuth::authenticate($request->token);

        DB::table('user_otp')->insert([
            'email' => $user->email,
            'otp' => mt_rand(100000, 999999),
            'expiry_time' => date('Y-m-d H:i:s', strtotime(' +5 minutes ')),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        //Get the token just created above
        $tokenData = DB::table('user_otp')
            ->where('email', $user->email)->orderBy('id', 'DESC')->first();
        $user2 = DB::table('users')->where('email', '=', $request->email)
            ->first();

        if ($user->account_status == 'inactive' and $user->sent_number == 0) {

            Mail::to($user->email, $user->name)->send(new AppAccountVerificationMail($user->name, $tokenData->otp));

            //     //Mail::to($user->email, $user->email)->send(new UserWelcomeMail($user->email, $user->id, $user->verification_code, 'reg_page', 'first'));

            $user = User::find($user->id);
            $user->sent_number = 1;
            $user->save();
        } else if ($user->account_status == 'inactive' and $user->sent_number > 0) {

            Mail::to($user->email, $user->name)->send(new AppAccountVerificationMail($user->name, $tokenData->otp));

            //     //Mail::to($user->email, $user->email)->send(new UserWelcomeMail($user->email, $user->id, $user->verification_code, 'reg_page', 'more'));
        } else {

            Mail::to($user->email, $user->name)->send(new AppAccountVerificationMail($user->name, $tokenData->otp));
        }

        return response()->json(['success' => true], 200);
    }






    public function accountActivation(Request $request)
    {

        if ($request->email == '') {
            return response()->json(['success' => false, 'message' => 'Email field is required!'], 400);
        } else {

            $check_email = count(User::where('email', $request->email)->get());

            if ($check_email) {

                if ($request->otp == '') {
                    return response()->json(['success' => false, 'message' => 'Otp field is required!'], 400);
                } else {
                    $tokenData = DB::table('user_otp')
                        ->where('email', $request->email)->where('otp', $request->otp)->orderBy('id', 'DESC')->first();

                    if ($tokenData) {

                        if ($tokenData->expiry_time > date('Y-m-d H:i:s')) {

                            ///

                            User::where('email', $request->email)->update(['account_status' => 'active']);
                            DB::table('user_otp')
                                ->where('email', $request->email)->delete();

                            return response()->json(['success' => true]);
                            ///


                        } else {
                            return response()->json(['success' => false, 'message' => 'Expired Code!'], 400);
                        }
                    } else {
                        return response()->json(['success' => false, 'message' => 'Invalid Code!'], 400);
                    }
                }
            } else {
                return response()->json(['success' => false, 'message' => 'User Not Found!'], 400);
            }
        }
    }




    public function passwordresetrequest(Request $request)
    {
        if ($request->email == '') {
            return response()->json(['success' => false, 'message' => 'Email field is required!'], 400);
        } else {

            $user = DB::table('users')->where('email', '=', $request->email)
                ->get();

            if (count($user) < 1) {
                return response()->json(['success' => false, 'message' => 'User does not exist'], 400);
            } else {

                //Create Password Reset Token

                DB::table('user_otp')->insert([
                    'email' => $request->email,
                    'otp' => mt_rand(100000, 999999),
                    'expiry_time' => date('Y-m-d H:i:s', strtotime(' +5 minutes ')),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);

                //Get the token just created above
                $tokenData = DB::table('user_otp')
                    ->where('email', $request->email)->orderBy('id', 'DESC')->first();
                $user2 = DB::table('users')->where('email', '=', $request->email)
                    ->first();

                Mail::to($user2->email, $user2->name)->send(new AppForgetPassword($user2->name, $tokenData->otp));


                return response()->json(['success' => true], 200);
            }
        }
    }





    public function verifyForgetpasswordotp(Request $request)
    {

        if ($request->email == '') {
            return response()->json(['success' => false, 'message' => 'Email field is required!'], 400);
        } else {

            $check_email = count(User::where('email', $request->email)->get());

            if ($check_email) {

                if ($request->otp == '') {
                    return response()->json(['success' => false, 'message' => 'Otp field is required!'], 400);
                } else {
                    $tokenData = DB::table('user_otp')
                        ->where('email', $request->email)->where('otp', $request->otp)->orderBy('id', 'DESC')->first();

                    if ($tokenData) {

                        if ($tokenData->expiry_time > date('Y-m-d H:i:s')) {

                            ///
                            return response()->json(['success' => true]);
                            ///


                        } else {
                            return response()->json(['success' => false, 'message' => 'Expired Code!'], 400);
                        }
                    } else {
                        return response()->json(['success' => false, 'message' => 'Invalid Code!'], 400);
                    }
                }
            } else {
                return response()->json(['success' => false, 'message' => 'User Not Found!'], 400);
            }
        }
    }




    public function forgetPassword(Request $request)
    {

        if ($request->email == '') {
            return response()->json(['success' => false, 'message' => 'Email field is required!'], 400);
        } else {

            $check_email = count(User::where('email', $request->email)->get());

            if ($check_email) {

                if ($request->otp == '') {
                    return response()->json(['success' => false, 'message' => 'Otp field is required!'], 400);
                } else {
                    $tokenData = DB::table('user_otp')
                        ->where('email', $request->email)->where('otp', $request->otp)->orderBy('id', 'DESC')->first();

                    if ($tokenData) {

                        if ($tokenData->expiry_time > date('Y-m-d H:i:s')) {

                            if ($request->password == '') {
                                return response()->json(['success' => false, 'message' => 'Password field is required!'], 400);
                            } else if ($request->password_again == '') {
                                return response()->json(['success' => false, 'message' => 'Password Again field is required!'], 400);
                            } else if ($request->password != $request->password_again) {
                                return response()->json(['success' => false, 'message' => 'Password do not match !'], 400);
                            } else {

                                ///
                                User::where('email', $request->email)->update(['password' => bcrypt($request->password)]);
                                DB::table('user_otp')
                                    ->where('email', $request->email)->delete();
                                return response()->json(['success' => true]);
                                ///

                            }
                        } else {
                            return response()->json(['success' => false, 'message' => 'Expired Code!'], 400);
                        }
                    } else {
                        return response()->json(['success' => false, 'message' => 'Invalid Code!'], 400);
                    }
                }
            } else {
                return response()->json(['success' => false, 'message' => 'User Not Found!'], 400);
            }
        }
    }





    public function changeEmailAddress(Request $request)
    {

        if ($request->email == '') {
            return response()->json(['success' => false, 'message' => 'Email field is required!'], 400);
        } else {

            $check_email = count(User::where('email', $request->email)->get());
            $check_email2 = count(User::where('email', $request->new_email)->get());

            if ($check_email) {
                if ($request->new_email == '') {
                    return response()->json(['success' => false, 'message' => 'New Email field is required!'], 400);
                } elseif ($request->new_email == $request->email) {
                    return response()->json(['success' => false, 'message' => 'New Email is the same has old email!'], 400);
                } elseif ($check_email2) {
                    return response()->json(['success' => false, 'message' => 'New Email has been taken !'], 400);
                } else {

                    User::where('email', $request->email)->update(['email' => $request->new_email, 'account_status' => 'inactive']);

                    //Create Password Reset Token

                    DB::table('user_otp')->insert([
                        'email' => $request->new_email,
                        'otp' => mt_rand(100000, 999999),
                        'expiry_time' => date('Y-m-d H:i:s', strtotime(' +5 minutes ')),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ]);

                    //Get the token just created above
                    $tokenData = DB::table('user_otp')
                        ->where('email', $request->new_email)->orderBy('id', 'DESC')->first();
                    $user2 = DB::table('users')->where('email', '=', $request->new_email)
                        ->first();

                    Mail::to($user2->email, $user2->name)->send(new AppAccountVerificationMail($user2->name, $tokenData->otp));
                    return response()->json(['success' => true], 200);
                }
            } else {
                return response()->json(['success' => false, 'message' => 'User Not Found!'], 400);
            }
        }
    }

    ///
}