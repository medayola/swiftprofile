@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Interview Prep</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Create</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>


        <div class="container row">

            <div class="col-md-10"></div>
            <div class="col-md-2"><a href="/admin/interviewprep" target="_blank"
                    class="btn btn-primary btn info btn-sm">
                    Record</a></div>
        </div>



        <section class="content">
            <div class="container h-p100">
                <div class="row align-items-center justify-content-md-center h-p100">

                    <div class="col-12">
                        <div class="row justify-content-center g-0">
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="bg-white rounded10 shadow-lg">
                                    <div class="content-top-agile p-20 pb-0">
                                        <h2 class="text-primary fw-600">Brint Packages</h2>
                                        <p class="mb-0 text-fade">added courese will not be showing here!</p>
                                    </div>
                                    <div class="p-40">

                                        <form id="addACourseForm" method="POST" enctype="multipart/form-data">
                                            <div class="alert" id="message" style="display: none;"></div>
                                            <div class="form-group">
                                                <label for="control-label"
                                                    style="font-weight: 500; color: #000;">Courses
                                                    <i class="fa fa-info-circle" style="color: red;"></i></label>
                                                <select class="form-control" id="package_id" name="package_id">
                                                    <option value="">Select</option>
                                                    @foreach($packages as $package)
                                                    <option value="{{$package->package_id}}">{{$package->p_name}} -
                                                        status:({{$package->p_status}})
                                                    </option>
                                                    @endforeach
                                                </select>
                                                <small style="color: #fff; font-weight: 500;"></small>
                                            </div>





                                            {{ csrf_field() }}

                                            <div>
                                                <div class="loader"></div>
                                                <button class="btn btn-success btn-sm" type="submit">
                                                    Submit
                                                </button>


                                            </div>

                                        </form>


                                    </div>
                                </div>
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


    var _tokens = $('input[name=_token]').val();



    $('#addACourseForm').on('submit', function(event) {

        event.preventDefault();

        var package_id = $('#package_id').val();

        if (package_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Course Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.interviewprep.add-a-course-post') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        //console.log(data);   


                        if (data == 1) {

                            $('#loader').hide();
                            $('#message').hide();

                            swal("Success!", "Added Successfully", "success");

                            $('#package_id').val('');

                            window.location.reload();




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