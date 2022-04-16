@component('mail::message')

@if($type == 'user')
# Hello <?php echo strtok($name, " ");?>

{{$msg}}

Details;


Description: {!! $desc !!}

@component('mail::button', ['url' => 'https://swiftprofile.com/admin/task/mytask'])
View
@endcomponent

Click here: https://swiftprofile.com/admin/task/mytask <br>
<i><strong>NOTE:</strong> always check your task description after every mail update, an additional message might be added to it.</i>
@else
#Hello Admin

{{$msg}}

@endif
<br/>
Best Regards,<br>
CTO from SwiftProfile. 
@endcomponent
