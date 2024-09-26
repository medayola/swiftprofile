<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use App\Events;
use Storage;
use File;
use App\EventSpeaker;
use Aws\S3\S3Client;
use App\EventComments;
use App\EventUsers;



class EventsController extends Controller
{


    public function __construct()
    {
        $this->middleware('admin');
    }


    public function create()
    {

        $title = "Events | Create";

        return view('AdminPages.events.event.create')->with(['title' => $title]);
    }





    public function store(Request $request)
    {
        if ($request->ajax()) {

            //check
            $check = Events::where('title', $request->title)->count();

            if ($check > 0) {

                return response()->json(['message' => 'Title name already exists', 'status' => 0, 'id' => 0]);
            } else {

                $create = new Events;
                $create->image = $request->image;
                $create->title = $request->title;
                $create->headings = $request->headings;
                $create->date = $request->date;
                $create->time = $request->time;
                $create->desc = $request->desc;
                $create->tags = $request->tags;
                $create->location = $request->location;
                $create->duration = $request->duration;
                $create->webinar_link = $request->webinar_link;
                if ($request->access_code == '') {
                    $create->access_code = '';
                } else {
                    $create->access_code = $request->access_code;
                }
                $create->status = 'ACTIVE';
                $create->created_by = auth()->guard('admin')->user()->id;
                Events::where('status', 'ACTIVE')->update(['status' => 'INACTIVE']);

                if ($create->save()) {

                    return response()->json(['message' => 'Success', 'status' => 1, 'id' => $create->id]);
                } else {
                    return response()->json(['message' => 'Error, Please try again', 'status' => 0, 'id' => 0]);
                }

            }




            //
        }
    }



    public function view()
    {

        $title = "Events | View";

        $events = Events::orderBy('id', 'DESC')->with(['views', 'comments', 'regs', 'speakers'])->get();

        return view('AdminPages.events.event.view')->with(['title' => $title, 'events' => $events]);
    }



    public function edit($id)
    {

        $title = "Events | Edit";
        $event = Events::find($id);
        return view('AdminPages.events.event.edit')->with(['title' => $title, 'event' => $event]);
    }



    public function update(Request $request)
    {
        if ($request->ajax()) {

            $update = Events::find($request->id);
            $update->image = $request->image;
            $update->title = $request->title;
            $update->headings = $request->headings;
            $update->date = $request->date;
            $update->time = $request->time;
            $update->desc = $request->desc;
            $update->tags = $request->tags;
            $update->location = $request->location;
            $update->duration = $request->duration;
            $update->webinar_link = $request->webinar_link;
            if ($request->access_code == '') {
                $update->access_code = '';
            } else {
                $update->access_code = $request->access_code;
            }

            if($request->video_link){

                $update->video_link = $request->video_link;
            }

            $update->status = $request->event_status;
            $update->created_by = auth()->guard('admin')->user()->id;

            if ($update->save()) {

                return response()->json(1);
            } else {
                return response()->json(['Error, Please try again']);
            }

            //
        }
    }


    public function details($id)
    {
        $title = "Event | Details";
        $event = Events::find($id);
        return view('AdminPages.events.event.details')->with(['title' => $title, 'event' => $event]);
    }




    public function speakers($id)
    {
        $title = "Events | Speakers";
        $event = Events::find($id);
        $speakers = EventSpeaker::orderBy('id', 'DESC')->get();
        return view('AdminPages.events.speaker.viewCreate')->with(['title' => $title, 'event' => $event, 'speakers' => $speakers]);
    }





    public function speakerStore(Request $request)
    {
        if ($request->ajax()) {


            $check = EventSpeaker::where('name', $request->name)->where('event_id', $request->event_id)->count();


            if ($check > 0) {
                return response()->json('Name already exist for this event');
            } else {

                ///////

                $file = $request->file('image');
                $extension = $file->getClientOriginalExtension();
                $originalName = $file->getClientOriginalName();
                $fileNameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);

                $newFileName = $request->name . '-' . $request->position . '_' . $request->role . '_' . $request->event_id . '.' . $extension;


                $path = Storage::disk('s3')->putFileAs('EVENT_SPEAKERS', $request->file('image'), str_replace(' ', '', $newFileName));
                $path = Storage::disk('s3')->url($path);

                $create = new EventSpeaker;
                $create->event_id = $request->event_id;
                $create->image = $path;
                $create->name = $request->name;
                $create->position = $request->position;
                $create->company = $request->company;

                if ($request->linkedin == '') {
                    $create->linkedin = '';
                } else {
                    $create->linkedin = $request->linkedin;
                }


                if ($request->instagram == '') {
                    $create->instagram = '';
                } else {
                    $create->instagram = $request->instagram;
                }


                if ($request->twitter == '') {
                    $create->twitter = '';
                } else {
                    $create->twitter = $request->twitter;
                }


                $create->status = 'ACTIVE';

                if ($create->save()) {
                    return response()->json(1);
                } else {
                    return response()->json('Error, Please try again');
                }





                //

            }


            //
        }
    }





    public function speakersEdit($id)
    {

        $title = "Event | Speakers | Edit";

        $speaker = EventSpeaker::find($id);

        return view('AdminPages.events.speaker.edit')->with(['title' => $title, 'speaker' => $speaker]);

    }



    public function updateSpeaker(Request $request)
    {
        if ($request->ajax()) {

            $update = EventSpeaker::find($request->id);
            if ($request->file('image') != '') {

                $delete_path = str_replace('https://spbrintvideos.s3.eu-west-1.amazonaws.com/', '', $update->image);
                //return response()->json($delete_path);
                Storage::disk('s3')->delete($delete_path);


                $file = $request->file('image');
                $extension = $file->getClientOriginalExtension();
                $originalName = $file->getClientOriginalName();
                $fileNameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);

                $newFileName = $request->name . '-' . $request->position . '_' . $request->role . '_' . $update->event_id . '.' . $extension;


                $path = Storage::disk('s3')->putFileAs('EVENT_SPEAKERS', $request->file('image'), str_replace(' ', '', $newFileName));
                $path = Storage::disk('s3')->url($path);

                $update->image = $path;

            }



            $update->name = $request->name;
            $update->position = $request->position;
            $update->company = $request->company;

            if ($request->linkedin != '') {
                $update->linkedin = $request->linkedin;
            }

            if ($request->instagram != '') {
                $update->instagram = $request->instagram;
            }


            if ($request->twitter != '') {
                $update->twitter = $request->twitter;
            }

            $update->status = $request->speaker_status;

            if ($update->save()) {
                return response()->json(1);
            } else {
                return response()->json('Error, Please try again');
            }


            //
        }


    }





    //Registration

    public function registration($id)
    {
        $title = "Events | Registration";

        $registrations = EventUsers::orderBy('id', 'DESC')->where('event_id', $id)->get();
        $event = Events::find($id);
        return view('AdminPages.events.reg.view')->with(['event' => $event, 'title' => $title, 'registrations' => $registrations]);
    }





    //Comment

    public function comments($id)
    {
        $title = "Event | Comments";
        $comments = EventComments::orderBy('id', 'DESC')->where('event_id', $id)->get();
        $event = Events::find($id);
        return view('AdminPages.events.comments.view')->with(['event' => $event, 'title' => $title, 'comments' => $comments]);

    }



    public function commentStatus(Request $request)
    {
        if ($request->ajax()) {

            $update = EventComments::find($request->id);
            $update->status = $request->type;

            //return response($request->type);
            if ($update->save()) {
                return response(1);
            } else {
                return response('Error, Please try again');
            }


            //
        }
    }


    //
}