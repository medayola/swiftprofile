<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="{{asset('images/favicon.png') }}">
    <title>SwiftProfile - Forget Password </title>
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
                                <h2 class="text-primary fw-600">{{ __('Reset Password') }}</h2>
                                <!-- <p class="mb-0 text-fade">Sign in to continue to swiftprofile.</p> -->
                            </div>
                            <div class="p-40">
                                <form id="email_form" method="POST" enctype="multipart/form-data">
                                    @if (session('status'))
                                    <div class="alert alert-success" role="alert">
                                        {{ session('status') }}
                                    </div>
                                    @endif

                                    @if ($errors->has('email'))
                                    <div class="alert alert-danger" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </div>
                                    @endif

                                    {{ csrf_field() }}
                                    <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                                        <label for="email"
                                            class="col-form-label text-md-right">{{ __('E-Mail Address') }}</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text bg-transparent"><i
                                                    class="text-fade ti-user"></i></span>
                                            <input type="email" class="form-control ps-15 bg-transparent"
                                                placeholder="Email Address" id="email" name="email"
                                                value="{{ old('email') }}">


                                        </div>



                                    </div>


                                    <div class="row">

                                        <div class="col-12 text-center">
                                            <button type="submit"
                                                class="btn btn-primary w-p100 mt-10">{{ __('Send Password Reset Link') }}</button>
                                        </div>
                                        <!-- /.col -->
                                    </div>
                                </form>
                                <div class="text-center">
                                    <p class="mt-15 mb-0 text-fade">Back to login page? <a href="/login"
                                            class="text-primary ms-5">Login</a></p>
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
    <script src="{{asset('src/js/vendors.min.js') }}"></script>
    <script src="{{asset('src/js/pages/chat-popup.js') }}"></script>
    <script src="{{asset('assets/icons/feather-icons/feather.min.js') }}"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script type="text/javascript">
    $(document).ready(function() {


        function validateEmail(email) {
            var re = /\S+@\S+\.\S+/;
            return re.test(email);
        }

        var _tokens = $('input[name=_token]').val();



        $('#email_form').on('submit', function(event) {

            event.preventDefault();


            var email = $('#email').val();


            if (email == '') {

                $('#message').css('display', 'block');
                $('#message').html('');
                $('#message').addClass('alert-danger');

                swal("Error!",
                    "Email Field Must not be empty",
                    "error");

            } else if (validateEmail(email) == false) {
                swal("Error!",
                    "Invalid Email Address",
                    "error");
            } else {


                if (confirm("Are you sure?")) {

                    $('#message').css('display', 'block');
                    $('#message').html('processing.........');
                    $('#message').addClass('alert-success');

                    $('#loader').show();
                    $.ajax({
                        url: "{{ route('main.resetPassword') }}",
                        method: "POST",
                        data: new FormData(this),
                        dataType: 'JSON',
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function(data) {

                            // console.log(data);


                            if (data == 1) {

                                $('#loader').hide();
                                $('#message').hide();

                                swal("Success!",
                                    "A reset link has been sent to your email address.",
                                    "success");



                                $('#email').val('');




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
</body>


</html>