@extends('layouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Authentication</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Profile Settings</li>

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
                        <div class="box-header with-border bg-twitter">
                            <h4 class="box-title" style="color: #fff;">Edit Profile</h4>
                        </div>
                        <div class="box-body bg-twitter">



                            <form id="upload_testimony" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}


                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 700; color: #fff;">Name</label>
                                            <input type="text" name="name" id="name" class="form-control"
                                                value="{{auth()->user()->name}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 700; color: #fff;">Email</label>
                                            <input type="email" name="email" id="email" class="form-control"
                                                value="{{auth()->user()->email}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 700; color: #fff;">Phone
                                                Number</label>
                                            <input type="number" name="phone_no" id="phone_no" class="form-control"
                                                value="{{auth()->user()->phone_no}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 700; color: #fff;">Country</label>
                                            <select class="form-control" id="country_name" name="country_name">

                                                <!-- <option value="">Select Your Country</option>
                                                 <option value="UK">UK</option>
                                                  <option value="IRELAND">IRELAND</option>
                                                   <option value="US">US</option>
                                                    <option value="CANADA">CANADA</option> -->

                                            </select>
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 700; color: #fff;">Other
                                                Names</label>
                                            <input type="text" name="other_names" id="other_names" class="form-control"
                                                value="{{auth()->user()->other_names}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 700; color: #fff;">City</label>
                                            <input type="text" name="city" id="city" class="form-control"
                                                value="{{auth()->user()->city}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 700; color: #fff;">Portfolio</label>
                                            <input type="text" name="portfolio" id="portfolio" class="form-control"
                                                value="{{auth()->user()->portfolio}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 700; color: #fff;">LinkedIn</label>
                                            <input type="text" name="linkedin" id="linkedin" class="form-control"
                                                value="{{auth()->user()->linkedin}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 700; color: #fff;">Twitter</label>
                                            <input type="text" name="twitter" id="twitter" class="form-control"
                                                value="{{auth()->user()->twitter}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 700; color: #fff;">Instagram</label>
                                            <input type="text" name="instagram" id="instagram" class="form-control"
                                                value="{{auth()->user()->instagram}}">
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 700; color: #fff;">About
                                                Yourself</label>
                                            <textarea class="form-control" name="bio" id="bio"
                                                placeholder="Say Something..."
                                                rows="9">{{auth()->user()->bio}}</textarea>
                                            <small style="color: #fff; font-weight: 700;"></small>
                                        </div>
                                    </div>

                                </div>
                                <input type="hidden" name="my_country" id="my_country"
                                    value="{{auth()->user()->country_name}}">








                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-warning" type="submit" value="Add Slide">
                                        <i class="fa fa-pencil fa-lg"></i> Update Profile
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
<script type="text/javascript">
$(document).ready(function() {

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

    locationChanger();
    var _tokens = $('input[name=_token]').val();
    var my_country = $('#my_country').val();

    $('#country_name').val(my_country);
    getCountries();



    $('#upload_testimony').on('submit', function(event) {



        event.preventDefault();



        var name = $('#name').val();
        var email = $('#email').val();
        var phone_no = $('#phone_no').val();
        var country_name = $('#country_name').val();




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


        } else if (country_name == '') {

            $('#message').css('display', 'block');
            $('#message').html('Country Name Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('user.updateprofile') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        console.log(data);


                        if (data == 'success') {

                            $('#loader').hide();
                            $('#message').hide();
                            locationChanger();
                            swal("Success!", "Updated Successfully", "success");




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

                $('#country_name').val(my_country);

            }

        })

    }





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






});
</script>




@endsection