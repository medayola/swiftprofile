@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Content Overview</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Edit</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.contentoverview.view')}}">View</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="box">
                        <div class="box-header with-border bg-twitter">
                            <h4 class="box-title" style="color: #fff;">Edit</h4>
                        </div>
                        <div class="box-body bg-twitter">



                            <form id="upload_course_overview" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}





                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #fff;">Package</label>
                                            <select class="form-control" id="package_id" name="package_id">
                                                <option value="">Select</option>
                                                @foreach($packages as $pac)
                                                <option value="{{$pac->package_id}}">{{$pac->p_name}}</option>
                                                @endforeach
                                            </select>
                                            <small style="color: #fff; font-weight: 500;"></small>
                                            <input type="hidden" name="old_package_id" id="old_package_id"
                                                value="{{$con->package_id}}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #fff;">File</label>
                                            <input type="file" name="file_name" id="file_name" class="form-control">
                                            @if($con->file_type == 'image')
                                            <a class="float-start me-20" href="javascript:void(0)"
                                                style="width: 200px;">
                                                <img src="{{$con->file_name}}">

                                            </a>
                                            @endif

                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                    <input type="hidden" name="id" id="id" value="{{$id}}">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">File
                                                Type</label>
                                            <select id="file_type" name="file_type" class="form-control">
                                                <option value="">Select</option>
                                                <option value="image">Image</option>
                                                <option value="video">Video</option>
                                            </select>
                                            <input type="hidden" name="old_file_type" id="old_file_type"
                                                value="{{$con->file_type}}">
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #fff;">Duration</label>
                                            <input type="text" name="duration" id="duration" class="form-control"
                                                value="{{$con->duration}}" placeholder="Enter Duration">
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="control-label" style="font-weight: 500; color: #fff;">Course
                                        Overview</label>

                                    <textarea class="form-control" name="course_overview" id="course_overview"
                                        placeholder="Say Something Here......"
                                        rows="8">{!! $con->course_overview !!}</textarea>
                                    <small style="color: #fff; font-weight: 500;"></small>
                                </div>


                                <!--   <div class="form-group">
       <label for="control-label" style="font-weight: 500; color: #fff;">Training Prerequisite</label>

       <textarea class="form-control" name="file_type" id="file_type" placeholder="Say Something Here......" rows="8"></textarea>
       <small style="color: #fff; font-weight: 500;"></small>
     </div>
 -->
                                <div class="form-group">
                                    <label for="control-label" style="font-weight: 500; color: #fff;">Format</label>

                                    <textarea class="form-control" name="format" id="format"
                                        placeholder="Say Something Here......" rows="8">{!! $con->format !!}</textarea>
                                    <small style="color: #fff; font-weight: 500;"></small>
                                </div>



                                <div class="form-group">
                                    <label for="control-label" style="font-weight: 500; color: #fff;">Course
                                        Outline</label>

                                    <textarea class="form-control" name="course_outline" id="course_outline"
                                        placeholder="Say Something Here......"
                                        rows="8">{!! $con->course_outline !!}</textarea>
                                    <small style="color: #fff; font-weight: 500;"></small>
                                </div>


                                <div class="form-group">
                                    <label for="control-label" style="font-weight: 500; color: #fff;">Learning
                                        Outcome</label>

                                    <textarea class="form-control" name="learning_outcome" id="learning_outcome"
                                        placeholder="Say Something Here......"
                                        rows="8">{!! $con->learning_outcome !!}</textarea>
                                    <small style="color: #fff; font-weight: 500;"></small>
                                </div>


                                <div class="form-group">
                                    <label for="control-label" style="font-weight: 500; color: #fff;">Fee and
                                        Payment</label>

                                    <textarea class="form-control" name="fee_and_payment" id="fee_and_payment"
                                        placeholder="Say Something Here......"
                                        rows="8">{!! $con->fee_and_payment !!}</textarea>
                                    <small style="color: #fff; font-weight: 500;"></small>
                                </div>






                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-warning" type="submit">
                                        <i class="fa fa-pencil"></i> Update
                                    </button>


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
CKEDITOR.replace('course_overview');

CKEDITOR.replace('format');
CKEDITOR.replace('course_outline');
CKEDITOR.replace('learning_outcome');
CKEDITOR.replace('fee_and_payment');
</script>
<script type="text/javascript">
$(document).ready(function() {

    var old_package_id = $('#old_package_id').val();
    $('#package_id').val(old_package_id);

    var old_file_type = $('#old_file_type').val();
    $('#file_type').val(old_file_type);


    var _tokens = $('input[name=_token]').val();



    $('#upload_course_overview').on('submit', function(event) {

        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        event.preventDefault();



        var package_id = $('#package_id').val();
        var file_name = $('#file_name').val();
        var duration = $('#duration').val();
        var course_overview = $('#course_overview').val();
        var file_type = $('#file_type').val();
        var format = $('#format').val();
        var course_outline = $('#course_outline').val();
        var learning_outcome = $('#learning_outcome').val();
        var fee_and_payment = $('#fee_and_payment').val();
        var file_type = $('#file_type').val();


        // else if (file_name == '') {

        //         $('#message').css('display', 'block');
        //         $('#message').html('File Field Must not be empty');
        //         $('#message').addClass('alert-danger');


        //       }

        if (package_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Package Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (duration == '') {

            $('#message').css('display', 'block');
            $('#message').html('Duration Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (course_overview == '') {

            $('#message').css('display', 'block');
            $('#message').html('Course Overview Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (file_type == '') {

            $('#message').css('display', 'block');
            $('#message').html('Training Prerequisite Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (format == '') {

            $('#message').css('display', 'block');
            $('#message').html('Format Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (course_outline == '') {

            $('#message').css('display', 'block');
            $('#message').html('Course Outline Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (learning_outcome == '') {

            $('#message').css('display', 'block');
            $('#message').html('Learning Outcome Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (fee_and_payment == '') {

            $('#message').css('display', 'block');
            $('#message').html('Fee and Payment Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.contentoverview.update') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        console.log(data);


                        if (data == 'success') {

                            $('#loader').hide();
                            $('#message').hide();

                            swal("Success!", "Updated Successfully", "success");


                            //          $('#package_id').val('');
                            //          $('#file_name').val('');
                            //          $('#duration').val('');
                            //          $('#file_type').val('');

                            //          CKEDITOR.instances['course_overview'].setData('');
                            // // CKEDITOR.instances['file_type'].setData('');
                            // CKEDITOR.instances['training_format'].setData('');
                            // CKEDITOR.instances['course_outline'].setData('');
                            // CKEDITOR.instances['learning_outcome'].setData('');
                            // CKEDITOR.instances['fee_and_payment'].setData('');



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