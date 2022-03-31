@component('mail::message')

@if($type == 'user')
#Hello {{$name}},

Backend user Account was created for you, below is your login details and login url.

Email Address: {{$email}}


Password: {{$password}}

@component('mail::button', ['url' => 'https://swiftprofile.com/admin/login'])
Login
@endcomponent


<i>if you have trouble clicking the button, kindly click here: https://swiftprofile.com/admin/login</i>


@else

#Hello Admin,

{{$user_type}} Account was created for {{$name}}.

@endif
<br/>
Best Regards,<br>
CTO from SwiftProfile.
@endcomponent