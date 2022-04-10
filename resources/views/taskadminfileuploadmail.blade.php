@component('mail::message')

@if($type == 'user')
# Hello <?php $string = $name; $pieces = explode(' ', $string); $last_word = array_pop($pieces); echo $last_word;?>

A File was Uploaded on Task: {{$code}} you assigned to {{auth()->guard('admin')->user()->name}}.<br>
{{auth()->guard('admin')->user()->name}} is awaiting your <strong>Review</strong> response on the Task: {{$code}}.


@component('mail::button', ['url' => $path])
File
@endcomponent

Click here: <a href="{{$path}}">Uploaded File</a>
@else
#Hello Admin

A File was uploaded on Task: {{$code}} that was assigned to {{auth()->guard('admin')->user()->name}} by {{$name}} by {{auth()->guard('admin')->user()->name}}, {{auth()->guard('admin')->user()->name}} is awaiting {{$name}} <strong>Review</strong> response on the Task: {{$code}}.

@component('mail::button', ['url' => $path])
File
@endcomponent

Click here: <a href="{{$path}}">Uploaded File</a>

@endif

<br/>
Best Regards,<br>
CTO from SwiftProfile. 
@endcomponent
