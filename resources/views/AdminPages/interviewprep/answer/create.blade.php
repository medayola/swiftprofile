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
            <div class="col-md-2"><a href="/admin/interviewprep/section/question/answer/{{base64_encode($question->id)}}" target="_blank" class="btn btn-primary btn info btn-md">Record
                </a></div>
        </div>



        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="box">
                        <div class="box-header with-border bg-twitter">
                            <h4 class="box-title" style="color: #fff;">Create</h4>
                        </div>
                        <div class="box-body bg-twitter">



                            <form id="createAnswer" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}

                                <div class="row">

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Type
                                            </label>
                                            <select class="form-control" id="type" name="type">
                                                <option value="">Select a type</option>
                                                <option value="MAIN">MAIN</option>
                                                <option value="ALT">ALT</option>
                                            </select>
                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>



                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Format
                                            </label>
                                            <select class="form-control" id="format" name="format">
                                                <option value="">Select a Format</option>
                                                <option value="TEXT">TEXT</option>
                                                <option value="VIDEO">VIDEO</option>
                                            </select>
                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Points
                                                (Optional)</label>
                                            <input type="text" name="points" id="points" class="form-control" placeholder="Enter Points">
                                            <small style="color: red; font-weight: 500;">For ASC or DESC</small>
                                        </div>
                                    </div>




                                    <div class="col-md-12" style="display: none;" id="linkField">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Answer</label>
                                            <input type="text" name="link" id="link" class="form-control" placeholder="Enter Enter Video Link">
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-12" style="display: none;" id="textField">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Answer</label>
                                            <textarea class="form-control" id="text" name="text" rows="" cols="" placeholder="Say something......"></textarea>
                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                </div>


                                <input type="hidden" id="package_id" name="package_id" value="{{$question->package_id}}" />
                                <input type="hidden" id="prep_id" name="prep_id" value="{{$question->prep_id}}" />
                                <input type="hidden" id="question_id" name="question_id" value="{{$question->id}}" />
                                <input type="hidden" id="section_id" name="section_id" value="{{$question->section_id}}" />

                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-success" type="submit" value="Add Slide">
                                        <i class="fa fa-plus-circle fa-lg"></i> Create
                                    </button>
                                </div>

                        </div>

                    </div>











                    </form>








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
<script src="{{ asset('vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script>
    CKEDITOR.replace('text');
</script>
<script type="text/javascript">
    $(document).ready(function() {

        var _tokens = $('input[name=_token]').val();




        // $("#format").keyup(function() {
        //     var format = $(this).val();

        //     //alert('oka');

        //     if (format == '') {
        //         $('#textField').hide();
        //         $('#linkField').hide();
        //     }

        //     if (format == 'TEXT') {
        //         $('#textField').show();
        //         $('#linkField').hide();
        //     }

        //     if (format == 'VIDEO') {
        //         $('#textField').hide();
        //         $('#linkField').show();
        //     }



        // });


        $("#format").bind("change keyup", function(event) {
            var format = $(this).val();

            if (format == '') {
                $('#textField').hide();
                $('#linkField').hide();
            } else {
                if (format == 'TEXT') {
                    $('#textField').show();
                    $('#linkField').hide();
                } else {
                    $('#textField').hide();
                    $('#linkField').show();
                }
            }



        });


        $('#createAnswer').on('submit', function(event) {

            for (instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }

            event.preventDefault();



            var type = $('#type').val();
            var format = $('#format').val();
            var link = $('#link').val();
            var text = $('#text').val();




            if (type == '') {

                $('#message').css('display', 'block');
                $('#message').html('Type Field Must not be empty');
                $('#message').addClass('alert-danger');


            } else if (format == '') {

                $('#message').css('display', 'block');
                $('#message').html('Format Field Must not be empty');
                $('#message').addClass('alert-danger');


            } else if (format == 'TEXT' && text == '') {

                $('#message').css('display', 'block');
                $('#message').html('Text Field Must not be empty');
                $('#message').addClass('alert-danger');


            } else if (format == 'VIDEO' && link == '') {

                $('#message').css('display', 'block');
                $('#message').html('Link Field Must not be empty');
                $('#message').addClass('alert-danger');


            } else {


                if (confirm("Are you sure?")) {

                    $('#message').css('display', 'block');
                    $('#message').html('processing.........');
                    $('#message').addClass('alert-success');

                    $('#loader').show();
                    $.ajax({
                        url: "{{ route('admin.interviewprep.section.question.answer.store') }}",
                        method: "POST",
                        data: new FormData(this),
                        dataType: 'JSON',
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function(data) {

                            console.log(data);


                            if (data == 1) {

                                $('#loader').hide();
                                $('#message').hide();

                                swal("Success!", "Inserted Successfully", "success");


                                $('#type').val('');
                                $('#format').val('');
                                $('#link').val('');
                                CKEDITOR.instances['text'].setData('');
                                $('#points').val('');



                            } else {

                                $('#loader').hide();
                                $('#message').hide();

                                swal("Error!", data, "error");

                            }







                        }


                    });

                }




            }


        });









    });
</script>




@endsection