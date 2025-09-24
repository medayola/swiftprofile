@extends('layouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Package</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{$package->p_name}}</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>


        <input type="hidden" name="code" id="code" value="{{$code}}">
        <input type="hidden" name="rate" id="rate" value="{{$rate}}">
        <input type="hidden" name="symbol" id="symbol" value="{{$symbol}}">

<input type="hidden" name="course" id="course" value="{{$package->p_name}}">



        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-8">
                    @if($overview->file_type == 'image')
                    <img src="{{$overview->file_name}}">
                    <!-- <img src="{{asset('images/product_images/'.$overview->file_name)}}"> -->
                    @else

                    @endif


                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home"
                                aria-selected="true">Course Overview</button>
                            <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile"
                                aria-selected="false">Format</button>
                            <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-contact" type="button" role="tab" aria-controls="nav-contact"
                                aria-selected="false">Course Outline</button>

                            <button class="nav-link" id="nav-payment-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-payment" type="button" role="tab" aria-controls="nav-payment"
                                aria-selected="false">Payment Options</button>
                            <button class="nav-link" id="nav-outcome-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-outcome" type="button" role="tab" aria-controls="nav-outcome"
                                aria-selected="false">Learning Outcomes</button>

                        </div>
                    </nav>
                    <br />
                    <div class="tab-content" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                            aria-labelledby="nav-home-tab" style="">{!! $overview->course_overview !!}</div>
                        <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                            {!! $overview->format !!}</div>
                        <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                            {!! $overview->course_outline !!}</div>


                        <div class="tab-pane fade" id="nav-payment" role="tabpanel" aria-labelledby="nav-payment-tab">
                            {!! $overview->fee_and_payment !!}</div>
                        <div class="tab-pane fade" id="nav-outcome" role="tabpanel" aria-labelledby="nav-outcome-tab">
                            {!! $overview->learning_outcome !!}</div>


                    </div>






                </div>
                <div class="col-md-4">
                    <div>
                        <p style="margin-bottom: 10px;"><b>Title</b></p>
                        <p>{{$package->p_name}}</p>
                    </div>
                    <div>
                        <p style="margin-bottom: 10px;"><b>Location</b></p>
                        <p>Online</p>
                    </div>
                    <div>
                        <p style="margin-bottom: 10px;"><b>Duration</b></p>
                        <p>{{$overview->duration}}</p>
                    </div>
                    <!-- 
            ///////////////////////////////// -->
                    <div style="margin-bottom: 50px;">

                        <p style="margin-bottom: 10px;"><b>Price</b></p>
                        <p>{{$symbol}}{{number_format(ceil($package->p_price * $rate))}} @if($package->p_old_price ==
                            '') @else
                            <sup>{{$symbol}}<s>{{number_format(ceil($package->p_old_price * $rate))}}</s></sup> @endif
                        </p>

                    </div>

                    @if(count($calenders) > 0)
                    <div style="margin: 0px!important;">
                        <h6><b>UPCOMING TRAININGS</b></h6>
                        <hr style="border-top: 2px solid red;" />
                        <h5>
                            <!-- UPCOMING COHORTS --> {{$package->p_name}}
                        </h5>
                    </div>
                    <ul class="list-unstyled">

                        @foreach($calenders as $cal)
                        <li class="media">
                            <div class="card border-primary text-center date">
                                <div class="card-heading month">
                                    <span class="card-title strong">
                                        {{strtoupper(date('M',strtotime($cal->starting_date)))}}
                                    </span>
                                </div>
                                <div class="card-body day text-danger">
                                    {{strtoupper(date('d',strtotime($cal->starting_date)))}}
                                </div>
                            </div>
                            <div class="media-body">
                                <!--  <h5 class="mt-0 mb-1">{{$cal->p_name}}</h5> -->
                                <i class="fa fa-hourglass-start"></i> Start Date:
                                {{date('d M, Y',strtotime($cal->starting_date))}} <br />
                                <p style="margin-top: 10px; margin-left: 2px;"><b>Classes:</b></p>
                                @foreach($cal->times as $time)

                                <tr>
                                    <td><i class="fa fa-clock"></i> {{$time->day_name}},
                                        {{date('h:i A',strtotime($time->starting_time))}} -
                                        {{date('h:i A',strtotime($time->ending_time))}}<br />
                                    </td>
                                </tr>
                                @endforeach
                            </div>
                        </li>
                        @endforeach

                    </ul>
                    @else

                    @endif


                    @if (Session::has('success'))
                    <div class="alert alert-success text-center">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                        <p>{{ Session::get('success') }}</p>
                    </div>
                    <?php Session::forget('success'); ?>
                    @endif


                    @if (Session::has('error'))
                    <div class="alert alert-danger text-center">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                        <p>{{ Session::get('error') }}</p>
                    </div>
                    <?php Session::forget('error'); ?>
                    @endif

                    <br />
                    <br />
                    @if($package->p_price == 0)
                    <h6 id="Free">FREE REGISTRATION</h6>
                    <hr style="border-top: 2px solid red;" />
                  
                    <form role="form" method="POST" action="{!! URL::to('user/freebtntregistration') !!}">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <label for="control-label" style="font-weight: 500; color: #000;">Cohort</label>
                            <select id="calender_id" name="calender_id" class="form-control" required>
                                <option value="">Select</option>
                                @foreach($calenders as $cals)
                                <option value="{{$cals->calender_id}}">{{$cals->batch_name}}</option>
                                @endforeach
                            </select>
                            <small style="color: #fff; font-weight: 500;"></small>
                        </div>

                       

                        <input type="hidden" name="package_id" id="package_id" value="{{$package->package_id}}">

                        <div>
                            <button class="btn btn-success btn-md " type="submit">Apply for free</button>
                        </div>

                    </form>
             

                    @else
                    <h6 id="Enroll">REGISTRATION</h6>
                    <hr style="border-top: 2px solid red;" />
                    <center>
                       <div>
                            <button class="btn btn-success btn-sm" id="registration_form">Register Now</button>
                        </div> 
                        <!-- <h5>For payment, kindly email us at <a href="mailto:payment@swiftprofile.com" class="text-primary">payment@swiftprofile.com</a></h5>  -->
                    </center>
                    
                    <br />
                    <p>Payments confirms your interest and registration for our {{$package->p_name}} courses.</p>
                    <p>Please see Payments options for our flexible payment methods.</p>
                    <p>pay 50% of the fees now and pay the rest later.</p>

                    @endif

                </div>

            </div>
        </section>
        <!-- /.content -->




















    </div>
</div>
<!-- /.content-wrapper -->
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript" src="{{asset('js/time.js')}}"></script>
<script type="text/javascript">
$(document).ready(function() {

    function addCommas(nStr) {

        nStr += '';
        x = nStr.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + ',' + '$2');
        }
        return x1 + x2;
    }

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


    var code = $('#code').val();
    var rate = $('#rate').val();
    var symbol = $('#symbol').val();


    var _tokens = $('input[name=_token]').val();

    locationChanger();


    $('#registration_form').click(function(event) {

        var package_id = $('#package_id').val();

        FetchCalende(package_id);
        $('#BrintRegModal').show();


    });




    $('#close_up_brint_reg').click(function() {

        $('#BrintRegModal').hide();

    });




    function FetchCalende(package_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('user.fetchcalender')}}",
            method: "POST",
            data: {
                package_id: package_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);
                var option = '<option value="">Choose Your Preferred Date</option>';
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
                            starting_date + ' - ' + ending_date + '</option>';
                        //$('#calender_id').html(option);
                        $('#calender_id').append(calender_id);
                    });

                }

            }

        })

    }






    function FetchTime(calender_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('user.fetchtime')}}",
            method: "POST",
            data: {
                calender_id: calender_id,
                _tokens: _tokens
            },
            success: function(data) {

                // console.log(data);
                var option = '<option value="">Select Your Preferred Time</option>';
                $('#time_id').empty();
                if (data == '') {
                    $('#time_id').html('<option value="">No Record Found</option>');
                } else {

                    //$('#time_id').append(option);
                    $.each(data, function(i, value) {

                        var time_id = '<option value="' + value.calender_time_id + '">' +
                            value.starting_time + ' - ' + value.ending_time + ' (' + value
                            .day_name + ')</option>';

                        $('#time_id').append(time_id);
                    });

                }

            }

        })

    }



    $("#calender_id").keyup(function() {
        var calender_id = $(this).val();

        FetchTime(calender_id);

    });

    $("#calender_id").bind("change keyup", function(event) {
        var calender_id = $(this).val();

        FetchTime(calender_id);

    });





    function locationChanger() {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.locationChanger')}}",
            method: "POST",
            data: {
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

            }

        })

    }





///////////////

$('#paymentEmailBtn').click(function(event){
    event.preventDefault();
    var course = $('#course').val();

   if (confirm("Are you sure ?")) {

    $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.core.manual.payment.email')}}",
            method: "POST",
            data: {
                _tokens: _tokens,course:course
            },
            success: function(data) {

                console.log(data);



                if (data == 1) {

                    $('#BrintRegModal').hide();
                    swal("Success!",
                                    "Sent, You will get a from us response shortly. Thanks.",
                                    "success");
                }else{

                     swal("Error!", data, "error");
                }



            }

        })


   }
});    





});
</script>

@include('MainInc.brint_reg')
@endsection