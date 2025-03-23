<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\TrtgEvent;

class TrtgController extends Controller
{
     public function __construct()
    {
        $this->middleware('admin');
    }


public function event(){

	$title = "TRTG Event";

	$records = TrtgEvent::orderBy('trtg_event_id','DESC')->get();
	return view('AdminPages.trtg.event')->with(['title'=>$title,'records'=>$records]);
}




}
