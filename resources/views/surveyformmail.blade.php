@component('mail::message')
# Introduction

The body of your message.

<a href="http://swiftprofile.test/survey/form/{{$link}}">Click here</a>

@component('mail::button', ['url' => 'http://swiftprofile.test/survey/form/'.$link])
Button Text
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
