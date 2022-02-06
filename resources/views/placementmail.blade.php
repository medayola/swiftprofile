@component('mail::message')

@if($type == 'user')
#Hello {{$name}},

We have received your interest for our post-graduate placement with SwiftProfile.

Our correspondence will reach out to you to set up first one-to-one call.
@else
#Hello Admin,

There is a new Placement Application from {{$name}}.

@endif
<br/>
Best Regards,<br>
Olly from SwiftProfile. 
@endcomponent