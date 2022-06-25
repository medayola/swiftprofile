@component('mail::message')

@if($type == 'user')
#Hello {{$name}},

Welcome on board/ Glad to have you here,
Backend Account has been created for you, below is your login details and login url.

Email Address: {{$email}}


Password: {{$password}}

@component('mail::button', ['url' => 'https://swiftprofile.com/facilitator/login'])
Login
@endcomponent


<i>if you have trouble clicking the button, kindly click here: https://swiftprofile.com/facilitator/login</i>


@else

#Hello Admin,

Facilitator Account was created for {{$name}}.

@endif
<br/>
Best Regards,<br>
CTO from SwiftProfile.
@endcomponent