<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Packages;
use App\InterviewPrepCourse;
use App\Calender;
use App\InterviewPrepCohortAccess;
use App\BrintReg;
use App\InterviewPrepAnswer;
use App\InterviewPrepCohortStudentAccess;
use App\InterviewPrepSection;
use App\InterviewPrepTags;
use App\InterviewPrepQuestions;

class AdminInterviewPrepController extends Controller
{

    public function __construct()
    {
        $this->middleware('admin');
    }



    public function index()
    {
        $title = "Interview Prep";
        $interviewpreps = InterviewPrepCourse::all();
        $tags = InterviewPrepTags::count();
        return view('AdminPages.interviewprep.index')->with(['title' => $title, 'interviewpreps' => $interviewpreps, 'tags' => $tags]);
    }

    public function addACourse()
    {

        $title = "Interview Prep | Add a course";

        $packages = Packages::doesntHave('interviewprep')->orderBy('p_name', 'ASC')->where('p_cat_id', 1)->get();
        return view('AdminPages.interviewprep.addACourse')->with(['title' => $title, 'packages' => $packages]);
    }



    public function addACoursePost(Request $request)
    {
        if ($request->ajax()) {


            $check = InterviewPrepCourse::where('package_id', $request->package_id)->count();

            if ($check) {
                return response()->json('Added Already!');
            }

            $create = new InterviewPrepCourse;
            $create->package_id = $request->package_id;
            $create->status = "ACTIVE";
            $create->created_by = auth()->guard('admin')->user()->id;

            if ($create->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }


            //
        }
    }


    public function action(Request $request)
    {
        if ($request->ajax()) {

            $update = InterviewPrepCourse::find($request->id);
            $update->status = $request->value;
            $update->created_by = auth()->guard('admin')->user()->id;
            if ($update->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }

            //
        }
    }



    public function cohortAccess($id)
    {
        $title = "Interview Prep | Cohort Access";

        $id = base64_decode($id);

        $calenders = Calender::orderBy('calender_id', 'DESC')->where('c_p_id', $id)->get();
        $package = Packages::find($id);

        return view('AdminPages.interviewprep.cohortaccess.index')->with(['title' => $title, 'calenders' => $calenders, 'package' => $package]);
    }




    public function cohortAccessAction(Request $request)
    {
        if ($request->ajax()) {

            if ($request->value == 'GRANTED') {

                $create = new InterviewPrepCohortAccess;
                $create->package_id = $request->package_id;
                $create->calender_id = $request->calender_id;
                $create->interviewprep_course_id = $request->prep;
                $create->created_by = auth()->guard('admin')->user()->id;
                if ($create->save()) {
                    return response()->json(1);
                } else {
                    return response()->json("Error, Please Try Again");
                }
            } else {

                $delete = InterviewPrepCohortAccess::where('calender_id', $request->calender_id)->delete();
                if ($delete) {
                    return response()->json(1);
                } else {
                    return response()->json("Error, Please Try Again");
                }
            }


            //
        }
    }




    public function cohortStudentAccess($id)
    {

        $title = "Interview Prep | Cohort Student Access";

        $id = base64_decode($id);

        $students = BrintReg::orderBy('brint_reg_id', 'DESC')->where('b_calender_id', $id)->get();
        $calender = Calender::find($id);

        return view('AdminPages.interviewprep.cohortaccess.students')->with(['title' => $title, 'students' => $students, 'calender' => $calender]);
    }





    public function cohortStudentAccessAction(Request $request)
    {
        if ($request->ajax()) {

            if ($request->value == 'REVOKED') {

                $create = new InterviewPrepCohortStudentAccess;
                $create->package_id = $request->package_id;
                $create->calender_id = $request->calender_id;
                $create->interviewprep_course_id = $request->prep;
                $create->user_id = $request->user_id;
                $create->order_id = $request->order_id;
                $create->created_by = auth()->guard('admin')->user()->id;
                if ($create->save()) {
                    return response()->json(1);
                } else {
                    return response()->json("Error, Please Try Again");
                }
            } else {

                $delete = InterviewPrepCohortStudentAccess::where('calender_id', $request->calender_id)->where('order_id', $request->order_id)->where('user_id', $request->user_id)->delete();
                if ($delete) {
                    return response()->json(1);
                } else {
                    return response()->json("Error, Please Try Again");
                }
            }


            //
        }
    }








