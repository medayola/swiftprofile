<!doctype html>
<html lang="zxx">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Links of CSS files -->
    <link rel="stylesheet" href="/main/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/main/assets/css/animate.min.css">
    <link rel="stylesheet" href="/main/assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="/main/assets/css/boxicons.min.css">
    <link rel="stylesheet" href="/main/assets/css/flaticon.css">
    <link rel="stylesheet" href="/main/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/main/assets/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="/main/assets/css/magnific-popup.min.css">
    <link rel="stylesheet" href="/main/assets/css/nice-select.css">
    <link rel="stylesheet" href="/main/assets/css/meanmenu.css">
    <link rel="stylesheet" href="/main/assets/css/progresscircle.min.css">
    <link rel="stylesheet" href="/main/assets/css/odometer.min.css">
    <link rel="stylesheet" href="/main/assets/css/style.css">
    <link rel="stylesheet" href="/main/assets/css/responsive.css">
    <link rel="stylesheet" href="/main/assets/css/dark-style.css">

    <!-- Calendly link widget begin -->
    <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">

    <title>{{ config('app.name', 'SwiftProfile') }} | Ultimate platform to build strong profile for #Tech jobs in the
        UK, Ireland and Germany.</title>
    <!-- Favicon -->

    <!-- Plugin CSS -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{asset('images/favicon.png') }}">
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-214461273-1">
    </script>
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'UA-214461273-1');
    </script>
    <style type="text/css">
    .checked {
        color: orange;
    }
    </style>
    <!-- End -->
    <!-- JavaScript Bundle with Popper -->
    <!-- CSS only -->



    <style type="text/css">
    .scrs {
        height: 400px;
        overflow-y: auto;
    }

    @media (min-height: 500px) {
        .scrs {
            height: 600px;
        }
    }

    @media (min-height: 600px) {
        .scrs {
            height: 600px;
        }
    }


    .button {
        position: fixed;
        top: 300px;
        width: 100px;
        margin-left: 80%;
    }



    .card.date {
        margin: 0px;
        width: 60px;
        text-align: center;
    }

    .card.date .month {
        padding: 2px 0px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .card.date .day {
        padding: 3px 0px;
        font-weight: 700;
        font-size: 1.5em;
    }
    </style>
    <!-- End -->

</head>

<!-- ========== Body Starts ========== -->
<!-- Body Start -->

<body data-spy="scroll" data-target="#navbar" data-offset="98">

    <!-- Loading -->
    <div id="loading">
        <div class="load-circle"><span class="one"></span></div>
    </div>
    <!-- / -->



    <!-- 
<section class="page-title bg-cover bg-no-repeat" style="background-image: url(/static/img/home-banner.jpg);">
      <div class="container">
        <div class="pt-title">
          <h1 class="font-alt dark-color" style="color: grey;">TRTG</h1>
          <ol class="cs-breadcrumb">
              <li><a href="/">Home</a></li>
              <li class="active">Event</li>
          </ol>
        </div>
      </div>
    </section>
 -->


    <!-- <section class="section gray-bg" >-->
    <div class="" style="background: #f5f7fd;">

        <div class="row">
            <div class="col-md-4">

                <img src="{{asset('static/img/swift-logo.png') }}" title="" alt="">

            </div>
            <div class="col-md-4"></div>
            <div class="col-md-4">



                <img src="{{asset('static/img/trtg-logo.png') }}">

                <!--   <img src="https://trtglimited.com/wp-content/uploads/2019/11/logo-dark.png" title="" alt="" class="" style="margin-top: 20px;"> -->

            </div>
        </div>



    </div>
    <!-- </section> -->


    <section class="section gray-bg" style="margin-top: -30px;">
        <div class="container" style="margin-top: -25px;">

            <div class="row m-45px-b sm-m-25px-b justify-content-center">
                <div class="col-md-10 col-lg-11">
                    <div class="section-title text-center">
                        <h5 class="dark-color font-alt" style="margin-top: 20px !important; font-size:30px;">
                            SwiftProfile is inviting you to her maiden Break Into Tech Event</h5><br>
                        <h4 class="dark-color font-alt" style="font-size: 29px;">Theme</h4>
                        <p class="large-text" style="font-weight: 600; font-size: 24px;">Getting started in the UK and
                            Ireland's Information Technology(IT) Sector after postgraduate studies</p>
                    </div>
                </div> <!-- col -->
            </div>
            <div class="row">
                <div class="col-lg-4 md-p-30px-b">
                    <div class="box-shadow white-bg p-30px h-100">

                        <h4 class="dark-color font-alt m-20px-b">Event Details</h4>

                        <p><strong class="dark-color">Date</strong><br />Friday, 3 June 2022</p>
                        <p><strong class="dark-color">Time</strong><br />11:00 AM</p>
                        <p><strong class="dark-color">Location</strong><br />Zoom App</p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="contact-form white-bg p-30px box-shadow">
                        <h4 class="dark-color font-alt m-20px-b">REGISTRATION</h4>
                        <!-- <p>Registration is compulsory</p> -->
                        <form id="event_registration_form" method="POST" enctype="multipart/form-data">
                            <div class="alert" id="message" style="display: none;"></div>
                            {{ csrf_field() }}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input id="name" name="name" type="text" placeholder="Enter Your Name"
                                            class="form-xl form-control" required="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input id="email" type="email" placeholder="Enter Your Email Address"
                                            name="email" class="form-xl form-control" required="">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input id="school_name" type="text" placeholder="Enter Your School Name"
                                            name="school_name" class="form-xl form-control" required="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input id="phone_no" type="number" placeholder="Enter Your Phone number"
                                            name="phone_no" class="form-xl form-control" required="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <select class="form-xl form-control" id="country_name" name="country_name">



                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="send">
                                        <button class="m-btn m-btn-t-theme" type="submit" name="send">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- <div class="col-lg-2 md-p-30px-b"> -->
                <!--  <div class="box-shadow white-bg p-30px h-100">
              <h4 class="dark-color font-alt m-20px-b">Get In Touch</h4>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
              <p><strong class="dark-color">Address</strong><br/>301 The Greenhouse London, E2 8DY UK</p>
              <p><strong class="dark-color">Email</strong><br/>support@domain.com</p>
              <p><strong class="dark-color">Phone</strong><br/>+01 440 444 4526</p>
            </div> -->
                <!--    </div> -->

            </div>
        </div>
    </section>


    <!-- 
    =======================
    Our Team
    =======================
    -->
    <section class="section gray-bg" style="margin-top: -60px !important;">
        <div class="container">
            <div class="row m-45px-b sm-m-25px-b justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <div class="section-title text-center">
                        <h3 class="dark-color font-alt" style="font-size: 29px;">Our Speakers</h3>
                        <!--    <p class="large-text" style="font-weight: 600; font-size: 24px;">Theme: Getting started in the UK and Ireland's Information Technology(IT) Sector after postgraduate studies</p> -->
                    </div>
                </div> <!-- col -->
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 m-15px-tb">
                    <div class="our-team box-shadow">
                        <div class="img">
                            <img src="/static/img/sak.png" title="" alt="" width="320px;">
                            <!--  <ul class="social-icons">
                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                  <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                  <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                </ul> -->
                        </div>
                        <div class="team-info">
                            <h5 class="dark-color">SAK ADELEYE</h5>
                            <label>Program Manager, <span class="dark-color">Google</span></label>
                        </div>
                    </div>
                </div> <!-- col -->

                <div class="col-lg-3 col-md-6 col-sm-6 m-15px-tb">
                    <div class="our-team box-shadow">
                        <div class="img">
                            <img src="/static/img/keji.png" title="" alt="" width="320px;">
                            <!--  <ul class="social-icons">
                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                  <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                  <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                </ul> -->
                        </div>
                        <div class="team-info">
                            <h5 class="dark-color">KEJI BARUWA</h5>
                            <label>Growth & Market Lead, <span class="dark-color">Swiftprofile</span></label>
                        </div>
                    </div>
                </div> <!-- col -->

                <div class="col-lg-3 col-md-6 col-sm-6 m-15px-tb">
                    <div class="our-team box-shadow">
                        <div class="img">
                            <img src="/static/img/febi.png" title="" alt="" width="320px;">
                            <!-- <ul class="social-icons">
                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                  <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                  <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                </ul> -->
                        </div>
                        <div class="team-info">
                            <h5 class="dark-color">FEBISOLA OLANIPEKUN</h5>
                            <label>Assistant Manager, <span class="dark-color">Deloitte</span></label>
                        </div>
                    </div>
                </div> <!-- col -->

                <div class="col-lg-3 col-md-6 col-sm-6 m-15px-tb">
                    <div class="our-team box-shadow">
                        <div class="img">
                            <img src="/static/img/trtg.png" title="" alt="" width="320px;">
                            <!--  <ul class="social-icons">
                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                  <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                  <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                </ul> -->
                        </div>
                        <div class="team-info">
                            <h5 class="dark-color">SEUN AKINYERA</h5>
                            <label>CEO/Managering Director, <span class="dark-color">TRTG</span></label>
                        </div>
                    </div>
                </div> <!-- col -->

            </div> <!-- row -->
        </div>
    </section>


    <div class="container" style="background: #f5f7fd;">

        <div class="row">

            <div class="col-md-6">
                <img src="{{asset('static/img/SP ABOUT FLYER.png') }}">
            </div>
            <div class="col-md-6">


            </div>
        </div>



    </div>








    <div class="go-top"><i class="fas fa-arrow-up"></i><i class="fas fa-arrow-up"></i></div>

    <!-- Links of JS files -->
    <script data-cfasync="false" src="/main/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="/main/assets/js/jquery.min.js"></script>
    <script src="/main/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/main/assets/js/owl.carousel.min.js"></script>
    <script src="/main/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="/main/assets/js/jquery.nice-select.min.js"></script>
    <script src="/main/assets/js/jquery.meanmenu.js"></script>
    <script src="/main/assets/js/progresscircle.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <!-- Plugin JS -->
    <script src="/main/assets/js/wow.min.js"></script>
    <script src="/main/assets/js/jquery.appear.min.js"></script>
    <script src="/main/assets/js/odometer.min.js"></script>
    <script src="/main/assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="/main/assets/js/form-validator.min.js"></script>
    <script src="/main/assets/js/contact-form-script.js"></script>

    <script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
    <script src="/main/assets/js/main.js"></script>

</body>

</html>
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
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



    $('#event_registration_form').on('submit', function(event) {

        event.preventDefault();

        var name = $('#name').val();
        var email = $('#email').val();
        var phone_no = $('#phone_no').val();
        var user_type = $('#user_type').val();
        var password = $('#password').val();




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


        } else if (school_name == '') {

            $('#message').css('display', 'block');
            $('#message').html('School Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (country_name == '') {

            $('#message').css('display', 'block');
            $('#message').html('Country Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('main.trtg.eventForm') }}",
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


                            $('#name').val('');
                            $('#email').val('');
                            $('#phone_no').val('');
                            $('#school_name').val('');
                            $('#country_name').val('');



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