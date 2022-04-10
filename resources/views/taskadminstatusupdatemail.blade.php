@component('mail::message')

@if($type == 'user')
# Hello <?php $string = $name; $pieces = explode(' ', $string); $last_word = array_pop($pieces); echo $last_word;?>

Task: {{$code}} that you assigned to {{auth()->guard('admin')->user()->name}} was updated to <strong>IN PROGRESS</strong>.<br>
{{auth()->guard('admin')->user()->name}} is awaiting your <strong>OK</strong> response on the Task: {{$code}}.


@component('mail::button', ['url' => 'https://swiftprofile.com/admin/task/index'])
Link
@endcomponent

Click here: https://swiftprofile.com/admin/task/index
@else
#Hello Admin

Task: {{$code}} assigned to {{auth()->guard('admin')->user()->name}} by {{$name}} was updated to <strong>IN PROGRESS</strong> by {{auth()->guard('admin')->user()->name}}, {{auth()->guard('admin')->user()->name}} is awaiting {{$name}} <strong>OK</strong> response on the Task: {{$code}}.

@endif

<br/>
Best Regards,<br>
CTO from SwiftProfile. 
@endcomponent
