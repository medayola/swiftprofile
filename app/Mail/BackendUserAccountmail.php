<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class BackendUserAccountmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$email,$user_type,$password,$type)
    {
        $this->name = $name;
        $this->email = $email;
        $this->user_type = $user_type;
        $this->password = $password;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
         return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Backend User Account Mail')->markdown('backenduseraccountmail')->with(['name'=>$this->name,'email' => $this->email, 'user_type' => $this->user_type, 'password' => $this->password, 'type' => $this->type]);
    }
}
