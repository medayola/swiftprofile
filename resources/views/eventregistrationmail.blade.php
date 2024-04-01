@component('mail::message')

@if($type == 'user')
#Dear {{$name}},


Thank you for signing up for our upcoming webinar, "{{$event->title}}: {{$event->headings}}." We're thrilled to have you
join us for this insightful session!


Here are the details you'll need to access the webinar:


Date: {{date('d M Y', strtotime($event->date))}}<br>
Time: {{date('H:i A', strtotime($event->time))}}<br>
Duration: {{$event->duration}}<br>
Webinar Link: <a href="{{$event->webinar_link}}">{{$event->webinar_link}}</a><br>
Access Code: {{$event->access_code}}<br>


Please mark your calendar accordingly to ensure you don't miss out on this valuable opportunity. We'll be covering All
you need to know about Starting a career in Tech and we can't wait to share this knowledge with you.


If you have any questions or require further assistance leading up to the webinar, please don't hesitate to reach out to
us at www.swiftprofile.com.



If you have any questions or require further assistance leading up to the webinar, please don't hesitate to reach out to
us at <a href="www.swiftprofile.com">www.swiftprofile.com</a>.


@else

#Hello Admin,



@endif
<br />
Best Regards,<br>
SwiftProfile Team.
@endcomponent