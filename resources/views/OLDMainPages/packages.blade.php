@extends('MainLayouts.app')
@section('content')


<section class="page-title bg-cover bg-no-repeat" style="background-image: url(static/img/pg3.jpeg);">
    <div class="container">
        <div class="pt-title">
            <!-- <h1 class="font-alt dark-color" style="color: grey;">Packages</h1> -->
            <ol class="cs-breadcrumb">
                <li><a href="/">Home</a></li>
                <li class="active">Packages</li>
            </ol>
        </div>
    </div>
</section>

<input type="hidden" name="code" id="code" value="{{$code}}">
<input type="hidden" name="rate" id="rate" value="{{$rate}}">
<input type="hidden" name="symbol" id="symbol" value="{{$symbol}}">


<section id="packages" class="section gray-bg packaging" style="background: #fff;">
    <div class="container">
        <!--  <div class="row m-45px-b sm-m-25px-b justify-content-center">
          <div class="col-md-10 col-lg-8">
            <div class="section-title text-center">
              <h3 class="dark-color font-alt">Packages</h3>
              <p class="large-text">Our flexible packages designed just for you.</p>
            </div>
          </div> 
        </div> -->

        <form class="form-in-line">
            <div class="alert" id="message" style="display: none;"></div>
            {{ csrf_field() }}



            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Filter with package
                            name</label>
                        <input type="text" name="p_name" id="p_name" class="form-control"
                            placeholder="Enter Package Name">
                        <small style="color: #fff; font-weight: 500;"></small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Filter with category</label>
                        <select name="p_cat_id" id="p_cat_id" class="form-control">
                            <option value="">All Packages</option>
                            @foreach($category as $cat)
                            <option value="{{$cat->category_id}}">{{$cat->category_name}}</option>
                            @endforeach
                        </select>
                        <small style="color: #fff; font-weight: 500;"></small>
                    </div>
                </div>
            </div>




            <!--        <div>
    <div class="loader"></div>
      <button class="btn btn-success" type="submit" value="Add Slide">
              <i class="fa fa-plus-circle fa-lg"></i> Create
              </button>
              

</div>  -->

            <!-- </div>
 
 </div> -->

            <!-- 
<a href="javascript:void(0);" class="btn btn-primary button"><span id="total_in_cart">0</span> <i class="fa fa-shopping-cart"></i> $<span id="total_amount_in_cart">0.00</span></a> -->








        </form>


        <div class="row" id="packages_body">






        </div> <!-- row -->
    </div>
    <br />


</section>










<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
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

    $('body').delegate('#testimony', 'click', function() {

        var title = $(this).data('title');
        var text = $(this).data('text');

        $('#title_name').html(title);
        $('#text_name').html(text);

        $('#IndexModal').show();


    });

    $('#close_up_index').click(function() {

        $('#IndexModal').hide();

    });

    $('#close_up_login').click(function() {

        $('#LoginModal').hide();

    });

    $('#close_up_register').click(function() {

        $('#RegisterModal').hide();

    });

    var _tokens = $('input[name=_token]').val();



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
            url: "{{route('main.fetchPackages_page')}}",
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


                        if (value.usercart == '') {

                            var cart =
                                '<a href="javascript:void(0);" class="btn btn-success" id="add_to_cart" data-id="' +
                                value.package_id +
                                '">Add <i class="fa fa-shopping-cart"></i></a> ';
                            var cart_status = 0;
                        } else {

                            var cart =
                                '<a href="javascript:void(0);" class="btn btn-danger" id="remove_from_cart" data-id="' +
                                value.package_id +
                                '">Remove <i class="fa fa-shopping-cart"></i></a> ';
                            var cart_status = 1;
                        }

                        var price_1 = rate * value.p_price;
                        var price = Math.ceil(price_1);

                        if (value.p_old_price == '') {
                            older = '';
                        } else {
                            var old_price_1 = rate * value.p_old_price;
                            var old_price = Math.ceil(old_price_1);
                            older = '<span>/<s>' + symbol + '' + addCommas(old_price) +
                                '</s></span>';

                        }

                        if (value.p_cat_id == 1) {
                            var view = '<a href="/package/' + value.p_name +
                                '" class="btn btn-primary">View</a>';
                        } else {
                            var view =
                                '<a href="javascript:void(0);" class="btn btn-primary" id="view_package" data-text="' +
                                value.p_desc + '" data-title="' + value.p_name +
                                '">View</a>';
                        }


                        var packages_body =
                            '<div class="col-lg-3 col-md-6 m-15px-tb"><div class="price-table"><div class="icon" style="background: #fff;"><img src="' +
                            value.p_icon +
                            '" title="" alt=""></div><div class="pt-head"><h6 class="dark-color">' +
                            value.p_name + '</h6><div class="pt-price theme-color">' +
                            symbol + '' + addCommas(price) + '' + older +
                            '</div></div><div class="pt-body"><ul><li> ' + value
                            .category_name + ' </li></ul></div><div class="pt-btn">' +
                            cart + '' + view + '</div></div></div>';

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

                        fetchPackages(p_name, p_cat_id);
                        locationChanger();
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






    $('#register_cart').click(function(event) {

        event.preventDefault();


        var p_name = $('#p_name').val();
        var p_cat_id = $('#p_cat_id').val();

        var register_name = $('#register_name').val();
        var register_phone_no = $('#register_phone_no').val();
        var register_email = $('#register_email').val();
        var register_password = $('#register_password').val();
        var register_country_name = $('#register_country_name').val();
        var register_password_again = $('#register_password_again').val();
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

        } else if (register_password_again == '') {

            swal("Error!", "Enter Password Again", "error");

        } else if (register_password_again != register_password) {

            swal("Error!", "Password Not Match!!!", "error");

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
                                $('#register_password_again').val('');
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

@include('MainInc.login')
@include('MainInc.testify')
@include('MainInc.register')
@endsection