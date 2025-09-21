@component('mail::message')

@if($type == 'user')
#Dear {{$name}},


<p>Thank you for making a payment request for our <strong>{{$course}}</strong> training. This is to confirm that your request was submitted successfully, and you will receive a response from us shortly.</p>

<p><i>Thank you for choosing SwiftProfile.</i></p>
@else

#Hello Admin,

<p>A payment request has been made by <strong>{{$user->name}}</strong> for <strong>{{$course}}</strong> training. Below are the user’s details:</p>

# Details

<strong>Name:</strong> {{$user->name}}<br/>
<strong>Email:</strong> {{$user->email}}<br/>
<strong>Phone:</strong> {{$user->phone_no}}<br/>
<strong>Country:</strong> {{$user->country_name}}<br/>
<strong>Course:</strong> {{$course}}<br/>


@endif
<br />
Best Regards,<br>
SwiftProfile Team.
@endcomponent