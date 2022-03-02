<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\User;
use App\Placement;

class AdminPlacementController extends Controller
{
   
   public function index(){

   	$title = "Placement Record";

   	$placements = Placement::join('users','users.id','user_id')->orderBy('placement_id','DESC')->get();
   
   	return view('AdminPages.placement.index')->with(['title'=>$title, 'placements'=>$placements]);

   }



}
