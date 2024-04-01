<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\Events;
use App\EventSpeaker;
use App\PaymentSystem;
use App\EventUsers;
use App\Mail\EventRegistrationMail;

class MainEventController extends Controller
{


    public function event()
    {

        $event = Events::orderBy('id', 'DESC')->get()->first();
        return redirect('/event/' . $event->title);
    }



    public function events($name)
    {
        $title = $name;
        $page = "Event";
        $event = Events::where('title', $name)->get()->first();
        $speakers = EventSpeaker::where('event_id', $event->id)->get();
        $countries = PaymentSystem::all();
        return view('MainPages.events.view')->with(['title' => $title, 'page' => $page, 'event' => $event, 'speakers' => $speakers, 'countries' => $countries]);
    }



    public function registration(Request $request)
    {
        if ($request->ajax()) {

            if ($request->captcha == '') {
                return response('reCaptcha is required!');
            }

            $check = EventUsers::where('event_id', $request->register_event_id)->where('email', $request->register_email)->count();


            if ($check > 0) {
                return response('You`ve registered for this event. Thank You!');
            }

            $create = new EventUsers;
            $create->event_id = $request->register_event_id;
            $create->name = $request->register_name;
            $create->email = $request->register_email;
            $create->phone_no = $request->register_phone_number;
            $create->school = $request->register_school;
            $create->country = $request->register_country;
            $create->status = 'ACTIVE';

            if ($create->save()) {
                Mail::to($request->register_email, $request->register_name)->send(new EventRegistrationMail($request->register_name, $request->register_event_id, 'user'));

                return response(1);
            } else {

                return response('Error, Please try again');
            }






            //
        }
    }




    //
}