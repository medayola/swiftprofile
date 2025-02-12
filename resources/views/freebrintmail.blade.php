@component('mail::message')
@if($type == 'user')
# Hello {{$name}},

<p>Congratulations! Your registration for the {{$package->p_name}} {{$calender->batch_name}} Free Training has been successfully received.</p>

<p><strong>Please note that due to the high number of applications, selection for this free cohort is not guaranteed. If you are chosen, we will notify you with further details.</strong></p>

<p>Thank you for choosing SwiftProfile Limited. If you have any questions or need support, feel free to reach out to us at <a href="mailto:hello@swiftprofile.com">hello@swiftprofile.com</a>.</p>
@else
#Hello Admin,

{{auth()->user()->name}} - {{auth()->user()->email}}, free registration for the {{$package->p_name}} {{$calender->batch_name}} was successful.

@endif
<br/>
Best Regards,<br>
SwiftProfile Team.
@endcomponent