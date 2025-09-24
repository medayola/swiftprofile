@extends('MainLayouts.app')
@section('content')

<input type="hidden" name="code" id="code" value="{{$code}}">
<input type="hidden" name="rate" id="rate" value="{{$rate}}">
<input type="hidden" name="symbol" id="symbol" value="{{$symbol}}">


<!-- Start Main Banner Area -->
<div class="main-banner">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12">
                        <div class="main-banner-content">
                            <span>Welcome to SwiftProfile</span>
                            <h1>Learn smarter, earn better.</h1>
                            <p>We are an all-inclusive career consulting firm with focus on helping YOU transition into
                                different aspect of Information Technology (IT). We provide you with an instuctor-led
                                training to facilitate your transition journey into the world of information technology
                            </p>
                            <br />
                            @guest

                            <a href="/register" class="btn btn-primary">Register</a>

                            @else
                            <a href="/user/dashboard" class="btn btn-info">Return to Dashboard</a>
                            @endguest
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12">
                        <div class="main-banner-image">
                            <img src="/main/assets/img/ai-solution/solution.png" alt="image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="banner-shape"><img src="/main/assets/img/white-shape.png" alt="image"></div>
    <div class="shape1"><img src="/main/assets/img/shape/2.png" alt="image"></div>
    <div class="shape2"><img src="/main/assets/img/shape/3.png" alt="image"></div>
</div>
<!-- End Main Banner Area -->




<!-- Start Partner Area -->
<div class="partner-area">
    <div class="container">
        <div class="partner-slides owl-carousel owl-theme">
            <div class="single-partner-item">
                <a href="#"><img src="/main/assets/img/companies/01.png" alt="image"
                        style="width: 100px !important;"></a>
            </div>

            <div class="single-partner-item">
                <a href="#"><img src="/main/assets/img/companies/02.png" alt="image"
                        style="width: 100px !important;"></a>
            </div>

            <div class="single-partner-item">
                <a href="#"><img src="/main/assets/img/companies/03.png" alt="image"
                        style="width: 100px !important;"></a>
            </div>

            <div class="single-partner-item">
                <a href="#"><img src="/main/assets/img/companies/04.png" alt="image"
                        style="width: 100px !important;"></a>
            </div>

            <div class="single-partner-item">
                <a href="#"><img src="/main/assets/img/companies/05.png" alt="image"
                        style="width: 100px !important;"></a>
            </div>

            <div class="single-partner-item">
                <a href="#"><img src="/main/assets/img/companies/06.png" alt="image"
                        style="width: 100px !important;"></a>
            </div>
            <div class="single-partner-item">
                <a href="#"><img src="/main/assets/img/companies/07.png" alt="image"
                        style="width: 100px !important;"></a>
            </div>
            <div class="single-partner-item">
                <a href="#"><img src="/main/assets/img/companies/08.png" alt="image"
                        style="width: 100px !important;"></a>
            </div>
            <div class="single-partner-item">
                <a href="#"><img src="/main/assets/img/companies/10.png" alt="image"
                        style="width: 100px !important;"></a>
            </div>
        </div>
    </div>
</div>
<!-- End Partner Area -->

