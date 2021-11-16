<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Packages;

class ContentController extends Controller
{
     public function __construct()
    {
        $this->middleware('admin');
    }






public function create(){

	$title = "Create";

	$packages = Packages::where('p_cat_id', 1)->get();
	return view('AdminPages.createcontentoverview')->with(['title'=>$title, 'packages'=>$packages]);

}
















}
