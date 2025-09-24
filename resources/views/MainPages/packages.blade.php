@extends('MainLayouts.app')
@section('content')

<input type="hidden" name="code" id="code" value="{{$code}}">
<input type="hidden" name="rate" id="rate" value="{{$rate}}">
<input type="hidden" name="symbol" id="symbol" value="{{$symbol}}">

<!-- Start Page Title Area -->
<div class="page-title-area">
    <div class="container">
        <div class="page-title-content">
            <h2>Packages</h2>
            <ul>
                <li><a href="/">Home</a></li>
                <li>Packages</li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Title Area -->



<!-- Start Pricing Area -->
<section class="pricing-area ptb-110 pt-0" style="margin-top: 50px;">
    <div class="container">
        <div class="section-title">
            <h2>Packages</h2>
            <p>Our flexible packages designed just for you.</p>
        </div>





        <div class="row">

            <div class="col-lg-12 col-md-12">
                <div class="billing-details">
                    <form id="">
                        <div class="alert" id="message" style="display: none;"></div>
                        {{ csrf_field() }}



                        <div class="row">
                            <div class="col-lg-8 col-md-12">
                                <div class="form-group">
                                    <!-- <label for="control-label" style="font-weight: 500; color: #000;">Filter with package
                                    name</label> -->
                                    <input type="text" name="p_name" id="p_name" class="form-control"
                                        placeholder="Enter Package Name">
                                    <small style="color: #fff; font-weight: 500;"></small>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-12">
                                <div class="form-group">
                                    <!-- <label for="control-label" style="font-weight: 500; color: #000;">Filter with
                                    category</label> -->
                                    <div class="select-box">
                                        <select class="form-control" name="p_cat_id" id="p_cat_id">
                                            <option value="">All Packages

                                            </option>
                                            @foreach($category as $cat)
                                            <option value="{{$cat->category_id}}">{{$cat->category_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <small style="color: #fff; font-weight: 500;"></small>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>

            </div>



            <div class="row" id="packages_body"> </div>




            <!-- <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single-pricing-box">
                    <div class="pricing-header text-center">
                        <h5>IT PROJECT MANAGEMENT & CHANGE</h5>
                        <img src="https://spbrintvideos.s3.eu-west-1.amazonaws.com/packagesIcons/surUVptUpEIxjEYxZ1ebTtpxqeaKe2HBspLmCKZv.png"
                            width="60px;">
                        <p>Break into Tech (BrinT)</p>
                    </div>

                    <div class="price text-center">
                        $780 <span>/$1,000</span>
                    </div>

                    <div class="buy-btn text-center">
                        <a href="#" class="btn btn-success">Add</a> <a href="#" class="btn btn-primary">View</a>
                    </div>


                </div>
            </div> -->






        </div>
        <!-- <a href="/packages" class="btn btn-primary btn-sm text-center">See More</a> -->
    </div>
</section>
<!-- End Pricing Area -->

<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script>
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();


    locationChanger();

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




    Calculate();

    function Calculate() {


        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.Calculate')}}",
            method: "POST",
            data: {
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#total_amount_in_cart').empty();
                $('#total_in_cart').empty();

                $('#total_amount_in_cart').html(data.symbol + '' + data.total_amount);
                $('#total_in_cart').html(data.total_num);

            }

        })

    }

    var code = $('#code').val();
    var rate = $('#rate').val();
    var symbol = $('#symbol').val();



    fetchPackages();

    function fetchPackages(p_name = "", p_cat_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.fetchPackages')}}",
            method: "POST",
            data: {
                p_name: p_name,
                p_cat_id: p_cat_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#packages_body').empty();

                if (data == '') {

                    var packages_body = '<center><h5>NO RECORD FOUND</h5></center>';
                    $('#packages_body').html(packages_body);

                } else {


                    $.each(data, function(i, value) {


                      

                        var price_1 = rate * value.p_price;
                        var price = Math.ceil(price_1);

                        if (value.p_old_price == '') {
                            var older = '';
                        } else {
                            var old_price_1 = rate * value.p_old_price;
                            var old_price = Math.ceil(old_price_1);
                            var older = '<span> /<s>' + symbol + '' + addCommas(old_price) +
                                '</s></span>';

                        }


                         if(price != 0){

                         if (value.usercart == '') {

                              if (value.p_cat_id == 1) {
                                var cart = '<a href="/package/' + value.p_name +
                                '#Enroll" class="btn btn-info btn-sm text-white" style=font-size:14px;">Enroll</a>';

                            }else{
                                var cart =
                                '<a style=font-size:14px;" href="javascript:void(0);" class="btn btn-success btn-sm" id="add_to_cart" data-id="' +
                                value.package_id +
                                '">Add </i></a>';
                            }

                            var cart_status = 0;
                        } else {

                             if (value.p_cat_id == 1) {

                                var cart = '<a href="/package/' + value.p_name +
                                '#Enroll" class="btn btn-info btn-sm text-white" style=font-size:14px;">Enroll</a>';

                            }else{

                                var cart =
                                '<a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_from_cart" data-id="' +
                                value.package_id +
                                '"><i class="fa fa-trash"></i> </a>';
                            }


                            var cart_status = 1;
                        }

                           }else{
                            var cart = '<a href="/package/' + value.p_name +
                                '#Free" class="btn btn-info text-white btn-sm" style=font-size:14px;">Free</a>';
                           }




                        if (value.p_cat_id == 1) {
                            var view = '<a style=font-size:14px;" href="/package/' + value.p_name +
                                '" class="btn btn-primary btn-sm">View</a>';
                        } else {
                            var view =
                                '<a style=font-size:14px;" href="javascript:void(0);" class="btn btn-primary btn-sm" id="view_package" data-text="' +
                                value.p_desc + '" data-title="' + value.p_name +
                                '">View</a>';
                        }


                        

                        if (value.p_cat_id == 1) {
                            var view = '<a style=font-size:14px;" href="/package/' + value.p_name +
                                '" class="btn btn-primary btn-sm">View</a>';
                        } else {
                            var view =
                                '<a style=font-size:14px;" href="javascript:void(0);" class="btn btn-primary btn-sm" id="view_package" data-text="' +
                                value.p_desc + '" data-title="' + value.p_name +
                                '">View</a>';
                        }


                        // var packages_body =
                        //     '<div class="col-lg-3 col-md-6 m-15px-tb"><div class="price-table"><div class="icon" style="background: #fff;"><img src="' +
                        //     value.p_icon +
                        //     '" title="" alt=""></div><div class="pt-head"><h6 class="dark-color">' +
                        //     value.p_name + '</h6><div class="pt-price theme-color">' +
                        //     symbol + '' + addCommas(price) + '' + older +
                        //     '</div></div><div class="pt-body"><ul><li> ' + value
                        //     .category_name + ' </li></ul></div><div class="pt-btn">' +
                        //     cart + '' + view + '</div></div></div>';



                        var packages_body =
                            '<div class="col-lg-3 col-md-6 col-sm-6"><div class="single-pricing-box"><div class="pricing-header text-center"><h5>' +
                            value.p_name + '</h5> <img src="' +
                            value.p_icon +
                            '" width = "60px;" > <p> ' + value
                            .category_name +
                            ' </p> </div> <div class = "price text-center"> ' +
                            symbol + '' + addCommas(price) + ' ' + older +
                            ' </div> <div class="buy-btn text-center">' +
                            cart + ' ' + view + '</div> </div></div > ';

                        $('#packages_body').append(packages_body);

                    });
                }



            }

        })


    }





    $('body').delegate('#view_package', 'click', function() {

        var title = $(this).data('title');
        var text = $(this).data('text');

        $('#title_name').html(title);
        $('#text_name').html(text);

        $('#IndexModal').show();


    });


    $('#close_up_index').click(function() {

        $('#IndexModal').hide();

    });




    $("#p_cat_id").keyup(function() {
        var p_cat_id = $(this).val();
        var p_name = $('#p_name').val();

        fetchPackages(p_name, p_cat_id);

    });



    $("#p_cat_id").bind("change keyup", function(event) {
        var p_cat_id = $(this).val();

        var p_name = $('#p_name').val();

        fetchPackages(p_name, p_cat_id);

    });




    $("#p_name").keyup(function() {
        var p_name = $(this).val();

        var p_cat_id = $('#p_cat_id').val();

        fetchPackages(p_name, p_cat_id);

    });



    $("#p_name").bind("change keyup", function(event) {
        var p_name = $(this).val();

        var p_cat_id = $('#p_cat_id').val();

        fetchPackages(p_name, p_cat_id);

    });









    ///////////////////////////////////////////Cart Area///////////////////////////////////////////////////////////////


    $('body').delegate('#add_to_cart', 'click', function() {

        var p_name = $('#p_name').val();
        var p_cat_id = $('#p_cat_id').val();

        var id = $(this).data('id');

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.addTocart')}}",
            method: "POST",
            data: {
                id: id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                if (data == 1) {
                    swal("Success!", "Added Successfully", "success");

                    fetchPackages(p_name, p_cat_id);
                    locationChanger();
                    Calculate();
                } else if (data == 2) {

                    locationChanger();
                    $('#LoginModal').show();

                } else {

                    swal("Error!", data, "error");
                }

            }

        })


    });
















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
                        locationChanger();
                        fetchPackages(p_name, p_cat_id);
                        Calculate();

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


    $('#close_up_login').click(function() {

        $('#LoginModal').hide();

    });

    $('#close_up_register').click(function() {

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
        var referred_by = $('#referred_by').val();

        // else if (register_password_again == '') {

        //     swal("Error!", "Enter Password Again", "error");

        // } else if (register_password_again != register_password) {

        //     swal("Error!", "Password Not Match!!!", "error");

        // }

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
                                //  $('#register_password_again').val('');
                                $('#referred_by').val('');
                                $('#RegisterModal').hide();
                                fetchPackages(p_name, p_cat_id);
                                locationChanger();
                                Calculate();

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



    $('body').delegate('#remove_from_cart', 'click', function(event) {

        event.preventDefault();

        var id = $(this).data('id');
        var p_name = $('#p_name').val();
        var p_cat_id = $('#p_cat_id').val();


        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.removeFromcart')}}",
            method: "POST",
            data: {
                id: id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                if (data == 1) {
                    swal("Success!", "Removed Successfully", "success");

                    fetchPackages(p_name, p_cat_id);
                    Calculate();
                } else {
                    swal("Opps!", data, "error");

                }

            }

        })



    });






    /////////////////////////////////////

    // getCountries();

    // function getCountries() {


    //     $.ajax({
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         },
    //         url: "{{route('main.fetchcountries')}}",
    //         method: "POST",
    //         data: {
    //             _tokens: _tokens
    //         },
    //         success: function(data) {

    //             console.log(data);

    //             $('#register_country_name').empty();

    //             var e_option = '<option value="">Select Country</option>';
    //             $('#register_country_name').append(e_option);
    //             $.each(data, function(i, value) {

    //                 var register_country_name = '<option value="' + value.abbr + '">' +
    //                     value.country_name + '</option>';
    //                 $('#register_country_name').append(register_country_name);


    //             });



    //         }

    //     })

    // }






});
</script>





@include('MainInc.login')
@include('MainInc.testify')
@include('MainInc.register')




@endsection