@component('mail::message')

@if($type == 'user')
#Hello {{$name}},

You have been granted a discount code of {{$per}} percent.

Please be advised that this code is not reusable (i.e., can only be used once). See below for your placement coupon code:

<b style="color: #0828B9;">{{$code}}</b>

We look forward to working with you on your career growth.
@else

#Hi Admin,

Placement Coupon code of {{$per}} percent was sent to {{$name}} by {{auth()->guard('admin')->user()->name}}.

@endif

<br/>
Best Regards,<br>
Olly from SwiftProfile. 
@endcomponent
