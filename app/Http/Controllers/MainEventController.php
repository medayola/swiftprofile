<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\Events;
use App\EventSpeaker;
use App\PaymentSystem;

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
    //
}