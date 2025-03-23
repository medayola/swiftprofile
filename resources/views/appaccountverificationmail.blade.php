@component('mail::message')
#Hello {{$name}}

Thank you for creating an account with SwiftProfile. To verify your account, please enter the following OTP code:

OTP Code: {{$otp}}

This OTP is valid for 5 minutes. Do not share this code with anyone for security reasons. If you did not request this
OTP, please ignore this message.

Thank you for choosing SwiftProfile Limited.


<br />
Best Regards,<br>
Olly from SwiftProfile.
@endcomponent