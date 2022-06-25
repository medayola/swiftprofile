<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class CohortPaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$p_name,$batch_name,$amount,$currency,$status,$type)
    {
          $this->name = $name;
        $this->p_name = $p_name;
        $this->batch_name = $batch_name;
        $this->amount = $amount;
        $this->type = $type;
        $this->currency = $currency;
        $this->status = $status;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Cohort Assign Mail | '.$this->p_name.' '.$this->batch_name)->markdown('cohortpaymentmail')->with(['name'=>$this->name,'p_name' => $this->p_name, 'batch_name' => $this->batch_name, 'type' => $this->type, 'amount' => $this->amount, 'currency' => $this->currency, 'status' => $this->status]);
    }
}
