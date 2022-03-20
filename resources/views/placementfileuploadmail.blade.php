@component('mail::message')

@if($type == 'user')
#Hello Admin

{{$name}} just uploaded a new file on Placement: - {{$code}}.
@else
#Hello {{$name}}

A new file was just uploaded on your : Placement - {{$code}}.

@endif
<br/>
<br/>
Best Regards,<br>
Olly from SwiftProfile.  
@endcomponent
