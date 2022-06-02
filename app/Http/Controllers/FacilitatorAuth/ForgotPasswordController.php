<?php

namespace App\Http\Controllers\FacilitatorAuth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Password;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('guest');
    // }


    protected function guard(){

      return auth()->guard('facilitator');

}

 protected function broker(){

        return Password::broker('facilitator');
    }


    public function showLinkRequestForm(){

    return view('FacilitatorAuth.passwords.email');
  }
}
