@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Payment Reminder</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Create</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.payment.reminder.index')}}">View Record</a></li>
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
						  <h4 class="box-title" style="color: #fff;">Create</h4>
						</div> -->
                        <div class="box-body">



                            <form id="create_payment_reminder" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}


                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Packages
                                                <i style="color:green;">*</i></label>
                                            <select class="form-control" name="package_id" id="package_id">
                                                <option value="">Select</option>
                                                @foreach($packages as $pac)
                                                <option value="{{$pac->package_id}}">{{$pac->p_name}} -
                                                    ({{$pac->total_orders}})</option>
                                                @endforeach
                                            </select>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Cohorts <i
                                                    style="color:green;">*</i></label>
                                            <select class="form-control" name="calender_id" id="calender_id">
                                                <option value="">Select</option>

                                            </select>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="control-label" style="font-weight: 500; color: #000;">Message <i
                                                style="color:green;">*</i></label>
                                        <textarea class="form-control" id="msg" name="msg" rows="" cols=""></textarea>
                                        <small style="color: #000; font-weight: 500;">
                                            <br />
                                            <h5>Below are tags you can use ;</h5>
                                            <br />
                                            <h3>Name: <font color="red">{name}</font>, Package name: <font color="red">
                                                    {package}</font>, Cohort
                                                name: <font color="red">{cohort}</font>, Total
                                                amount: <font color="red">{total_amount}</font>, Amount paid: <font
                                                    color="red">{amount_paid}</font>, Balance: <font color="red">
                                                    {balance}</font>,
                                                Order date: <font color="red">{order_date}</font>, Cohort starting date:
                                                <font color="red">{cohort_starting_date}</font>,
                                                Cohort ending date: <font color="red">{cohort_ending_date}</font>
                                            </h3>

                                        </small>
                                    </div>







                                    <div>
                                        <div class="loader"></div>
                                        <button class="btn btn-success btn-md" type="submit">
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
CKEDITOR.replace('msg');
</script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();



    $('#create_payment_reminder').on('submit', function(event) {



        event.preventDefault();

        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }


        var package_id = $('#package_id').val();
        var calender_id = $('#calender_id').val();
        var msg = $('#msg').val();





        if (package_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Package Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (calender_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Calender Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (msg == '') {

            $('#message').css('display', 'block');
            $('#message').html('Message Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.payment.reminder.upload') }}",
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

                            swal("Success!", "Created Successfully", "success");
                            window.location.reload();

                            $('#package_id').val('');
                            $('#calender_id').val('');
                            CKEDITOR.instances['msg'].setData('');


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












    $("#package_id").keyup(function() {

        var package_id = $(this).val();

        FetchCalender(package_id);

    });

    $("#package_id").bind("change keyup", function(event) {
        var package_id = $(this).val();

        FetchCalender(package_id);

    });







    function FetchCalender(package_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.payment.reminder.getCohorts')}}",
            method: "POST",
            data: {
                package_id: package_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);
                var option = '<option value="">Select a Cohort</option>';
                $('#calender_id').empty();
                if (data == '') {
                    $('#calender_id').html('<option value="">No Record Found</option>');
                } else {

                    $('#calender_id').append(option);
                    $.each(data, function(i, value) {



                        var calender_id = '<option value="' + value.calender_id + '">' +
                            value.batch_name + ' - (' + value.total_orders + ')</option>';
                        //$('#calender_id').html(option);
                        $('#calender_id').append(calender_id);
                    });

                }

            }

        })

    }






});
</script>


@endsection