@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Interview Prep Question: {{$section->section_name}} - Create</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{$section->package->p_name}}</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>


        <div class="container row">

            <div class="col-md-10"></div>
            <div class="col-md-2"><a href="/admin/interviewprep/section/question/{{base64_encode($section->id)}}"
                    target="_blank" class="btn btn-primary btn info btn-md">
                    Record</a></div>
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



                            <form id="createQuestion" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #fff;">Question</label>
                                            <input type="text" name="question" id="question" class="form-control"
                                                placeholder="Enter Question">
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Tags
                                                (Optional)</label>
                                            <input type="text" name="tags" id="tags" class="form-control"
                                                placeholder="E.g Aws, Swiftprofile">
                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Points
                                                (Optional)</label>
                                            <input type="text" name="points" id="points" class="form-control"
                                                placeholder="Enter Points">
                                            <small style="color: red; font-weight: 500;">For ASC or DESC</small>
                                        </div>
                                    </div>
                                </div>


                                <input type="hidden" id="package_id" name="package_id"
                                    value="{{$section->package_id}}" />
                                <input type="hidden" id="prep_id" name="prep_id" value="{{$section->prep_id}}" />
                                <input type="hidden" id="section_id" name="section_id" value="{{$section->id}}" />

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
CKEDITOR.replace('comment');
</script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();



    $('#createQuestion').on('submit', function(event) {



        event.preventDefault();



        var question = $('#question').val();




        if (question == '') {

            $('#message').css('display', 'block');
            $('#message').html('Question Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.interviewprep.section.question.store') }}",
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


                            $('#question').val('');
                            $('#points').val('');
                            $('#tags').val('');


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