    //Section

    public function section($id)
    {

        $title = "Interview Prep | Sections";

        $id = base64_decode($id);

        $package = Packages::find($id);
        $sections = InterviewPrepSection::orderBy('points', 'ASC')->where('package_id', $id)->get();

        return view('AdminPages.interviewprep.section.index')->with(['title' => $title, 'package' => $package, 'sections' => $sections]);
    }



    public function createSection($id)
    {
        $title = "Interview Prep | Section | Create";

        $id = base64_decode($id);

        $package = Packages::find($id);


        return view('AdminPages.interviewprep.section.create')->with(['title' => $title, 'package' => $package]);
    }



    public function storeSection(Request $request)
    {
        if ($request->ajax()) {

            $check = InterviewPrepSection::where('package_id', $request->package_id)->where('section_name', $request->name)->count();

            if ($check) {
                return response()->json('Added Already!');
            }

            //return response()->json($request->name);

            $create = new InterviewPrepSection;
            $create->package_id = $request->package_id;
            $create->prep_id = $request->prep_id;
            $create->section_name = $request->name;
            $create->status = "ACTIVE";
            if ($request->points != '') {
                $create->points = $request->points;
            }
            $create->created_by = auth()->guard('admin')->user()->id;

            if ($create->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }



            //
        }
    }



    public function editSection($id)
    {
        $title = "Interview Prep | Section | Edit";

        $id = base64_decode($id);

        $section = InterviewPrepSection::find($id);


        return view('AdminPages.interviewprep.section.edit')->with(['title' => $title, 'section' => $section]);
    }




    public function updateSection(Request $request)
    {
        if ($request->ajax()) {


            $update = InterviewPrepSection::find($request->id);
            $update->section_name = $request->name;
            $update->status = $request->section_status;
            if ($request->points != '') {
                $update->points = $request->points;
            }
            $update->created_by = auth()->guard('admin')->user()->id;

            if ($update->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }



            //
        }
    }


    //Tags

    public function tags()
    {

        $title = "Interview Prep | Tages";

        $tags = InterviewPrepTags::orderby('id', 'DESC')->get();

        return view('AdminPages.interviewprep.tag.index')->with(['title' => $title, 'tags' => $tags]);
    }


    public function createTag()
    {
        $title = "Interview Prep | Tags | Create";



        return view('AdminPages.interviewprep.tag.create')->with(['title' => $title]);
    }




    public function storeTag(Request $request)
    {
        if ($request->ajax()) {

            $check = InterviewPrepTags::where('name', $request->name)->count();

            if ($check) {
                return response()->json('Added Already!');
            }

            //return response()->json($request->name);

            $create = new InterviewPrepTags;
            $create->name = $request->name;
            $create->status = "ACTIVE";
            $create->created_by = auth()->guard('admin')->user()->id;

            if ($create->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }



            //
        }
    }



    public function editTag($id)
    {
        $title = "Interview Prep | Tag | Edit";

        $id = base64_decode($id);

        $tag = InterviewPrepTags::find($id);


        return view('AdminPages.interviewprep.tag.edit')->with(['title' => $title, 'tag' => $tag]);
    }




    public function updateTag(Request $request)
    {
        if ($request->ajax()) {


            $update = InterviewPrepTags::find($request->id);
            $update->name = $request->name;
            $update->status = $request->tag_status;

            $update->created_by = auth()->guard('admin')->user()->id;

            if ($update->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }



            //
        }
    }




    //Question

    public function question($id)
    {

        $title = "Interview Prep | Questions";

        $id = base64_decode($id);

        $section = InterviewPrepSection::find($id);
        $questions = InterviewPrepQuestions::orderBy('points', 'ASC')->where('section_id', $id)->get();

        //

        return view('AdminPages.interviewprep.question.index')->with(['title' => $title, 'section' => $section, 'questions' => $questions]);
    }





    public function createQuestion($id)
    {
        $title = "Interview Prep | Section | Questions | Create";

        $id = base64_decode($id);

        $section = InterviewPrepSection::find($id);


        return view('AdminPages.interviewprep.question.create')->with(['title' => $title, 'section' => $section]);
    }



