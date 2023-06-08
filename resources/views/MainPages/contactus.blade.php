@extends('MainLayouts.app')
@section('content')


<!-- Start Page Title Area -->
<div class="page-title-area">
    <div class="container">
        <div class="page-title-content">
            <h2>Contact</h2>
            <ul>
                <li><a href="/">Home</a></li>
                <li>Contact</li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Title Area -->






<!-- Start Contact Area -->
<section class="contact-area ptb-110">
    <div class="container">
        <div class="section-title">
            <span>Contact Us</span>
            <h2>Consultation is #FREE</h2>
            <p>Get a professional help today</p>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-4 col-md-4">
                <div class="contact-image">
                    <img src="/main/assets/img/contact.png" alt="image">
                </div>
            </div>

            <div class="col-lg-8 col-md-8">
                <div class="alert alert-success" id="alert_success" style="display: none;"></div>
                <div class="alert alert-danger" id="alert_danger" style="display: none;"></div>
                <div class="contact-form">
                    <form id="contactus_form" method="POST" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="text" name="name" id="name" class="form-control" required
                                        data-error="Please enter your name" placeholder="Name">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="email" name="email" id="email" class="form-control" required
                                        data-error="Please enter your email" placeholder="Email">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="text" name="phone_no" id="phone_no" required
                                        data-error="Please enter your number" class="form-control" placeholder="Phone">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>

                            <!-- <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="text" name="msg_subject" id="msg_subject" class="form-control" required
                                        data-error="Please enter your subject" placeholder="Subject">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> -->

                            <div class="col-md-6">
                                <div class="g-recaptcha" data-sitekey="6LeqoVoeAAAAABjeBBhiuUwF6J7TgnxXOGV9XkHJ"></div>
                            </div>

                            <div class="col-lg-12 col-md-12">
                                <div class="form-group">
                                    <textarea name="msg" class="form-control" id="msg" cols="30" rows="5" required
                                        data-error="Write your message" placeholder="Your Message"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>



                            <div class="col-lg-12 col-md-12">
                                <button type="submit" class="btn btn-primary">Send Message</button>
                                <div id="msgSubmit" class="h3 text-center hidden"></div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="contact-info-box">
                    <div class="icon">
                        <i class='bx bx-envelope'></i>
                    </div>

                    <h3>Email Here</h3>
                    <p><a href="mailto:support@swiftprofile.com"><span>support@swiftprofile.com</span></a></p>
                    <p><a href="mailto:hello@swiftprofile.com"><span>hello@swiftprofile.com</span></a></p>

                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="contact-info-box">
                    <div class="icon">
                        <i class='bx bx-map'></i>
                    </div>

                    <h3>Location Here</h3>
                    <p>Bramley Tadley United kingdom</p>
                    <p></p>
                    <br />
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 offset-lg-0 offset-md-3 offset-sm-3">
                <div class="contact-info-box">
                    <div class="icon">
                        <i class='bx bx-phone-call'></i>
                    </div>

                    <h3>Call Here</h3>
                    <p><a href="tel:+44 73 7723 2501">+44 73 7723 2501</a></p>
                    <p><a href="tel:+353 851 457 958">+353 851 457 958</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Contact Area -->

<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();


    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


    $('#contactus_form').on('submit', function(event) {

        event.preventDefault();


        var name = $('#name').val();
        var email = $('#email').val();
        var phone_no = $('#phone_no').val();
        var msg = $('#msg').val();
        var s_key = '6LeqoVoeAAAAAM1ASY-3ieS7CnEP129LXL_FWfCW';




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

        } else if (msg == '') {

            $('#alert_danger').show();
            $('#alert_danger').html('Please, Kindly Leave Your Comment.');
        } else {
            $('#alert_danger').hide();
            $('#alert_success').show();
            $('#alert_success').html('<i>Processing......</i>');

            $.ajax({
                url: "{{ route('main.contactuspost') }}",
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
                            '<i>Sent, You will get a relpy from us ASAP.</i>');
                        $('#name').val('');
                        $('#phone_no').val('');
                        $('#email').val('');
                        $('#msg').val('');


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







@endsection