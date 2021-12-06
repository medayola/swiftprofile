@component('mail::message')

#Dear {{$name}},

@if($status == 'in progress')
Your order with ID {{$order_id}} is now "<b>in progress</b>".<br/>
You do not need to perform any action at this time.

Our representative will reach out to you if we require further information from you. 

@elseif($status == 'completed')

Your order with ID {{$order_id}} has been "<b>completed</b>".<br/>
Please check your profile of our portal for details of your deliverables.<br />
Please reach out to us via support@swiftprofile.com if you have any queries.

@else

@endif



<br/>
Best Regards,<br>
Olly from SwiftProfile.  
@endcomponent
