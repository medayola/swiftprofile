@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Manual Payment</h4>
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

        <section class="content">
            <div class="container h-p100">
                <div class="row align-items-center justify-content-md-center h-p100">

                    <div class="col-12">
                        <div class="row justify-content-center g-0">
                            <div class="col-lg-5 col-md-5 col-12">
                                <div class="bg-white rounded10 shadow-lg">
                                    <div class="content-top-agile p-20 pb-0">
                                        <h2 class="text-primary fw-600">Manual</h2>
                                        <p class="mb-0 text-fade">Payment System.</p>
                                    </div>
                                    <div class="p-40">

                                        <form id="create_manual_payment" method="POST" enctype="multipart/form-data">
                                            <div class="alert" id="message" style="display: none;"></div>
                                            <div class="form-group">
                                                <label for="control-label" style="font-weight: 500; color: #000;">Email
                                                    Address <i class="fa fa-info-circle"
                                                        style="color: red;"></i></label>
                                                <input type="email" name="email" id="email" class="form-control"
                                                    placeholder="Enter User Email Address">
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
<script src="{{ asset('vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script>
CKEDITOR.replace('comment');
</script>
<script type="text/javascript">
$(document).ready(function() {

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

    var _tokens = $('input[name=_token]').val();



    $('#create_manual_payment').on('submit', function(event) {

        event.preventDefault();

        var email = $('#email').val();

        if (email == '') {

            $('#message').css('display', 'block');
            $('#message').html('Email Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (validateEmail(email) == false) {

            $('#message').css('display', 'block');
            $('#message').html('Invalid Email Address');
            $('#message').addClass('alert-danger');

        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.manualpayment.fetchUser') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        //console.log(data);   


                        if (data.status == 1) {

                            //  	$('#loader').hide();
                            //  	$('#message').hide();

                            //  	swal("Success!", "Created Successfully", "success");

                            // $('#package_id').val('');

                            window.location.href = '/admin/manualpayment/brintmanual/' +
                                data.user;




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









    function FetchCalender(package_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.brint.fetchbatches')}}",
            method: "POST",
            data: {
                package_id: package_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);
                var option = '<option value="">Select</option>';
                $('#calender_id').empty();
                if (data == '') {
                    $('#calender_id').html('<option value="">No Record Found</option>');
                } else {

                    $('#calender_id').append(option);
                    $.each(data, function(i, value) {

                        let start_date = new Date(value.starting_date);
                        var starting_date = start_date.toLocaleString('en-us', {
                            day: 'numeric',
                            month: 'short',
                            year: 'numeric'
                        });

                        let end_date = new Date(value.ending_date);
                        var ending_date = end_date.toLocaleString('en-us', {
                            day: 'numeric',
                            month: 'short',
                            year: 'numeric'
                        });

                        var calender_id = '<option value="' + value.calender_id + '">' +
                            value.batch_name + ' (' + starting_date + ' - ' + ending_date +
                            ')</option>';
                        //$('#calender_id').html(option);
                        $('#calender_id').append(calender_id);
                    });

                }

            }

        })

    }







    $("#package_id").keyup(function() {

        var package_id = $(this).val();

        FetchCalender(package_id);

    });

    $("#package_id").bind("change keyup", function(event) {
        var package_id = $(this).val();

        FetchCalender(package_id);

    });






    function FetchUsers(cohort_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.badge.fetchUsers')}}",
            method: "POST",
            data: {
                cohort_id: cohort_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);
                var option = '<option value="">Select</option>';
                $('#user_id').empty();
                if (data == '') {
                    $('#user_id').html('<option value="">No Record Found</option>');
                } else {

                    $('#user_id').append(option);
                    $.each(data, function(i, value) {



                        var user_id = '<option value="' + value.id + '">' + value.name +
                            '</option>';
                        //$('#user_id').html(option);
                        $('#user_id').append(user_id);
                    });

                }

            }

        })

    }







    $("#calender_id").keyup(function() {

        var cohort_id = $(this).val();

        FetchUsers(cohort_id);

    });

    $("#calender_id").bind("change keyup", function(event) {
        var cohort_id = $(this).val();

        FetchUsers(cohort_id);

    });





















});
</script>


@endsection