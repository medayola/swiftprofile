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
use App\Packages;
use App\EventViews;
use App\EventComments;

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
        $speakers = EventSpeaker::where('event_id', $event->id)->where('status', 'ACTIVE')->get();
        $countries = PaymentSystem::all();
        $create_views = new EventViews;
        $create_views->event_id = $event->id;
        $create_views->save();

        $get_views = EventViews::where('event_id', $event->id)->count() + 79;
        $recent_events = Events::orderBy('id', 'DESC')->where('id', '!=', $event->id)->where('status','ACTIVE')->take(6)->get();
        $packages = Packages::where('p_status', 'ACTIVE')->where('p_cat_id', 1)->get();
        $get_comments = EventComments::where('event_id', $event->id)->count();

        $recent_comments = EventComments::orderBy('id', 'DESC')->where('event_id', '!=', $event->id)->where('status', 'ACTIVE')->take(6)->get();

        $shareLink = \Share::page(url('/event/' . $title), $title)->facebook()->telegram()->whatsapp()->linkedin()->twitter()->getRawLinks();


        return view('MainPages.events.view')->with(['recent_comments' => $recent_comments, 'get_comments' => $get_comments, 'shareLink' => $shareLink, 'get_views' => $get_views, 'packages' => $packages, 'title' => $title, 'page' => $page, 'event' => $event, 'speakers' => $speakers, 'countries' => $countries, 'recent_events' => $recent_events]);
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
            $create->school = '';
            $create->country = $request->register_country;
            $create->status = 'ACTIVE';

            if($request->tech_experience != ''){
                $create->tech_experience = $request->tech_experience;
            }
             if($request->take_through != ''){
                $create->take_through = $request->take_through;
            }
             if($request->brint_interest != ''){
                $create->brint_interest = $request->brint_interest;
            }
             if($request->training_interest != ''){
                $create->training_interest = $request->training_interest;
            }
             if($request->attended_previous_webinar != ''){
                $create->attended_previous_webinar = $request->attended_previous_webinar;
            }
             if($request->receive_webinar_recording_link != ''){
                $create->receive_webinar_recording_link = $request->receive_webinar_recording_link;
            }
             if($request->hear_about_us != ''){
                $create->hear_about_us = $request->hear_about_us;
            }
            

            if ($create->save()) {
                Mail::to($request->register_email, $request->register_name)->send(new EventRegistrationMail($request->register_name, $request->register_event_id, 'user'));

                return response(1);
            } else {

                return response('Error, Please try again');
            }






            //
        }
    }






    public function makeComment(Request $request)
    {
        if ($request->ajax()) {

            //return response($request->comment_event_id);

            $check_email = EventUsers::where('email', $request->comment_email)->where('event_id', $request->comment_event_id)->count();
            if ($check_email == 0) {
                return response('Email not found');
            }

            $check_comment = EventComments::where('email', $request->comment_email)->where('comment', $request->comment_comment)->count();

            if ($check_comment > 0) {
                return response('This comment already exists!');
            }


            $create = new EventComments;
            $create->event_id = $request->comment_event_id;
            $create->name = $request->comment_name;
            $create->email = $request->comment_email;
            $create->comment = $request->comment_comment;
            $create->status = 'ACTIVE';

            if ($create->save()) {
                return response(1);
            } else {
                return response('Error, Please try again later!');
            }

            //
        }
    }





    public function getComments(Request $request)
    {
        if ($request->ajax()) {
            $comments = EventComments::orderBy('id', 'DESC')->where('event_id', $request->get_event_id)->where('status', 'ACTIVE')->get();
            return response($comments);
            //
        }
    }




    //
}