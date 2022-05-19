@component('mail::message')

@if($type == 'user')
# Hello,

We at SwiftProfile are very pleased to be inviting you to our maiden edition of Break into Tech Event #BrinT.

<b>Theme:</b> Getting started in the UK and Ireland's Information Technology (IT) Sector after postgraduate studies

Join the Event via the Zoom Link Below:

https://us06web.zoom.us/j/83941456853?pwd=YTlEQVRRL2psWlZNcWQ4dEhURlp1QT09


Event ID: 839 4145 6853

Passcode: 033330

One tap mobile

+13017158592,,83941456853#,,,,*033330# US (Washington DC)

+13126266799,,83941456853#,,,,*033330# US (Chicago)

 

Dial by your location

        +1 301 715 8592 US (Washington DC)

        +1 312 626 6799 US (Chicago)

        +1 346 248 7799 US (Houston)

        +1 669 900 6833 US (San Jose)

        +1 929 205 6099 US (New York)

        +1 253 215 8782 US (Tacoma)


Find your local number: https://us06web.zoom.us/u/kcDh0SBwq


@else
#Hello Admin

{{$name}} just registered for TRTG's Event!

@endif
<br/>
Best Regards,<br>
Oly from SwiftProfile. 
@endcomponent
