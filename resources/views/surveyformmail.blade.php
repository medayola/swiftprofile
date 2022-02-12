@component('mail::message')
# Hello,

Thanks for attending our “{{$p_name}}” cohort.

We would appreciate your feedback for us to improve on our services. Please click the link below to provide feedback to us about your instructor and the sessions you attended.


@component('mail::button', ['url' => 'https://swiftprofile.com/survey/form/'.$link])
Link
@endcomponent

Please note that this will take approximately 5 minutes of your time.

<i>if you have trouble clicking the button, kindly click here: https://swiftprofile.com/survey/form/{{$link}}</i>

Thank You,<br>
Olly from SwiftProfile.
@endcomponent
