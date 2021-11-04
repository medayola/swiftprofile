<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class UserWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    
      public function __construct($email,$id,$verification_code,$reg_method, $sent_num)
    {
        $this->email = $email;
        $this->id = $id;
        $this->verification_code = $verification_code;
        $this->reg_method = $reg_method;
        $this->sent_num = $sent_num;
        
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
         return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('User Verification Mail')->markdown('userwelcomemail')->with(['email'=>$this->email,'id' => $this->id, 'verification_code' => $this->verification_code, 'reg_method' => $this->reg_method ,'sent_num' => $this->sent_num]);
    }
}
