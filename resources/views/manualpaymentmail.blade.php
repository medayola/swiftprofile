@component('mail::message')

@if($type == 'user')
# Hello <?php $string = $name; $pieces = explode(' ', $string); $last_word = array_pop($pieces); echo $last_word;?>

Manual {{$payment_type}} of {{$symbol}}{{$amount}} was made on your Order: {{$order_id}}.


@else
#Hello Admin

Manual {{$payment_type}} of {{$symbol}}{{$amount}} was made on {{$name}} Order: {{$order_id}} by {{auth()->guard('admin')->user()->name}}.

@endif
<br/>
Best Regards,<br>
Olly from SwiftProfile. 
@endcomponent
