<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Mail;
use App\Category;

class categoriesAndPackagesController extends Controller
{


    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        # By default we are using here auth:api middleware
        $this->middleware('auth:api');
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */



    public function categoriesList()
    {
        $categories = Category::where('status', 'active')->select('category_id', 'category_name')->get();
        return response()->json(['success' => true, 'data' => $categories], 200);
        //
    }



    //
}