<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TaskMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$code,$category_name,$p_name,$deadline,$desc,$type)
    {
         $this->name = $name;
        $this->category_name = $category_name;
        $this->p_name = $p_name;
        $this->deadline = $deadline;
        $this->desc = $desc;
        $this->type = $type;
        $this->code = $code;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
         return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Task Mail | '.$this->code)->markdown('taskmail')->with(['name'=>$this->name,'category_name' => $this->category_name, 'p_name' => $this->p_name, 'deadline' => $this->deadline ,'desc' => $this->desc, 'type' => $this->type, 'code' => $this->code]);
    }
}
