@component('mail::message')
#Hello!

You are receiving this email because we received a password reset request for your account.

@component('mail::button', ['url' => 'https://swiftprofile.com/password/reset/'.$token])
Reset Password
@endcomponent

If you did not request a password reset, no further action is required.

Regards,<br />
SwiftProfile

<hr />

If you’re having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser:
https://swiftprofile.com/password/reset/{{$token}}
@endcomponent