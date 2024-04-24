@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Authentication</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Profile Settings</li>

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
                        <!-- <div class="box-header with-border bg-twitter">
						  <h4 class="box-title" style="color: #fff;">Edit Profile</h4>
						</div> -->
                        <div class="box-body bg-twitter">



                            <form id="upload_testimony" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}


                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 700; color: #fff;">Name</label>
                                            <input type="text" name="name" id="name" class="form-control"
                                                value="{{auth()->guard('admin')->user()->name}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 700; color: #fff;">Email</label>
                                            <input type="email" name="email" id="email" class="form-control"
                                                value="{{auth()->guard('admin')->user()->email}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 700; color: #fff;">Phone
                                                Number</label>
                                            <input type="number" name="phone_no" id="phone_no" class="form-control"
                                                value="{{auth()->guard('admin')->user()->phone_no}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 700; color: #fff;">Account
                                                Type</label>
                                            <input type="text" class="form-control"
                                                value="{{auth()->guard('admin')->user()->type}}" readonly>
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>
                                </div>









                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-warning btn-sm" type="submit" value="Update Profile">
                                        <i class="fa fa-pencil fa-lg"></i> Update Profile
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
<script type="text/javascript">
$(document).ready(function() {

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


    var _tokens = $('input[name=_token]').val();


    $('#upload_testimony').on('submit', function(event) {



        event.preventDefault();



        var name = $('#name').val();
        var email = $('#email').val();
        var phone_no = $('#phone_no').val();
        // var job_title = $('#job_title').val();




        if (name == '') {

            $('#message').css('display', 'block');
            $('#message').html('Name Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (email == '') {

            $('#message').css('display', 'block');
            $('#message').html('Email Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (validateEmail(email) == false) {

            $('#message').css('display', 'block');
            $('#message').html('Invalid Email Address');
            $('#message').addClass('alert-danger');

        } else if (phone_no == '') {

            $('#message').css('display', 'block');
            $('#message').html('Phone Number Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.account.update') }}",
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