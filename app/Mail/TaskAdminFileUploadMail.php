<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TaskAdminFileUploadMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$code,$path,$type)
    {
        $this->name = $name;
        $this->code = $code;
        $this->type = $type;
        $this->path = $path;
        

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Task Admin File Upload | '.$this->code)->markdown('taskadminfileuploadmail')->with(['name' => $this->name, 'code' => $this->code, 'path' => $this->path, 'type' => $this->type]);
    }
}
