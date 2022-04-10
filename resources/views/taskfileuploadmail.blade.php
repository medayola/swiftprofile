@component('mail::message')

@if($type == 'user')
# Hello <?php $string = $name; $pieces = explode(' ', $string); $last_word = array_pop($pieces); echo $last_word;?>

A new File was uploaded on Task: {{$code}} that was assigned to you by {{auth()->guard('admin')->user()->name}}.<br>
{{auth()->guard('admin')->user()->name}} is awaiting your <strong>In Progress</strong> response on the Task: {{$code}}.<br>

Description: {!! $desc !!}


@component('mail::button', ['url' => $path])
File
@endcomponent

Click here: <a href="{{$path}}">Uploaded File</a><br>
<i><strong>NOTE:</strong> always check your task description after every mail update, an additional message might be added to it.</i>
@else
#Hello Admin

A new File was uploaded on Task: {{$code}} that was assigned to {{$name}} by {{auth()->guard('admin')->user()->name}}, {{auth()->guard('admin')->user()->name}} is awaiting {{$name}} <strong>In progress</strong> response on the Task: {{$code}}.

@component('mail::button', ['url' => $path])
File
@endcomponent

Click here: <a href="{{$path}}">Uploaded File</a>

@endif

<br/>
Best Regards,<br>
CTO from SwiftProfile. 
@endcomponent
