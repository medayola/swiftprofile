@component('mail::message')
# Hello {{auth()->user()->name}}

@if($reg_method == 'reg_page' AND $sent_num == 'first')

Thank you for signing up with swiftprofile! We hope you enjoy your time with us. Kindly click on the link below to verify your account.<br>

@component('mail::button', ['url' => 'https://swiftprofile.com/user/verification/'.$verification_code.'/'.$id])
Verify
@endcomponent

Or

Click here: https://swiftprofile.com/user/verification/{{$verification_code}}/{{$id}}


@elseif($reg_method == 'reg_page' AND $sent_num == 'more')

Please you have not verified your account, kindly take this moment to click on the link below. 

@component('mail::button', ['url' => 'https://swiftprofile.com/user/verification/'.$verification_code.'/'.$id])
Verify
@endcomponent

Or

Click here: https://swiftprofile.com/user/verification/{{$verification_code}}/{{$id}}




@else



@endif

<br/>
Best Regards,<br>
Olly from SwiftProfile. 
@endcomponent