    public function storeQuestion(Request $request)
    {
        if ($request->ajax()) {

            $check = InterviewPrepQuestions::where('section_id', $request->section_id)->where('question', $request->question)->count();

            if ($check) {
                return response()->json('Added Already!');
            }

            //return response()->json($request->name);

            $create = new InterviewPrepQuestions;
            $create->package_id = $request->package_id;
            $create->prep_id = $request->prep_id;
            $create->section_id = $request->section_id;
            $create->question = $request->question;
            $create->status = "ACTIVE";
            if ($request->points != '') {
                $create->points = $request->points;
            }
            if ($request->tags != '') {
                $create->tags = $request->tags;
            }
            $create->created_by = auth()->guard('admin')->user()->id;

            if ($create->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }



            //
        }
    }



    public function editQuestion($id)
    {
        $title = "Interview Prep | Section | Question | Edit";

        $id = base64_decode($id);

        $question = InterviewPrepQuestions::find($id);


        return view('AdminPages.interviewprep.question.edit')->with(['title' => $title, 'question' => $question]);
    }




    public function updateQuestion(Request $request)
    {
        if ($request->ajax()) {


            $update = InterviewPrepQuestions::find($request->id);
            $update->question = $request->question;
            $update->status = $request->question_status;
            if ($request->points != '') {
                $update->points = $request->points;
            }
            if ($request->tags != '') {
                $update->tags = $request->tags;
            }
            $update->created_by = auth()->guard('admin')->user()->id;

            if ($update->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }



            //
        }
    }




    //Answer

    public function answer($id)
    {

        $title = "Interview Prep | Answers";

        $id = base64_decode($id);

        $question = InterviewPrepQuestions::find($id);
        $answers = InterviewPrepAnswer::orderBy('points', 'ASC')->where('question_id', $id)->get();

        //

        return view('AdminPages.interviewprep.answer.index')->with(['title' => $title, 'question' => $question, 'answers' => $answers]);
    }


    public function createAnswer($id)
    {
        $title = "Interview Prep | Answer | Create";

        $id = base64_decode($id);

        $question = InterviewPrepQuestions::find($id);


        return view('AdminPages.interviewprep.answer.create')->with(['title' => $title, 'question' => $question]);
    }



    public function storeAnswer(Request $request)
    {
        if ($request->ajax()) {

            // $check = InterviewPrepAnswer::where('question_id', $request->question_id)->where('answer', $request->text)->orWhere('answer', $request->link)->count();

            $check = InterviewPrepAnswer::where('question_id', $request->question_id)
                ->where(function ($query) use ($request) {
                    $query->where('answer', $request->text)
                        ->orWhere('answer', $request->link);
                })
                ->count();

            if ($check) {
                return response()->json('Added Already!');
            }

            //return response()->json($request->name);

            $create = new InterviewPrepAnswer;
            $create->package_id = $request->package_id;
            $create->prep_id = $request->prep_id;
            $create->section_id = $request->section_id;
            $create->question_id = $request->question_id;
            $create->type = $request->type;
            $create->format = $request->format;

            if ($request->format == 'VIDEO') {
                $create->answer = $request->link;
            } else {
                $create->answer = $request->text;
            }

            $create->status = "ACTIVE";
            if ($request->points != '') {
                $create->points = $request->points;
            }

            $create->created_by = auth()->guard('admin')->user()->id;

            if ($create->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }



            //
        }
    }




    public function editAnswer($id)
    {
        $title = "Interview Prep | Section | Question | Answer | Edit";

        $id = base64_decode($id);

        $answer = InterviewPrepAnswer::find($id);


        return view('AdminPages.interviewprep.answer.edit')->with(['title' => $title, 'answer' => $answer]);
    }





    public function updateAnswer(Request $request)
    {
        if ($request->ajax()) {



            $update = InterviewPrepAnswer::find($request->id);
            $update->type = $request->type;
            $update->format = $request->format;

            if ($request->format == 'VIDEO') {
                $update->answer = $request->link;
            } else {
                $update->answer = $request->text;
            }

            $update->status = $request->answer_status;
            if ($request->points != '') {
                $update->points = $request->points;
            }

            $update->created_by = auth()->guard('admin')->user()->id;

            if ($update->save()) {
                return response()->json(1);
            } else {
                return response()->json("Error, Please Try Again");
            }



            //
        }
    }




    //
}
