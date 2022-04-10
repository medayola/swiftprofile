@component('mail::message')

@if($type == 'user')
# Hello <?php $string = $name; $pieces = explode(' ', $string); $last_word = array_pop($pieces); echo $last_word;?>

{{$category_name}} task was assigned to you.

Details;

Code: {{$code}}<br>
Type: {{$p_name}}<br>
Deadline: @if($deadline == '') Check the link below for deadline date @else {{$deadline}} @endif<br>
Description: {!! $desc !!}

@component('mail::button', ['url' => 'https://swiftprofile.com/admin/task/mytask'])
View
@endcomponent

Click here: https://swiftprofile.com/admin/task/mytask
@else
#Hello Admin

{{auth()->guard('admin')->user()->name}} just assign {{$category_name}} task to {{$name}}.

Details;

Code: {{$code}}<br>
Type: {{$p_name}}<br>
Deadline: @if($deadline == '') Check the link below for deadline date @else {{$deadline}} @endif<br>
Description: {!! $desc !!}

@component('mail::button', ['url' => 'https://swiftprofile.com/admin/task/overall'])
View
@endcomponent

Click here: https://swiftprofile.com/admin/task/overall
@endif

<br/>
Best Regards,<br>
CTO from SwiftProfile. 
@endcomponent
