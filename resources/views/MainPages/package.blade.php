@extends('MainLayouts.app')
@section('header')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
@endsection
@section('content')

<!-- Start Page Title Area -->
<div class="page-title-area">
    <div class="container">
        <div class="page-title-content">
            <h2>{{$package->p_name}}</h2>
            <ul>
                <li><a href="/">Home</a></li>
                <li>Package Details</li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Title Area -->




<input type="hidden" name="code" id="code" value="{{$code}}">
<input type="hidden" name="rate" id="rate" value="{{$rate}}">
<input type="hidden" name="symbol" id="symbol" value="{{$symbol}}">

<input type="hidden" name="course" id="course" value="{{$package->p_name}}">





<!-- Start Product Details Area -->
<section class="product-details-area ptb-110">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 col-md-12">
                <div class="product-details-desc">
                    <h3>{{$package->p_name}}</h3>

                    <div class="price">
                        <span class="new-price">{{$symbol}}{{number_format(ceil($package->p_price * $rate))}}</span>
                        @if($package->p_old_price ==
                        '') @else<span class="old-price">{{$symbol}}{{number_format(ceil($package->p_old_price *
                            $rate))}}</span>
                        @endif
                    </div>

                    <div class="product-review">

                        Location (<font color="green">Online</font>)
                    </div>
                    <div class="product-review">
                        <h6>Duration</h6>
                        <p>{{$overview->duration}}</p>
                    </div>




                    @if(count($calenders) > 0)
                    <div style="margin: 0px!important;">
                        <h6>UPCOMING TRAININGS</h6>
                        <hr style="border-top: 2px solid red;" />
                        <h5><b>UPCOMING EVENTS</b></h5>
                    </div>
                    <ul class="list-unstyled product-review">

                        @foreach($calenders as $cal)
                        <li class="media my-4">
                            <div class="card border-primary text-center date" style="margin-right: 20px !important;">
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
                                <h6 class="mt-0 mb-1">{{$cal->p_name}}</h6>
                                <i class="fa fa-hourglass-start"></i> Start Date:
                                {{date('M d, Y',strtotime($cal->starting_date))}} <br />
                                <p><b>Classes:</b></p>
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
                    <div class="billing-details">
                    <form role="form" id="payment-form" method="POST" action="{!! URL::to('user/freebtntregistration') !!}">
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
                            @guest
                            <a href="/user/package/login/{{$package->p_name}}" class="btn btn-sm btn-primary">Login</a>
                            @else
                            <button class="btn btn-success btn-md " type="submit">Apply for free</button>
                            @endif
                        </div>

                    </form>
                </div>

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

            <div class="col-lg-7 col-md-12">
                <div class="product-details-image">
                    <!-- <img src="/main/assets/img/shop/3.jpg" alt="image"> -->

                    @if($overview->file_type == 'image')
                    <img src="{{$overview->file_name}}">
                    <!-- <img src="{{asset('images/product_images/'.$overview->file_name)}}"> -->
                    @else

                    @endif

                </div>
            </div>

            <div class="col-lg-12 col-md-12">
                <div class="tab products-details-tab">
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <ul class="tabs">
                                <li><a href="#">
                                        <div class="dot"></div> Course Overview
                                    </a></li>

                                <li><a href="#">
                                        <div class="dot"></div> Course
                                        Format
                                    </a></li>

                                <li><a href="#">
                                        <div class="dot"></div> Course
                                        Outline
                                    </a></li>

                                <li><a href="#">
                                        <div class="dot"></div> Payment
                                        Options

                                    </a></li>

                                <li><a href="#">
                                        <div class="dot"></div> Learning
                                        Outcomes

                                    </a></li>
                            </ul>
                        </div>

                        <div class="col-lg-12 col-md-12">
                            <div class="tab_content">
                                <div class="tabs_item">
                                    <div class="products-details-tab-content">
                                        <p>{!! $overview->course_overview !!}</p>
                                    </div>
                                </div>

                                <div class="tabs_item">
                                    <div class="products-details-tab-content">
                                        {!!
                                        $overview->format !!}
                                    </div>
                                </div>

                                <div class="tabs_item">
                                    <div class="products-details-tab-content">
                                        {!!
                                        $overview->course_outline !!}
                                    </div>
                                </div>

                                <div class="tabs_item">
                                    <div class="products-details-tab-content">
                                        {!!
                                        $overview->fee_and_payment !!}
                                    </div>
                                </div>

                                <div class="tabs_item">
                                    <div class="products-details-tab-content">
                                        {!!
                                        $overview->learning_outcome !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
<!-- End Product Details Area -->




<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
</script>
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


    locationChanger();

    $('#registration_form').click(function(event) {

        event.preventDefault();

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.isOnline')}}",
            method: "POST",
            data: {
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                if (data == 1) {

                    var package_id = $('#package_id').val();
                    FetchCalende(package_id);
                    locationChanger();
                    $('#BrintRegModal').show();

                } else {
                    $('#LoginModal').show();
                }

            }

        })

    });


    $('#close_up_login').click(function() {

        $('#LoginModal').hide();

    });

    $('#close_up_register').click(function() {

        $('#RegisterModal').hide();

    });

    $('#close_up_brint_reg').click(function() {

        $('#BrintRegModal').hide();

    });

    var _tokens = $('input[name=_token]').val();



    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }




    $('#login_cart').click(function(event) {

        event.preventDefault();

        var p_name = $('#p_name').val();
        var p_cat_id = $('#p_cat_id').val();

        var login_email = $('#login_email').val();
        var login_password = $('#login_password').val();

        if (login_email == '') {

            swal("Error!", "Enter Email Address", "error");
        } else if (validateEmail(login_email) == false) {

            swal("Error!", "Enter Valid Email Address", "error");
        } else if (login_password == '') {

            swal("Error!", "Enter Your Password", "error");

        } else {


            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('main.logMeIn')}}",
                method: "POST",
                data: {
                    login_email: login_email,
                    login_password: login_password,
                    _tokens: _tokens
                },
                success: function(data) {

                    //console.log(data);

                    if (data == 1) {

                        swal("Success!",
                            "Logged in successfully, you can now add to your cart.",
                            "success");
                        $('#login_email').val('');
                        $('#login_password').val('');
                        $('#LoginModal').hide();

                        var package_id = $('#package_id').val();
                        FetchCalende(package_id);
                        locationChanger();
                        $('#BrintRegModal').show();


                    } else {

                        swal("Error!", data, "error");
                    }

                }

            })


        }



    });






    $('#open_register_cart').click(function() {

        $('#LoginModal').hide();
        $('#RegisterModal').show();

    });


    $('#open_login_cart').click(function() {

        $('#LoginModal').show();
        $('#RegisterModal').hide();

    });






    $('#register_cart').click(function(event) {

        event.preventDefault();


        var p_name = $('#p_name').val();
        var p_cat_id = $('#p_cat_id').val();

        var register_name = $('#register_name').val();
        var register_phone_no = $('#register_phone_no').val();
        var register_email = $('#register_email').val();
        var register_password = $('#register_password').val();
        var register_country_name = $('#register_country_name').val();
        // var register_password_again = $('#register_password_again').val();

        //    else if (register_password_again == '') {

        //         swal("Error!", "Enter Password Again", "error");

        //     } else if (register_password_again != register_password) {

        //         swal("Error!", "Password Not Match!!!", "error");

        //     }
        var referred_by = $('#referred_by').val();

        if (register_name == '') {
            swal("Error!", "Enter Your Full Name", "error");
        } else if (register_email == '') {

            swal("Error!", "Enter Email Address", "error");
        } else if (validateEmail(register_email) == false) {

            swal("Error!", "Enter Valid Email Address", "error");
        } else if (register_phone_no == '') {

            swal("Error!", "Enter Your Phone Number", "error");
        } else if (register_country_name == '') {

            swal("Error!", "Select Your Country", "error");
        } else if (register_password == '') {

            swal("Error!", "Enter Password", "error");

        } else {



            swal({
                title: "Are you sure?",
                text: "",
                icon: "warning",
                buttons: [
                    'No, cancel it!',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function(isConfirm) {
                if (isConfirm) {


                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{route('main.RegisterMe')}}",
                        method: "POST",
                        data: {
                            referred_by: referred_by,
                            register_name: register_name,
                            register_email: register_email,
                            register_phone_no: register_phone_no,
                            register_country_name: register_country_name,
                            register_password: register_password,
                            _tokens: _tokens
                        },
                        success: function(data) {

                            //console.log(data);

                            if (data == 1) {

                                swal("Success!",
                                    "Registered in successfully, you can now add to your cart.",
                                    "success");

                                $('#register_name').val('');
                                $('#register_phone_no').val('');
                                $('#register_email').val('');
                                $('#register_password').val('');
                                $('#register_country_name').val('');
                                // $('#register_password_again').val('');
                                $('#referred_by').val('');
                                $('#RegisterModal').hide();

                                var package_id = $('#package_id').val();
                                FetchCalende(package_id);
                                locationChanger();
                                $('#BrintRegModal').show();




                            } else {

                                swal("Error!", data, "error");
                            }

                        }

                    })



                } else {
                    swal("Cancelled", "No data was sent to database", "info");
                }
            })



        }



    });










    $("#move_resume").click(function() {
        $('html,body').animate({
                scrollTop: $(".packaging").offset().top
            },
            'slow');

        $('#p_cat_id').val(2);
        fetchPackages("", 2);
    });



    $("#move_brint").click(function() {
        $('html,body').animate({
                scrollTop: $(".packaging").offset().top
            },
            'slow');

        $('#p_cat_id').val(1);
        fetchPackages("", 1);
    });





    $("#move_prep").click(function() {
        $('html,body').animate({
                scrollTop: $(".packaging").offset().top
            },
            'slow');

        $('#p_cat_id').val(3);
        fetchPackages("", 3);
    });





    $("#move_consulting").click(function() {
        $('html,body').animate({
                scrollTop: $(".packaging").offset().top
            },
            'slow');

        $('#p_cat_id').val(4);
        fetchPackages("", 4);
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
@include('MainInc.login')
@include('MainInc.testify')
@include('MainInc.register')
@include('MainInc.brint_reg')
@endsection