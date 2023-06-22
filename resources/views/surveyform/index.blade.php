@extends('MainLayouts.app')
@section('content')


<!-- Start Page Title Area -->
<div class="page-title-area">
    <div class="container">
        <div class="page-title-content">
            <h2>Facilitators Survey Form</h2>
            <ul>
                <li><a href="/">Home</a></li>
                <li>Facilitators Survey Form</li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Title Area -->

@if(count($details) > 0)
@foreach($details as $det)


<section class="contact-area ptb-110">
    <div class="container">


        <div class="row align-items-center">
            <div class="col-lg-2 col-md-4">
                <!-- <div class="contact-image">
                    <img src="/main/assets/img/contact.png" alt="image">
                </div> -->
            </div>

            <div class="col-lg-8 col-md-8">
                <div class="billing-details">
                    <div class="alert alert-success" id="alert_success" style="display: none;"></div>
                    <div class="alert alert-danger" id="alert_danger" style="display: none;"></div>
                    <div class="contact-form">
                        <form id="survey_form" method="POST" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <input type="hidden" name="id" id="id" value="{{$det->survey_form_id}}">
                            <div class="row">
                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <input type="text" name="" id="" class="form-control" value="{{$det->name}}"
                                            readonly>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <input type="email" name="email" id="email" class="form-control"
                                            value="{{$det->email}}" readonly>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <input type="text" name="" id="" class="form-control" value="{{$det->p_name}}"
                                            readonly>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>


                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">

                                        <div class="select-box">
                                            <select class="form-control" id="rate" name="rate">
                                                <option value="">Rate the facilitator and class</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                            </select>
                                        </div>
                                        <div id="display_stars">

                                        </div>
                                    </div>
                                </div>



                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <textarea id="comment" placeholder="Your Comment" name="comment"
                                            class="form-control" cols="30" rows="5"
                                            data-error="Write your message"></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>






                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group">

                                        <div class="select-box">
                                            <select class="form-control" id="hear" name="hear">
                                                <option value="">How did you hear about us ?</option>
                                                <option value="LinkedIn">LinkedIn</option>
                                                <option value="Facebook">Facebook</option>
                                                <option value="Instagram">Instagram</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                        <input id="others" name="others" type="text" placeholder="Please type here"
                                            class="form-xl form-control" style="display: none;">
                                    </div>
                                </div>



                                <div class="col-lg-12 col-md-12">
                                    <button type="submit" class="btn btn-primary" name="send"
                                        id="sendBtn">Submit</button>
                                    <div id="msgSubmit" class="h3 text-center hidden"></div>
                                    <div class="clearfix"></div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <!-- <div class="contact-image">
                    <img src="/main/assets/img/contact.png" alt="image">
                </div> -->
                </div>
            </div>
        </div>


    </div>
</section>
<!-- End Contact Area -->


@endforeach
@else

<section id="" class="section gray-bg" style="background: #fff;margin-top: 60px;">
    <div class="container">
        <center>
            <h4>Invalid Link !!!</h4>
        </center>
    </div>
</section>

@endif
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
$(document).ready(function() {





    // $("#search_ticket").keyup(function(){
    //     var search_ticket = $(this).val();

    //    FetchBets(search_ticket);

    //  });



    $("#hear").bind("change keyup", function(event) {
        var hear = $(this).val();

        if (hear == 'Others') {

            $('#hear').hide();
            $('#others').show();
        } else {
            $('#hear').show();
            $('#others').hide();
        }

    });


    $("#rate").bind("change keyup", function(event) {
        var rate = $(this).val();

        if (rate == 1) {
            $('#display_stars').html(
                '<span class="fa fa-star checked"></span>'
            );
        } else if (rate == 2) {
            $('#display_stars').html(
                '<span class="fa fa-star checked"></span><span class="fa fa-star checked"></span>'
            );
        } else if (rate == 3) {
            $('#display_stars').html(
                '<span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span>'
            );
        } else if (rate == 4) {
            $('#display_stars').html(
                '<span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span>'
            );
        } else if (rate == 5) {
            $('#display_stars').html(
                '<span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span>'
            );
        } else {
            $('#display_stars').html('');
        }

    });



    // $('#sendBtn').click(function(event){
    $('#survey_form').on('submit', function(event) {

        event.preventDefault();


        var rate = $('#rate').val();
        var comment = $('#comment').val();
        var hear = $('#hear').val();
        var others = $('#others').val();






        if (rate == '') {
            $('#alert_danger').show();
            $('#alert_danger').html('Please, kindly rate the facilitator and class.');
            //alert('oka');
        } else if (comment == '') {

            $('#alert_danger').show();
            $('#alert_danger').html('Please, kindly enter a comment.');

        } else if (hear == '') {

            $('#alert_danger').show();
            $('#alert_danger').html('Please, Select an option for how you hear about us.');

        } else if (hear == 'Others' && others == '') {

            $('#alert_danger').show();
            $('#alert_danger').html('Please, Kindly tell us where you hear about us.');
        } else {
            $('#alert_danger').hide();
            $('#alert_success').show();
            $('#alert_success').html('<i>Processing......</i>');

            $.ajax({
                url: "{{ route('main.survey.form.post') }}",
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
                            '<i>Submitted Successfully, Thank you.</i>');
                        $('#hear').val('');
                        $('#comment').val('');
                        $('#others').val('');
                        $('#rate').val('');
                        $('#display_stars').html('');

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