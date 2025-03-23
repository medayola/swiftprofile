<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;

class AdminJobCompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
}
