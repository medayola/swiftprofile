@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Job - {{$record->job_title}}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Edit</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.job.post.view')}}">View</a></li>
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
                            <h4 class="box-title" style="color: #fff;">Create</h4>
                        </div>
                        <div class="box-body bg-twitter">



                            <form id="update_job_post" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}


                                <input type="hidden" name="id" id="id" value="{{$record->job_post_id}}" />
                                <input type="hidden" name="old_cat" id="old_cat" value="{{$record->job_cat_id}}" />
                                <input type="hidden" name="old_comp" id="old_comp" value="{{$record->job_comp_id}}" />
                                <input type="hidden" name="old_status" id="old_status"
                                    value="{{$record->job_post_status}}" />
                                <input type="hidden" name="old_gender" id="old_gender" value="{{$record->gender}}" />
                                <input type="hidden" name="old_job_type" id="old_job_type"
                                    value="{{$record->job_type}}" />
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #fff;">Company</label>
                                            <select class="form-control" name="job_comp_id" id="job_comp_id">
                                                <option value="">Select</option>
                                                @foreach($companies as $com)
                                                <option value="{{$com->job_company_id}}">{{$com->company_name}}</option>
                                                @endforeach
                                            </select>
                                            <small style="color: #fff; font-weight: 500;">Required</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Job
                                                Category</label>
                                            <select name="job_cat_id" id="job_cat_id" class="form-control">
                                                <option value="">Select</option>
                                                @foreach($categories as $cat)

                                                <option value="{{$cat->job_category_id}}">{{$cat->category_name}}
                                                </option>
                                                @endforeach
                                            </select>
                                            <small style="color: #fff; font-weight: 500;">Required</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Job Title
                                            </label>
                                            <input type="text" name="job_title" id="job_title" class="form-control"
                                                placeholder="Enter Job Title" value="{{$record->job_title}}">
                                            <small style="color: #fff; font-weight: 500;">Required</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Job Link
                                            </label>
                                            <input type="text" name="job_link" id="job_link" class="form-control"
                                                placeholder="Enter Job Link" value="{{$record->job_link}}">
                                            <small style="color: #fff; font-weight: 500;">Required</small>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Vacancy
                                            </label>
                                            <input type="text" name="vacancy" id="vacancy" class="form-control"
                                                placeholder="E.g 01" value="{{$record->vacancy}}">
                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Job
                                                Type</label>
                                            <select name="job_type" id="job_type" class="form-control">
                                                <option value="">Select</option>
                                                <option value="Full Time">Full Time</option>
                                                <option value="Part Time">Part Time</option>
                                                <option value="Freelance">Freelance</option>
                                            </select>
                                            <small style="color: #fff; font-weight: 500;">Required</small>
                                        </div>
                                    </div>


                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Due Date
                                            </label>
                                            <input type="date" name="due_date" id="due_date" class="form-control"
                                                placeholder="E.g 01" value="{{$record->due_date}}">
                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Gender
                                            </label>
                                            <select name="gender" id="gender" class="form-control">
                                                <option value="">Select</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Both">Both</option>
                                            </select>
                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Experience
                                            </label>
                                            <input type="text" name="Exp" id="Exp" class="form-control"
                                                placeholder="E.g 2years" value="{{$record->Exp}}">
                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                </div>




                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Salary
                                            </label>
                                            <input type="text" name="salary" id="salary" class="form-control"
                                                placeholder="E.g $220/yr" value="{{$record->salary}}">
                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Location
                                            </label>
                                            <input type="text" name="location" id="location" class="form-control"
                                                placeholder="Enter Job Location" value="{{$record->location}}">
                                            <small style="color: #fff; font-weight: 500;">Required</small>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Status
                                            </label>
                                            <select id="job_post_status" name="job_post_status" class="form-control">
                                                <option value="inactive">Inactive</option>
                                                <option value="active">Active</option>
                                            </select>

                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Details
                                            </label>
                                            <textarea class="form-control" name="details" id="details"
                                                placeholder="Say Something Here......"
                                                rows="8">{!! $record->details !!}</textarea>
                                            <small style="color: #fff; font-weight: 500;">Required</small>
                                        </div>
                                    </div>



                                </div>



                                <!-- <div class="row">
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6"></div>
                                </div> -->




                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-warning btn-sm" type="submit" value="Udpate">
                                        <i class="fa fa-plus-circle fa-lg"></i> Update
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
CKEDITOR.replace('details');
</script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();

    var old_cat = $('#old_cat').val();
    var old_comp = $('#old_comp').val();
    var old_status = $('#old_status').val();
    var old_gender = $('#old_gender').val();
    var old_job_type = $('#old_job_type').val();

    $('#job_cat_id').val(old_cat);
    $('#job_comp_id').val(old_comp);
    $('#job_post_status').val(old_status);
    $('#job_type').val(old_job_type);
    $('#gender').val(old_gender);


    $('#update_job_post').on('submit', function(event) {


        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        event.preventDefault();



        var job_cat_id = $('#job_cat_id').val();
        var job_comp_id = $('#job_comp_id').val();
        var job_title = $('#job_title').val();
        var job_type = $('#job_type').val();
        var location = $('#location').val();
        var details = $('#details').val();
        var job_link = $('#job_link').val();


        if (job_cat_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Category is Required!');
            $('#message').addClass('alert-danger');


        } else if (job_comp_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Company is Required!');
            $('#message').addClass('alert-danger');


        } else if (job_title == '') {

            $('#message').css('display', 'block');
            $('#message').html('Job Title is Required!');
            $('#message').addClass('alert-danger');


        } else if (job_link == '') {

            $('#message').css('display', 'block');
            $('#message').html('Job Link is Required!');
            $('#message').addClass('alert-danger');


        } else if (job_type == '') {

            $('#message').css('display', 'block');
            $('#message').html('Job Type is Required!');
            $('#message').addClass('alert-danger');


        } else if (location == '') {

            $('#message').css('display', 'block');
            $('#message').html('Location is Required!');
            $('#message').addClass('alert-danger');


        } else if (details == '') {

            $('#message').css('display', 'block');
            $('#message').html('Job Details is Required!');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.job.post.update') }}",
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

                            swal("Success!", "Updated Successfully", "success");
                            window.location.reload();

                            // $('#job_cat_id').val('');
                            // $('#job_comp_id').val('');
                            // $('#job_title').val('');
                            // $('#job_type').val('');
                            // $('#location').val('');
                            // CKEDITOR.instances['details'].setData('');
                            // $('#vacancy').val('');
                            // $('#due_date').val('');
                            // $('#gender').val('');
                            // $('#Exp').val('');
                            // $('#salary').val('');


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