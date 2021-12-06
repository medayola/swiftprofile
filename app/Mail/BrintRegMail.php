<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\BrintReg;
use App\Calender;
use App\CalenderTime;
use DB;
use App\Orders;
use App\User;
use App\Category;
use App\Packages;

class BrintRegMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user_id,$package_id,$category_id,$order_id,$calender_id,$time_id,$type)
    {
        $this->user_id = $user_id;
        $this->package_id = $package_id;
        $this->category_id = $category_id;
        $this->order_id = $order_id;
        $this->calender_id = $calender_id;
        $this->time_id = $time_id;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $calender = Calender::find($this->calender_id);
        $time = CalenderTime::find($this->time_id);
        $user = User::find($this->user_id);
        $package = Packages::find($this->package_id);
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject($package->p_name.' Setup')->markdown('brintregmail')->with(['calender'=>$calender,'time' => $time, 'user' => $user, 'package' => $package, 'type' => $this->type]);
    }
}
