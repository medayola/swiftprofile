@component('mail::message')
#Hello {{$name}},

Your placement request has been approved, you can now proceed by paying 20% of of your first payment.

Total Amount: £1,800

@component('mail::button', ['url' => 'https://swiftprofile.com/user/placement/payment/'.$code])
Payment Link
@endcomponent


<i>if you have trouble clicking the button, kindly click here: https://swiftprofile.com/user/placement/payment/{{$code}}</i>



Best Regards,<br>
Olly from SwiftProfile. 
@endcomponent