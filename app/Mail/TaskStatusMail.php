<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TaskStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$code,$desc,$msg,$type)
    {
        $this->name = $name;
        $this->code = $code;
        $this->type = $type;
        $this->msg = $msg;
        $this->desc = $desc;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Task Status | '.$this->code)->markdown('taskstatusmail')->with(['name' => $this->name, 'code' => $this->code, 'msg' => $this->msg, 'type' => $this->type, 'desc' => $this->desc]);
    }
}
