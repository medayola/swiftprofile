@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Assign a Cohort</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Create</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.facilitator.assigned.cohort')}}">View</a></li>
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
                        <div class="box-header with-border">
                            <a href="{{route('admin.facilitator.assigned.cohort')}}"
                                class="btb btn-success btn-sm right">Record <i class="fa fa-book"></i></a>
                        </div>
                        <div class="box-body">



                            <form id="assign_cohort" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}



                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Facilitator</label>
                                            <select name="facilitator_id" id="facilitator_id" class="form-control">
                                                <option value="">Select a Facilitator</option>
                                                @foreach($facilitators as $fa)
                                                <option value="{{$fa->id}}">{{$fa->name}} : {{$fa->job_title}}
                                                    ({{$fa->currency}})</option>
                                                @endforeach
                                            </select>

                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Package</label>
                                            <select class="form-control" id="package_id" name="package_id">
                                                <option value="">Select a Package</option>
                                                @foreach($packages as $pac)
                                                <option value="{{$pac->package_id}}">{{$pac->p_name}}</option>
                                                @endforeach
                                            </select>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>



                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Cohort /
                                                Batch</label>
                                            <select class="form-control" id="calender_id" name="calender_id">
                                                <option value="">Select</option>

                                            </select>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Amount</label>
                                            <input type="number" name="amount" id="amount" class="form-control"
                                                placeholder="Enter Expected Amount">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                </div>






                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-success btn-sm" type="submit" value="Assign">
                                        <i class="fa fa-plus-circle fa-lg"></i> Assign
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
CKEDITOR.replace('desc');
</script>
<script type="text/javascript">
$(document).ready(function() {

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

    var _tokens = $('input[name=_token]').val();



    $('#assign_cohort').on('submit', function(event) {

        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        event.preventDefault();

        var facilitator_id = $('#facilitator_id').val();
        var calender_id = $('#calender_id').val();
        var package_id = $('#package_id').val();
        var amount = $('#amount').val();





        if (facilitator_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Facilitator Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (package_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Package Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (calender_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Cohort Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (amount == '') {

            $('#message').css('display', 'block');
            $('#message').html('Amount Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (amount == 0) {

            $('#message').css('display', 'block');
            $('#message').html('Amount Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.facilitator.cohort.assign.upload') }}",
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

                            swal("Success!", "Assigned Successfully", "success");


                            $('#facilitator_id').val('');
                            $('#package_id').val('');
                            $('#calender_id').val('');
                            $('#amount').val('');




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
            url: "{{route('admin.facilitator.fetch.cohort')}}",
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



















});
</script>


@endsection