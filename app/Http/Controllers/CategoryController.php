<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Category;

class CategoryController extends Controller
{
       public function __construct()
    {
        $this->middleware('admin');
    }



public function index(){


	$title = "View";

    $category = Category::orderBy('category_id', 'DESC')->get();

	return view('AdminPages.viewcategories')->with('title', $title)->with('category', $category);
}





public function create(){


	$title = "Create";

	return view('AdminPages.createcategory')->with('title', $title);

}


public function upload(Request $request){


    	if ($request->ajax()) {


    		$check = count(Category::where('category_name', $request->name)->get());

    		if ($check > 0) {
    		
    			return response()->json('Opps, Cat-Name Already Taken.');

    		}else{


    		$new = new Category;
    		$new->category_name = $request->name;
    		$new->status = 'active';
    		
    		$save = $new->save();

    		if ($save) {

    		return response()->json('success');

    		}else{

    			return response()->json('Error, Try Later');

    		}
    	


    		}

    		
    		

    	}
    }



public function edit($id){

    $title = "Edit";

    $cat = Category::find($id);

    return view('AdminPages.editcategory')->with('title', $title)->with('id', $id)->with('cat', $cat);
}



public function update(Request $request){


        if ($request->ajax()) {


            $new = Category::find($request->id);
            $new->category_name = $request->name;
            
            $save = $new->save();

            if ($save) {

            return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }
        
            

        }
    }






public function deactivate(Request $request){


        if ($request->ajax()) {


            $new = Category::find($request->id);
            $new->status = 'InActive';
            
            $save = $new->save();

            if ($save) {

            return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }
        
            

        }
    }












    public function activate(Request $request){


        if ($request->ajax()) {


            $new = Category::find($request->id);
            $new->status = 'active';
            
            $save = $new->save();

            if ($save) {

            return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }
        
            

        }
    }























}
