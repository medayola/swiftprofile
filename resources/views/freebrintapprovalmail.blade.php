@component('mail::message')
# Hello {{$name}},

<p>We are pleased to inform you that you have been selected for the {{$package->p_name}} {{$calender->batch_name}} Free Training! 🎉</p>

# Here are the next steps:

✅ Training Start Date: {{$calender->starting_date}}<br />
✅ Training End Date: {{$calender->ending_date}}

<p>Please ensure you are available to participate fully in the training.</p>

<p>If you have any questions or require assistance, feel free to contact us at <a href="mailto:hello@swiftprofile.com">hello@swiftprofile.com</a>.</p>

<p>Once again, congratulations! We look forward to having you in the cohort.</p>

<br/>
Best Regards,<br>
SwiftProfile Team.
@endcomponent
