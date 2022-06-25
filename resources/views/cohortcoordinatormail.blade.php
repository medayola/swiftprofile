@component('mail::message')

@if($type == 'user')
#Hello {{$name}},

You’ve been assigned as a/an {{$role}} to the {{$p_name}} {{$batch_name}} starting {{date('M d Y',strtotime($starting_date))}}.
You will be performing a/an {{$role}} role for this cohort.

@else

#Hello Admin,

{{$name}} was assigend to the {{$p_name}} Cohort {{$batch_name}} as {{$role}} by {{auth()->guard('admin')->user()->name}}.

@endif
<br/>
Best Regards,<br>
CTO from SwiftProfile.
@endcomponent