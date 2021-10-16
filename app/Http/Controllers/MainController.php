<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
   public function index(){

   	$title = "Home";

   	return view('MainPages.index')->with('title');

   }




   public function under(){

   	$title = "Coming Soon ...";

   	return view('Mainpages.under');

   }










}
