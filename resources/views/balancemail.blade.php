@component('mail::message')

@if($type == 'user')
#Hello {{$name}},

Your {{$symbol}}{{number_format($amount)}} balance payment on Order {{$order_id}} was successful.



@else

#Hello Admin,

Balance payment of {{$symbol}}{{number_format($amount)}} was made by {{$name}} on Order {{$order_id}}



@endif
<br/>
Thanks && Regards,<br>
SwiftProfile Team. 
@endcomponent
