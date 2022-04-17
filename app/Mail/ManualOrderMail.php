<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\OrderDetails;
use DB;
use App\PaymentSystem;

class ManualOrderMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$total_amount, $amount,$order_id,$country_name,$type)
    {
         $this->name = $name;
        $this->total_amount = $total_amount;
        $this->amount = $amount;
        $this->order_id = $order_id;
        $this->type = $type;
        $this->country_name = $country_name;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

         $order_details = OrderDetails::join('packages', 'packages.package_id','=','order_details.detail_p_id')->join('category','category.category_id','=', 'packages.p_cat_id')->where('detail_order_id', $this->order_id)->get();
           $systems = PaymentSystem::where('abbr',$this->country_name)->get();

    foreach ($systems as $sys) {
        
        $symbol = $sys->payment_symbol;
        $code = $sys->payment_code;
        $rate = $sys->rate;

    }

        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Manual Order Mail')->markdown('manualordermail')->with(['total_amount'=>$this->total_amount,'name' => $this->name, 'type' => $this->type, 'order_id' => $this->order_id, 'amount' => $this->amount, 'order_details'=>$order_details,'symbol'=> $symbol,'code'=>$code,'rate'=>$rate]);
    }
}