<!-- Start Featured Solutions Area -->
<section class="featured-solutions-area ptb-110">
    <div class="container">
        <div class="section-title">
            <h2>Our featured Services</h2>
            <p>Amazing services that suits your career needs
                Collaborating with you to build a digital CV, strong profile and sizeable portfolio that is relevant all
                over the world.
            </p>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-featured-solutions">
                    <img src="/main/assets/img/solutions/1.png" alt="image">

                    <h3>Career Consulting</h3>
                    <p>We offer consulting services that help put your career in the fore front. We offer CV/ Resume
                        build, mentoring and coaching services and many more.</p>
                    <a href="/Career Consulting" class="read-more-btn">Read More <i class="flaticon-add"></i></a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-featured-solutions">
                    <img src="/main/assets/img/solutions/2.png" alt="image">

                    <h3>Interview Preparation</h3>
                    <p>(Interviewing for roles comes with required level of preparation and confidence). Let us give you
                        the necessary tools to pass that interview in flying colors.</p>
                    <a href="/Interview Preparation" class="read-more-btn">Read More <i class="flaticon-add"></i></a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 offset-lg-0 offset-md-3 offset-sm-3">
                <div class="single-featured-solutions">
                    <img src="/main/assets/img/solutions/3.png" alt="image">

                    <h3>Break into Tech</h3>
                    <p>(Simluated learning that helps to break into information technology. Our trainings are supported
                        with an easy-to-use Learning Management System</p>
                    <a href="/Break into Tech" class="read-more-btn">Read More <i class="flaticon-add"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Featured Solutions Area -->

<!-- Start Features Area -->
<section class="features-area ptb-110 bg-f7f9fc">
    <div class="container">
        <div class="overview-box">
            <div class="image wow animate__animated animate__zoomIn" data-wow-delay="1s">
                <img src="/main/assets/img/1.png" alt="image">
            </div>

            <div class="content">
                <h3>Make yourself desireable to hiring managers in the highly-competitive Tech Sector.</h3>
                <p>We tailor our trainings to what is obtainable in the field, and enhance your learning with IT
                    simulated, hands-on training.
                    Training sessions are recorded and made available to you via our learning management system.</p>

                <ul class="features-list">
                    <li><span><i class='bx bx-check-double'></i> Learn a Tech Skill</span></li>
                    <li><span><i class='bx bx-check-double'></i> Build a good CV / Resume</span></li>
                    <li><span><i class='bx bx-check-double'></i> Optimise your LinkedIn Profile
                        </span></li>
                    <li><span><i class='bx bx-check-double'></i> Get help with Interviews</span></li>
                </ul>
            </div>
        </div>

        <div class="overview-box">
            <div class="content">
                <h3>Take the next step in your career! Join us and watch your career soar!</h3>
                <p>We focus on helping our clients to build exceptional profile and skill set that suits their
                    professional needs. </p>

                <ul class="features-list">
                    <li><span><i class='bx bx-check-double'></i> Dedicated Support Service</span></li>
                    <li><span><i class='bx bx-check-double'></i> Expert Facilitators & Guides</span></li>
                    <li><span><i class='bx bx-check-double'></i> Detailed & Cost Effective Training</span></li>
                    <li><span><i class='bx bx-check-double'></i> 100% Customer Satisfaction</span></li>
                </ul>
            </div>

            <div class="image wow animate__animated animate__zoomIn" data-wow-delay="1s">
                <img src="/main/assets/img/2.png" alt="image">
            </div>
        </div>
    </div>

    <div class="rectangle-shape1"><img src="/main/assets/img/rectangle-shape1.png" alt="image"></div>
    <div class="rectangle-shape2"><img src="/main/assets/img/rectangle-shape2.png" alt="image"></div>
</section>
<!-- End Features Area -->

<!-- Start FunFacts Area -->
<section class="funfacts-area ptb-110">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-6 col-sm-3">
                <div class="single-funfacts">
                    <div class="circlechart" data-percentage="87"></div>
                    <span>Our Success</span>
                    <h3>Stories</h3>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-6 col-sm-3">
                <div class="single-funfacts">
                    <div class="circlechart" data-percentage="95"></div>
                    <span>Our Happy</span>
                    <h3>Clients</h3>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-6 col-sm-3">
                <div class="single-funfacts">
                    <div class="circlechart" data-percentage="90"></div>
                    <span>Our Active</span>
                    <h3>Students</h3>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-6 col-sm-3">
                <div class="single-funfacts">
                    <div class="circlechart" data-percentage="98"></div>
                    <span>Completed</span>
                    <h3>Projects</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="lines">
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
    </div>
</section>
<!-- End FunFacts Area -->

<!-- Start Services Area -->
<section class="services-area ptb-110 bg-fafafa pb-0">
    <div class="container">
        <div class="section-title">
            <h2>See our Tech Trainings to help you Transition into IT</h2>
            <p>Our Break into Tech (BRinT) training packages are designed to help you navigate your way easily into the
                IT world. We have expert trainers across different Tech Industries to help deliver our courses</p>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-services-box">
                    <div class="icon">
                        <img src="/main/assets/img/services/plug.png" alt="image">
                    </div>
                    <h3><a href="#">IT Project Management </a></h3>
                    <p>Hands-on training with a deep dive into day-to-day activities as a project manager. Best suited
                        for people with interest in building a solid career as an IT Project Manager, IT Product
                        Manager, Senior PMO Analyst, PMO Analyst</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-services-box">
                    <div class="icon">
                        <img src="/main/assets/img/services/drone.png" alt="image">
                    </div>
                    <h3><a href="#">IT Business Analysis</a></h3>
                    <p>Detailed practical knowledge of IT Business Analysis tools, practices, techniques processes and
                        activities. best suited for people with interest in building a solid career as a IT Business
                        Analyst, Business Change Analyst, and Change Management Professional.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-services-box">
                    <div class="icon">
                        <img src="/main/assets/img/services/sensor.png" alt="image">
                    </div>
                    <h3><a href="#"> IT Audit, Risk and Cyber GRC</a></h3>
                    <p>Extensive practical knowledge of auditing IT Environment and testing IT Controls with a focus of
                        ITGC, ITAC, ELC and security controls. Training also includes practical sessions on ISO 27001,
                        SOC 1, 2 & 3, PCI DSS, NIST, COBIT, COSO, HIPAA, SOX, CIS CSC.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-services-box">
                    <div class="icon">
                        <img src="/main/assets/img/services/database.png" alt="image">
                    </div>
                    <h3><a href="#">IT Support & Service Management
                        </a></h3>
                    <p>IT Support & Service management specialists are in charge of upholding, disseminating, and
                        advancing any organization's IT services problem management procedure. We train you in the
                        latest
                        IT Service management tools such as JIRA</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-services-box">
                    <div class="icon">
                        <img src="/main/assets/img/services/augmented-reality.png" alt="image">
                    </div>
                    <h3><a href="#">Information & Cybersecurity</a></h3>
                    <p>Our in house facilitator
                        is a Cyber Security Specialist with many years of experience and will provide you with
                        trainings, tools and guidance on becoming a professional in the information and Cybersecurity
                        field with industry experience.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-services-box">
                    <div class="icon">
                        <img src="/main/assets/img/services/deep.png" alt="image">
                    </div>
                    <h3><a href="#">Data Analysis / Business Intelligece</a></h3>
                    <p>Build a career as a Data Analyst and get hands on training on industry Standard Data Analytics
                        and Business Intelligence. We offer extensive practical knowledge of BI tools; Microsoft BI, SAP
                        business analytics, and SQL. </p>
                </div>
            </div>
        </div>
    </div>

    <div class="services-shape"><img src="/main/assets/img/services-shape.png" alt="image"></div>
</section>
<!-- End Services Area -->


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
        <a href="/packages" class="btn btn-primary btn-sm text-center">See More</a>
    </div>
</section>
<!-- End Pricing Area -->

<!-- Start Feedback Area -->
<section class="feedback-area">
    <div class="container">
        <div class="section-title">
            <h2>What people say about us</h2>
            <p>We value feedback from our esteemed clients regarding the services we provided to them and our we
                delivered on our engagements.</p>
        </div>

        <div class="row">
            <div class="feedback-slides owl-carousel owl-theme">

                @foreach($testimonys as $tes)
                <div class="single-feedback-item">
                    <div class="feedback-desc">
                        <p>{!! substr($tes->comment, 0, 100) !!}..... <a href="javascript:void(0);" id="testimony"
                                data-title="{{$tes->name}}" data-text="{!! $tes->comment !!}"
                                style="color: lightgreen;">read more</a></p>
                    </div>

                    <div class="client-info">
                        <!-- <img src="/main/assets/img/author1.jpg" alt="image"> -->
                        <h3>{{$tes->name}}</h3>
                        <span>{{$tes->role}}, {{$tes->country}}</span>
                    </div>
                </div>

                @endforeach


            </div>
        </div>
    </div>

    <div class="feedback-shape"><img src="/main/assets/img/white-shape2.png" alt="image"></div>
    <div class="shape-rectangle"><img src="/main/assets/img/shape/1.png" alt="image"></div>
</section>
<!-- End Feedback Area -->


<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script>
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();




    $('body').delegate('#testimony', 'click', function() {

        var title = $(this).data('title');
        var text = $(this).data('text');

        $('#title_name').html(title);
        $('#text_name').html(text);

        $('#IndexModal').show();


    });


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
                                '"><i class="fa fa-trash"></i> </a> ';
                            }

                            
                            var cart_status = 1;
                        }

                           }else{
                            var cart = '<a style=font-size:14px;" href="/package/' + value.p_name +
                                '#Free" class="btn btn-info text-white btn-sm">Free</a>';
                           }






                        if (value.p_cat_id == 1) {
                            var view = '<a href="/package/' + value.p_name +
                                '" class="btn btn-primary btn-sm" style=font-size:14px;">View</a>';



                        } else {
                            var view =
                                '<a href="javascript:void(0);" class="btn btn-primary btn-sm" id="view_package" data-text="' +
                                value.p_desc + '" data-title="' + value.p_name +
                                '" style=font-size:14px;">View</a>';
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
                                //   $('#register_password_again').val('');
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