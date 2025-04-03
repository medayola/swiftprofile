<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Packages;
use App\Orders;
use DB;
use App\OrderDetails;
use App\BrintReg;
use App\InterviewPrepSection;
use App\InterviewPrepTags;
use App\InterviewPrepSavedData;

class MyBrintPackagesController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */



    public function index()
    {

        $title = "My Brint Packages";

        // $brints = Orders::orderBy('order_id', 'DESC')->join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('order_user_id', auth()->user()->id)->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id')->where('detail_cat_id', 1)->with(['interviewprep', 'reg' => function ($query) {

        //     $query->join('calender', 'calender_id', 'b_calender_id')->join('order_details', 'detail_p_id', 'b_p_id')->where('detail_user_id', auth()->user()->id)->with([
        //         'interviewPrepCohortAccess', 'interviewPrepAccess', 'prep_saved'
        //     ]);
        // }])->get();



        return view('pages.mybrintpackages')->with(['title' => $title]);
    }



    public function list(Request $request)
    {

        if ($request->ajax()) {

            // $brints = Orders::orderBy('order_id', 'DESC')->join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('order_user_id', auth()->user()->id)->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id')->where('detail_cat_id', 1)->with(['reg' => function ($query) {

            //     $query->join('calender', 'calender_id', 'b_calender_id')->join('order_details', 'detail_p_id', 'b_p_id')->where('detail_user_id', auth()->user()->id);
            // }])->get();

            $brints = Orders::orderBy('order_id', 'DESC')->join('order_details', 'order_details.detail_order_id', 'orders.order_unique_id')->join('packages', 'packages.package_id', 'detail_p_id')->where('order_user_id', auth()->user()->id)->select('packages.p_name', 'orders.payment_status', 'package_id', 'order_unique_id', 'p_cat_id')->where('detail_cat_id', 1)->with(['interviewprep', 'reg' => function ($query) {

                $query->join('calender', 'calender_id', 'b_calender_id')->join('order_details', 'detail_p_id', 'b_p_id')->where('detail_user_id', auth()->user()->id)->with([
                    'interviewPrepCohortAccess', 'interviewPrepAccess', 'prep_saved'
                ]);
            }])->get();

            return response($brints);
        }
    }




    public function interviewprep($id)
    {

        $title = "Interview Prep";

        $id = base64_decode($id);

        $reg = BrintReg::find($id);

        if ($reg->interviewPrepAccess != null) {

            return redirect('/user/mybrintpackages')->with(['error' => 'You do not have the right permission to visit this page. [NO ACCESS]']);
        }

        if ($reg->interviewPrepCohortAccess == null) {

            return redirect('/user/mybrintpackages')->with(['error' => 'You do not have the right permission to visit this page. [NO COHORT ACCESS]']);
        }


        $tags = InterviewPrepTags::orderBy('name', 'ASC')->where('status', 'ACTIVE')->get();



        // $sectionPage = request('page', 1); // Get section page from URL (default 1)
        // $questionPage = request('question_page', 1); // Get question page from URL (default 1)

        // $sections = InterviewPrepSection::where('package_id', $reg->b_p_id)->where('status', 'ACTIVE')
        //     ->orderBy('points', 'ASC')
        //     ->paginate(1, ['*'], 'page', $sectionPage); // Paginate sections

        // foreach ($sections as $section) {
        //     $section->questions = $section->questions()
        //         ->orderBy('points', 'ASC')->where('status', 'ACTIVE')
        //         ->with([
        //             'answers' => function ($query) {
        //                 $query->select('id', 'question_id', 'answer', 'format', 'type')->where('status', 'ACTIVE')
        //                     ->orderBy('created_at', 'ASC');
        //             }
        //         ])
        //         ->paginate(1, ['*'], 'question_page', $questionPage) // Paginate questions separately
        //         ->appends(['page' => $sectionPage]); // Keep section page while paginating questions

        //     // Separate answers into TEXT and VIDEO
        //     foreach ($section->questions as $question) {
        //         $question->text_answers = $question->answers->where('format', 'TEXT');
        //         $question->video_answers = $question->answers->where('format', 'VIDEO');
        //     }
        // }


        $sectionPage = request('page', 1);
        $questionPage = request('question_page', 1);
        $tagFilter = request('tag'); // Get tag from URL

        // Query sections
        $sectionsQuery = InterviewPrepSection::where('package_id', $reg->b_p_id)
            ->where('status', 'ACTIVE')
            ->orderBy('points', 'ASC');

        // Paginate sections
        $sections = $sectionsQuery->paginate(1, ['*'], 'page', $sectionPage)
            ->appends(['question_page' => $questionPage, 'tag' => $tagFilter]); // Keep filters

        foreach ($sections as $section) {
            $questionsQuery = $section->questions()
                ->orderBy('points', 'ASC')
                ->where('status', 'ACTIVE')
                ->with([
                    'answers' => function ($query) {
                        $query->select('id', 'question_id', 'answer', 'format', 'type')
                            ->where('status', 'ACTIVE')
                            ->orderBy('created_at', 'ASC');
                    }
                ]);

            // Apply tag filter
            if (!empty($tagFilter)) {
                $questionsQuery->where('tags', 'LIKE', '%' . $tagFilter . '%');
            }

            // Paginate questions & maintain parameters
            $section->questions = $questionsQuery->paginate(1, ['*'], 'question_page', $questionPage)
                ->appends(['page' => $sectionPage, 'tag' => $tagFilter]);

            // Separate answers into TEXT and VIDEO
            foreach ($section->questions as $question) {
                $question->text_answers = $question->answers->where('format', 'TEXT');
                $question->video_answers = $question->answers->where('format', 'VIDEO');
            }
        }







        // return $sections;

        return view('pages.interviewprep')->with(['title' => $title, 'reg' => $reg, 'sections' => $sections, 'tags' => $tags]);


        //
    }





    public function interviewprepSave(Request $request)
    {
        if ($request->ajax()) {


            //InterviewPrepSavedData

            $check = InterviewPrepSavedData::where('brint_id', $request->brint_id)->where('package_id', $request->package_id)->where('prep_id', $request->prep_id)->where('user_id', auth()->user()->id)->get()->first();

            if ($check == null) {
                $create = new InterviewPrepSavedData;
                $create->brint_id = $request->brint_id;
                $create->package_id = $request->package_id;
                $create->prep_id = $request->prep_id;
                $create->route = $request->route;
                $create->user_id = auth()->user()->id;
                if ($create->save()) {
                    return response()->json(1);
                } else {
                    return response()->json('Error while creating, Try again later!');
                }
            } else {

                $check->route = $request->route;

                if ($check->save()) {
                    return response()->json(1);
                } else {
                    return response()->json('Error while updating, Try again later!');
                }
            }



            //
        }
    }




    //
}