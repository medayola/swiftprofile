<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="{{asset('images/favicon.png') }}">
    <title>SwiftProfile - User Sign Up </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Vendors Style-->
    <link rel="stylesheet" href="{{asset('src/css/vendors_css.css') }}">

    <!-- Style-->
    <link rel="stylesheet" href="{{asset('src/css/style.css') }}">
    <link rel="stylesheet" href="{{asset('src/css/skin_color.css') }}">

</head>

<body class="hold-transition theme-primary bg-img"
    style="background-image: url(../../../main/assets/img/ai-solution/banner/banner-bg.jpg)">

    <div class="container h-p100">
        <div class="row align-items-center justify-content-md-center h-p100">

            <div class="col-12">
                <div class="row justify-content-center g-0">
                    <div class="col-lg-5 col-md-5 col-12">
                        <div class="bg-white rounded10 shadow-lg">
                            <div class="content-top-agile p-20 pb-0">
                                <h2 class="text-primary fw-600">User Sign Up</h2>
                                <p class="mb-0 text-fade">Sign in to continue to swiftprofile.</p>
                            </div>
                            <div class="p-40">
                                <div class="alert alert-success" id="alert_success" style="display: none;"></div>
                                <div class="alert alert-danger" id="alert_danger" style="display: none;"></div>
                                <form id="registration_form" method="POST" enctype="multipart/form-data">

                                    @if ($errors->has('name'))
                                    <div class="alert alert-danger">{{ $errors->first('name') }}</div>

                                    @endif

                                    @if ($errors->has('email'))
                                    <div class="alert alert-danger">{{ $errors->first('email') }}</div>

                                    @endif

                                    @if ($errors->has('phone_no'))
                                    <div class="alert alert-danger">{{ $errors->first('phone_no') }}</div>

                                    @endif

                                    @if ($errors->has('country_name'))
                                    <div class="alert alert-danger">{{ $errors->first('country_name') }}</div>

                                    @endif


                                    @if ($errors->has('password'))
                                    <div class="alert alert-danger">{{ $errors->first('password') }}</div>

                                    @endif

                                    {{ csrf_field() }}

                                    <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                                        <div class="input-group mb-3">
                                            <span class="input-group-text bg-transparent"><i
                                                    class="text-fade ti-user"></i></span>
                                            <input type="text" class="form-control ps-15 bg-transparent"
                                                placeholder="Full Name" id="name" name="name" value="{{ old('name') }}">


                                        </div>


                                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text bg-transparent"><i
                                                        class="text-fade ti-email"></i></span>
                                                <input type="email" class="form-control ps-15 bg-transparent"
                                                    placeholder="Email Address" id="email" name="email"
                                                    value="{{ old('email') }}">


                                            </div>

                                        </div>



                                        <div class="form-group{{ $errors->has('phone_no') ? ' has-error' : '' }}">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text bg-transparent"><i
                                                        class="text-fade ti-headphone"></i></span>
                                                <input type="number" class="form-control ps-15 bg-transparent"
                                                    placeholder="Phone Number" id="phone_no" name="phone_no"
                                                    value="{{ old('phone_no') }}">


                                            </div>

                                        </div>


                                        <div class="form-group{{ $errors->has('country_name') ? ' has-error' : '' }}">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text bg-transparent"><i
                                                        class="text-fade ti-world"></i></span>
                                                <select class="form-control" id="country_name" name="country_name">

                                                    <!-- <option value="">Select Your Country</option>
                                                 <option value="GB">UK</option>
                                                  <option value="IE">IRELAND</option>
                                                   <option value="US">US</option>
                                                    <option value="CA">CANADA</option>

                                                    <option value="DE">Germany</option>
                                                    <option value="BE">Belgium</option>
                                                    <option value="NL">Netherlands</option>
                                                    <option value="EMEA Region">Other EMEA Region</option> -->


                                                </select>


                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text bg-transparent"><i
                                                        class="text-fade ti-user"></i></span>
                                                <input type="text" class="form-control ps-15 bg-transparent"
                                                    placeholder="Enter Referral Code" id="referred_by"
                                                    name="referred_by">


                                            </div>
                                            <!--  <small style="color: red; font-weight: 500;">Optional: enter who referred you referral code</small> -->
                                        </div>


                                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text  bg-transparent"><i
                                                        class="text-fade ti-lock"></i></span>
                                                <input type="password" class="form-control ps-15 bg-transparent"
                                                    placeholder="Password" id="password" name="password">


                                            </div>
                                        </div>



                                        <!-- <div class="form-group">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text  bg-transparent"><i
                                                        class="text-fade ti-lock"></i></span>
                                                <input type="password" class="form-control ps-15 bg-transparent"
                                                    placeholder="Password Again" id="password_confirmation"
                                                    name="password_confirmation">


                                            </div>
                                        </div> -->

                                        <!-- Online -->
                                        <div class="col-md-6">

                                            <div class="g-recaptcha"
                                                data-sitekey="6LeqoVoeAAAAABjeBBhiuUwF6J7TgnxXOGV9XkHJ"></div>
                                        </div>

                                        <!-- Local -->
                                        <!-- <div class="col-md-6">

                                            <div class="g-recaptcha"
                                                data-sitekey="6Le0p1oeAAAAAGPNV77xWfSwywe42sRuJaas6kEv"></div>
                                        </div> -->

                                        <div class="row">

                                            <!-- /.col -->
                                            <div class="col-12 text-center">
                                                <button type="submit" class="btn btn-primary w-p100 mt-10">SIGN
                                                    UP</button>
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                </form>
                                <div class="text-center">
                                    <p class="mt-15 mb-0 text-fade">Already have an account? <a href="/login"
                                            class="text-primary ms-5">Sign In</a> | Back to <a href="/"
                                            class="text-primary ms-5">Home Page</a></p>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Vendor JS -->
    <script type="text/javascript" src="{{asset('js/app.js')}}"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="{{asset('src/js/vendors.min.js') }}"></script>
    <script src="{{asset('src/js/pages/chat-popup.js') }}"></script>
    <script src="{{asset('assets/icons/feather-icons/feather.min.js') }}"></script>
    <script type="text/javascript">
    $(document).ready(function() {

        //alert('okay');
        var _tokens = $('input[name=_token]').val();

        getCountries();

        function getCountries() {


            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('main.fetchcountries')}}",
                method: "POST",
                data: {
                    _tokens: _tokens
                },
                success: function(data) {

                    //console.log(data);

                    $('#country_name').empty();

                    var e_option = '<option value="">Select Country</option>';
                    $('#country_name').append(e_option);
                    $.each(data, function(i, value) {

                        var country_name = '<option value="' + value.abbr + '">' + value
                            .country_name + '</option>';
                        $('#country_name').append(country_name);


                    });



                }

            })

        }








        function validateEmail(email) {
            var re = /\S+@\S+\.\S+/;
            return re.test(email);
        }



        $('#registration_form').on('submit', function(event) {

            event.preventDefault();


            var name = $('#name').val();
            var email = $('#email').val();
            var phone_no = $('#phone_no').val();
            var country_name = $('#country_name').val();
            var password = $('#password').val();
            // var password_confirmation = $('#password_confirmation').val();
            var s_key = '6LeqoVoeAAAAAM1ASY-3ieS7CnEP129LXL_FWfCW'; //online
            //var s_key = '6Le0p1oeAAAAALS7C2GS9LVIMjK09Rr-GBDKI00W'; //local
            var res = $('#g-recaptcha-response').val();

            // else if (password_confirmation == '') {

            //     $('#alert_danger').show();
            //     $('#alert_danger').html('Password Again field is required!');
            // } else if (password != password_confirmation) {

            //     $('#alert_danger').show();
            //     $('#alert_danger').html('Password do not match!');
            // }



            if (name == '') {
                $('#alert_danger').show();
                $('#alert_danger').html('Please, Kindly Enter Your Name.');
                //alert('oka');
            } else if (email == '') {

                $('#alert_danger').show();
                $('#alert_danger').html('Please, Kindly Enter Your Email Address.');

            } else if (validateEmail(email) == false) {

                $('#alert_danger').show();
                $('#alert_danger').html('Please, Kindly Enter Valid Email Address.');


            } else if (phone_no == '') {

                $('#alert_danger').show();
                $('#alert_danger').html('Please, Kindly Enter Your Phone Number.');

            } else if (country_name == '') {

                $('#alert_danger').show();
                $('#alert_danger').html('Please, Kindly Select Your Country.');

            } else if (password == '') {

                $('#alert_danger').show();
                $('#alert_danger').html('Password field is required!');
            } else if (res == '') {

                $('#alert_danger').show();
                $('#alert_danger').html('RECAPTCHA field is required!!');
            } else {
                $('#alert_danger').hide();
                $('#alert_success').show();
                $('#alert_success').html('<i>Processing......</i>');

                $.ajax({
                    url: "{{ route('main.signup') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        console.log(data);

                        if (data == 1) {

                            $('#alert_success').show();
                            $('#alert_success').html(
                                '<i>Success !.</i>');
                            // $('#name').val('');
                            // $('#phone_no').val('');
                            // $('#email').val('');
                            // $('#password').val('');
                            window.location.href = "/user/dashboard";

                        } else {

                            $('#alert_danger').show();
                            $('#alert_danger').html(data);

                        }


                    }

                })



            }










        });





    });
    </script>

</body>


</html>