<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Logs;

class AdminLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {

        $title = "Logs";

        $records = Logs::orderBy('log_id', 'DESC')->with(['admin'])->get();

        return view('AdminPages.logs.index')->with(['title' => $title, 'records' => $records]);
    }
}