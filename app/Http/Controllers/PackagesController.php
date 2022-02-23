<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use File;
use DB;
use App\Category;
use App\Packages;
use Storage;

class PackagesController extends Controller
{

	 public function __construct()
    {
        $this->middleware('admin');
    }
    


         public function index(){

         	$title = "View";

         	$packages = Packages::join('category','category.category_id','=', 'p_cat_id')->orderBy('package_id', 'DESC')->get();

         	return view('AdminPages.viewpackages')->with('title', $title)->with('packages', $packages);

         }



		public function create(){

			$title = "Create";

			$category = Category::where('status', 'active')->get();

			return view('AdminPages.createpackage')->with('title', $title)->with('category', $category);

		}



		public function upload(Request $request){


			if ($request->ajax()) {
				
			 //   	$image = $request->file('icon');
				// $ext = $image->getClientOriginalExtension();

				$path = Storage::disk('s3')->put('packagesIcons', $request->file('icon'));
       			 $path = Storage::disk('s3')->url($path);

				$check = count(Packages::where('p_name', $request->name)->get());


				if ($check > 0) {
				
					return response()->json('Opps, Package Name Already Taken.');

				}else{

					//$new_name = date('YmD').'Package'.date('YmD').'icon'.rand().'.'.$ext;
					

					$new = new Packages;
					$new->p_name = $request->name;
					$new->p_cat_id = $request->category_id;
					$new->p_icon = $path;
					$new->p_price = $request->price;
					if ($request->old_price == '') {

						$new->p_old_price = '';
					}else{

						$new->p_old_price = $request->old_price;
					}


				
					
					$new->p_desc = $request->description;
						if ($request->special == '') {

						$new->special = '';
					}else{

						$new->special = $request->special;
					}
					$new->p_instruction= $request->instruction;
					$new->p_status = 'active';
					$save = $new->save();

			if ($save) {

				//$image->move('images/product_images', $new_name);

    		return response()->json('success');

    		}else{

    		return response()->json('Error, Try Later');

    		}




				}




			}

			}





			public function edit($id){


				$title = "Edit";

				$package = Packages::find($id);
				$category = Category::where('status', 'active')->get();

				return view('AdminPages.editpackage')->with('title', $title)->with('id', $id)->with('package', $package)->with('category', $category);

			}





			public function update(Request $request){

				if ($request->ajax()) {


					$update = Packages::find($request->id);

					


					$update->p_name = $request->name;
					$update->p_cat_id = $request->category_id;

					if ($request->file('icon') == '') {
						
					}else{

						// \File::delete('images/product_images/'.$update->p_icon);
						
						// $image = $request->file('icon');
						// $ext = $image->getClientOriginalExtension();
						// $new_name = date('YmD').'PackageUpdate'.date('YmD').'icon'.rand().'.'.$ext;
						$path = Storage::disk('s3')->put('packagesIcons', $request->file('icon'));
       			 $path = Storage::disk('s3')->url($path);

						$update->p_icon = $path;
						// $image->move('images/product_images', $new_name);
					}
					
					$update->p_price = $request->price;

					if ($request->old_price == '') {
					$update->p_old_price = '';
					}else{
					$update->p_old_price = $request->old_price;

					}
					
					$update->p_desc = $request->description;

					if ($request->special == '') {

						$update->special = '';
					}else{

						$update->special = $request->special;
					}
					$update->p_instruction = $request->instruction;
					$save = $update->save();

			if ($save) {

				
    		return response()->json('success');

    		}else{

    		return response()->json('Error, Try Later');

    		}

					
				}

				}







public function deactivate(Request $request){


        if ($request->ajax()) {


            $new = Packages::find($request->id);
            $new->p_status = 'InActive';
            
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


            $new = Packages::find($request->id);
            $new->p_status = 'active';
            
            $save = $new->save();

            if ($save) {

            return response()->json('success');

            }else{

                return response()->json('Error, Try Later');

            }
        
            

        }
    }
























}
