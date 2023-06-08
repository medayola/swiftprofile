@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Job - Company</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Create</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.job.company.view')}}">View</a></li>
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



                            <form id="create_job_company" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}



                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Company
                                                Name</label>
                                            <input type="text" name="company_name" id="company_name"
                                                class="form-control" placeholder="Enter Company Name">
                                            <small style="color: #fff; font-weight: 500;">Required</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Company
                                                Logo</label>
                                            <input type="file" name="logo" id="logo" class="form-control">
                                            <small style="color: red; font-weight: 500;">Optional</small>
                                        </div>
                                    </div>
                                </div>




                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Company
                                                Email</label>
                                            <input type="email" name="email" id="email" class="form-control"
                                                placeholder="Enter Company Email Address">
                                            <small style="color: red; font-weight: 500;">Optional</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Company
                                                Phone No</label>
                                            <input type="number" name="phone_no" id="phone_no" class="form-control"
                                                placeholder="Enter Compnay Phone Number">
                                            <small style="color: red; font-weight: 500;">Optional</small>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Company
                                                Category</label>
                                            <select name="cat_id" id="cat_id" class="form-control">
                                                <option value="">Select</option>
                                                @foreach($categories as $cat)

                                                <option value="{{$cat->job_category_id}}">{{$cat->category_name}}
                                                </option>
                                                @endforeach
                                            </select>
                                            <small style="color: #fff; font-weight: 500;">Required</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Company
                                                Location</label>
                                            <input type="text" name="location" id="location" class="form-control"
                                                placeholder="E.g, Lagos, NG, State or City, Country">
                                            <small style="color: #fff; font-weight: 500;">Required</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Website
                                                Url</label>
                                            <input type="text" name="website_url" id="website_url" class="form-control"
                                                placeholder="Enter Website Url">
                                            <small style="color: red; font-weight: 500;">Optional</small>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Facebook
                                                Account Url
                                            </label>
                                            <input type="text" name="facebook" id="facebook" class="form-control"
                                                placeholder="Facebook Account Url">
                                            <small style="color: red; font-weight: 500;">Optioanl</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">LinkedIn
                                                Account Url
                                            </label>
                                            <input type="text" name="linkedin" id="linkedin" class="form-control"
                                                placeholder="LinkedIn Account Url">
                                            <small style="color: red; font-weight: 500;">Optioanl</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Instagram
                                                Account Url
                                            </label>
                                            <input type="text" name="instagram" id="instagram" class="form-control"
                                                placeholder="Instagram Account Url">
                                            <small style="color: red; font-weight: 500;">Optioanl</small>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Twitter
                                                Account Url
                                            </label>
                                            <input type="text" name="twitter" id="twitter" class="form-control"
                                                placeholder="Twitter Account Url">
                                            <small style="color: red; font-weight: 500;">Optioanl</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="row">
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6"></div>
                                </div> -->
                                <div>
                                    <span style="color:#fff;">Note: url(s) must have http://www. or https://www.</span>
                                </div>
                                <br />



                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-success btn-sm" type="submit" value="Create">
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



    $('#create_job_company').on('submit', function(event) {



        event.preventDefault();



        var company_name = $('#company_name').val();
        var logo = $('#logo').val();
        var email = $('#email').val();
        var phone_no = $('#phone_no').val();
        var cat_id = $('#cat_id').val();
        var location = $('#location').val();
        var website_url = $('#website_url').val();
        var facebook = $('#facebook').val();
        var instagram = $('#instagram').val();
        var twitter = $('#twitter').val();
        var linkedin = $('#linkedin').val();




        if (company_name == '') {

            $('#message').css('display', 'block');
            $('#message').html('Company Name is Required!');
            $('#message').addClass('alert-danger');


        } else if (cat_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Category is Required!');
            $('#message').addClass('alert-danger');


        } else if (location == '') {

            $('#message').css('display', 'block');
            $('#message').html('Location is Required!');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.job.company.createPost') }}",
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

                            swal("Success!", "Created Successfully", "success");


                            $('#company_name').val('');
                            $('#logo').val('');
                            $('#email').val('');
                            $('#phone_no').val('');
                            $('#cat_id').val('');
                            $('#location').val('');
                            $('#website_url').val('');
                            $('#facebook').val('');
                            $('#instagram').val('');
                            $('#twitter').val('');
                            $('#linkedin').val('');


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