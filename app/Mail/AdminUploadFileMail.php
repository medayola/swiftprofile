<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AdminUploadFileMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
      public function __construct($name,$order_id,$category_name)
    {
        $this->name = $name;
        $this->order_id = $order_id;
        $this->category_name = $category_name;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('File upload Mail')->markdown('adminuploadfilemail')->with(['name' => $this->name, 'order_id' => $this->order_id, 'category_name' => $this->category_name]);
    }
}
