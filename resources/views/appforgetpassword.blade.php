@component('mail::message')
#Hello {{$name}}

We have received a request to reset your password for your SwiftProfile account. To ensure the security of your account,
please use the following OTP to complete the password reset process:

One-Time Password (OTP): {{$otp}}

Please note that this OTP is valid for 5 minutes. Do not share this OTP with anyone, as it is for your account security.

If you did not request this password reset, please ignore this email. Your account remains secure.

If you have any questions or need further assistance, please contact our support team at support@swiftprofile.com or +44
73 7723 2501.

Thank you for choosing SwiftProfile Limited.

<br />
Best Regards,<br>
Olly from SwiftProfile.
@endcomponent