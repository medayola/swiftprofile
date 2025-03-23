@component('mail::message')
#Hello {{$name}},

@if($status == 'balance')
I hope this email finds you well. Just a reminder that, {{$currency}}{{number_format($amount)}} outstanding payment for {{$p_name}} {{$batch_name}} has been added as previously agreed upon.
@elseif($status == 'full')
This is to notify you that a payment of {{$currency}}{{number_format($amount)}} in respect of the {{$p_name}} {{$batch_name}} you facilitated.
@else
Hope you’re doing well? 
This is to inform you that we have made a part payment {{$currency}}{{number_format($amount)}} for {{$p_name}} {{$batch_name}}.
Grateful for your support.
@endif



<br/>
Best Regards,<br>
CTO from SwiftProfile.
@endcomponent