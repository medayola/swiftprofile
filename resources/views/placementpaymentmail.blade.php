@component('mail::message')
@if($user_type == 'user')
# Hi {{$name}},

@if($payment_type == 'FPP')

Your payment of £{{number_format($amount)}} on Placement: {{$code}} was successful.

Click on the link below to choose your preferred packages.

@component('mail::button', ['url' => 'https://swiftprofile.com/user/placement/details/'.$code])Link
@endcomponent


<i>if you have trouble clicking the button, kindly click here: https://swiftprofile.com/user/placement/details/{{$code}}</i>

<b>Note:</b> you can only choose two(2) packages.

@else

Your {{$payment_type}} of £{{number_format($amount)}} on Placement: {{$code}} was successful.

@endif


@else
#Hi Admin,
@if($payment_type == 'FPP')

{{$name}} first payment of £{{number_format($amount)}} on Placement: {{$code}} was successful.

@else


{{$name}} {{$payment_type}} of £{{number_format($amount)}} on Placement: {{$code}} was successful.

@endif

@endif

Thank You,<br>
Olly from SwiftProfile.
@endcomponent
