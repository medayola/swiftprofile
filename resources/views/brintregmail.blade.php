@component('mail::message')

@if($type == 'user')
#Hello {{$user->name}},

Your Setup on {{$package->p_name}} was successful.

From: {{$calender->starting_date}} - {{$calender->ending_date}}<br />
<!-- At: {{$time->starting_time}} - {{$time->ending_time}}<br /> -->



Please reach out to us via support@swiftprofile.com if you have any queries.


@else

#Hello Admin,

{{$user->name}} Setup on {{$package->p_name}} was successful.

From: {{$calender->starting_date}} - {{$calender->ending_date}}<br />
<!-- At: {{$time->starting_time}} - {{$time->ending_time}}<br /> -->



@endif
<br />
Best Regards,<br>
Olly from SwiftProfile.
@endcomponent