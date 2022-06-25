@component('mail::message')

@if($type == 'user')
#Hello {{$name}},

I am pleased to inform you that {{$p_name}} {{$batch_name}} starting {{date('M d Y',strtotime($starting_date))}}, has been assigned to you.
For more information, Kindly login and locate your cohorts page on your dashboard!


@else

#Hello Admin,

{{$p_name}} Cohort {{$batch_name}} was assigend to {{$name}} by {{auth()->guard('admin')->user()->name}}.

@endif
<br/>
Best Regards,<br>
CTO from SwiftProfile.
@endcomponent