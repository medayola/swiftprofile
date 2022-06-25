<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class FacilitatorCohortAssignMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$p_name,$batch_name,$starting_date,$type)
    {
         $this->name = $name;
        $this->p_name = $p_name;
        $this->batch_name = $batch_name;
        $this->starting_date = $starting_date;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Cohort Assign Mail | '.$this->p_name.' '.$this->batch_name)->markdown('facilitatorcohortassignmail')->with(['name'=>$this->name,'p_name' => $this->p_name, 'batch_name' => $this->batch_name, 'type' => $this->type, 'starting_date' => $this->starting_date]);
    }
}
