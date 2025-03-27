@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Interview Prep Answers: {{$question->question}} -
                        {{$question->section->section_name}}
                    </h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{$question->section->package->p_name}}
                                </li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>


        <div class="container row">

            <div class="col-md-10"></div>
            <div class="col-md-2"><a
                    href="/admin/interviewprep/section/question/answer/create/{{base64_encode($question->id)}}"
                    target="_blank" class="btn btn-primary btn info btn-md">+
                    Add</a></div>
        </div>






        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="box">
                        <div class="box-header with-border bg-twitter">
                            <h4 class="box-title" style="color: #fff;">Record</h4>
                        </div>
                        <div class="box-body bg-twitter">


                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap table-hover table-stripped"
                                    id="categories_datatable">
                                    <thead>
                                        <tr style="background: #fff; color: #000;">
                                            <th>#</th>

                                            <th>Type</th>
                                            <th>Format</th>
                                            <th>Status</th>

                                            <th>Points</th>
                                            <th>Actions</th>
                                            <th>Created AT</th>



                                        </tr>
                                    </thead>
                                    <tfoot style="background: #fff; color: #000;">
                                        <th>#</th>

                                        <th>Type</th>
                                        <th>Format</th>
                                        <th>Status</th>

                                        <th>Points</th>
                                        <th>Actions</th>
                                        <th>Created AT</th>


                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($answers as $answer)

                                        <tr style="color: #fff;">

                                            <td>{{$no}}</td>
                                            <td>{{$answer->type}}</td>
                                            <td>{{$answer->format}}</td>
                                            <td>@if($answer->status == 'ACTIVE') <span
                                                    class="badge badge-success">Active</span> @else <span
                                                    class="badge badge-danger">DISABLED</span> @endif</td>


                                            <td>{{$answer->points}}</td>
                                            <td>
                                                <button class="btn btn-sm btn-primary" id="answerBtn"
                                                    data-answer="{{$answer->answer}}" data-format="{{$answer->format}}"
                                                    data-no="{{$no}}">View
                                                    Answer</button>
                                                <a href="/admin/interviewprep/section/question/answer/edit/{{base64_encode($answer->id)}}"
                                                    target="_blank" class="btn btn-info btn-md">Edit</a>
                                            </td>

                                            <td>{{$answer->created_at}}</td>
                                        </tr>

                                        <?php $no++; ?>
                                        @endforeach

                                    </tbody>

                                </table>
                            </div>





                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->

    </div>
</div>
<!-- /.content-wrapper -->



<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
$(document).ready(function() {


    $('#student_list').DataTable();

    var _tokens = $('input[name=_token]').val();


    $('body').delegate('#answerBtn', 'click', function() {

        var answer = $(this).data('answer');
        var format = $(this).data('format');
        var no = $(this).data('no');

        $('#answerNumber').html(no);
        if (format == "TEXT") {
            $('#display_answer').html(answer);
        } else {
            $('#display_video').html(
                '<div class="embed-responsive embed-responsive-16by9"> <video width = "100%" height = "100%" class = "" poster = "/images/interviewprepimage1.jpg" controls controlsList = "nodownload"><source src = "' +
                answer + '" type = "video/mp4" ><source src = "' + answer +
                '" type = "video/ogg" > Your browser does not support the video tag. </video> </div>'
            );

            // $('#display_video').html(
            //     '<div class="ratio ratio-16x9"> <video class = "w-100 h-100" poster = "/images/interviewprepimage1.jpg" controls controlsList = "nodownload" ><source src = "" type = "video/mp4" ><source src = "" type = "video/ogg" >Your browser does not support the video tag. </video> </div>'
            // );






        }


        $('#answerModal').show();


    });

    $('#close_up_answer_modal').click(function() {

        $('#answerModal').hide();

    });



});
</script>



@include('AdminPages.interviewprep.inc.showAnswer')
@endsection