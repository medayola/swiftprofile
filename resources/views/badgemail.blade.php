@component('mail::message')

@if($type == 'user')
#Hello {{$name}},

{{$p_name}} - {{$batch_name}} Certificate was uploaded on your dashboard.

Click on the link below to view your Certificates and Badges.

@component('mail::button', ['url' => 'https://swiftprofile.com/user/brint/badges'])
Login
@endcomponent


<i>if you have trouble clicking the button, kindly click here: https://swiftprofile.com/user/brint/badges</i>



@else

#Hello Admin,

{{auth()->guard('admin')->user()->name}} uploaded {{$p_name}} - {{$batch_name}} Certificate on {{$name}}`s Dashboard


@endif
<br/>
Best Regards,<br>
Olly from SwiftProfile. 
@endcomponent
