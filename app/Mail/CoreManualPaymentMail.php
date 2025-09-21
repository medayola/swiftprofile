<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\User;

class CoreManualPaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$course,$user_id,$type)
    {
         $this->name = $name;
        $this->course = $course;
        $this->user_id = $user_id;
        $this->type = $type;
        
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $user = User::find($this->user_id);

         if ($this->type == 'user') {
                $sbj = "SwiftProfile Payment Request Auto-Reply";
            }else{
                $sbj = "Payment request by ".$user->name." for ".$this->course;
            }   
        
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject($sbj)->markdown('coremanualpaymentmail')->with(['name'=>$this->name,'course' => $this->course, 'type' => $this->type, 'user' => $user]);
    }
}
