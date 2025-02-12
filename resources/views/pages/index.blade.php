@extends('layouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Dashboard</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Home</li>
                                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>

        <!-- Main content -->
        <section class="content">





            @if (Session::has('success'))
            <div class="alert alert-success text-center">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                <p>{{ Session::get('success') }}</p>
            </div>
            @endif

            @if(auth()->user()->account_status == 'inactive')

            <div class="alert alert-danger">Your account is still inactive, a verification mail has been sent to you....
                Kindly check and verify.</div>

            @else

            @endif


            @if($debt > 0)
<div class="container">
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <strong>NOTICE!</strong> Please ensure you complete your payment on our website by clicking the payment button on your <a href="/user/record">record page</a>. This allows us to update your account instantly after payment. Thank you!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif




            <div class="row">


                <div class="col-xl-4">
                    <a href="/user/packages" class="box bg-hover-primary-light">
                        <div class="box-body">
                            <span class="text-primary icon-Layout-arrange fs-40"
                                style="color: #0828B9 !important;"><span class="path1"></span><span
                                    class="path2"></span></span>
                            <div class="text-info fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Packages</div>
                            <div class="text-mute fs-13" style="color: #000 !important;">View all packages</div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-4">
                    <a href="/user/cart" class="box bg-hover-primary-light">
                        <div class="box-body">
                            <span class="text-primary icon-Cart1 fs-40" style="color: #0828B9 !important;"><span
                                    class="path1"></span><span class="path2"></span></span>
                            <div class="fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Cart</div>
                            <div class="text-fade fs-13" style="color: #000 !important;"> item(s): <span
                                    id="total_in_cart" style="color: #0828B9;">0</span> Total: <span
                                    id="total_amount_in_cart" style="font-size: 14px; color: #0828B9;">0.00</span></div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-4">
                    <a href="/user/checkout" class="box bg-hover-primary-light">
                        <div class="box-body">
                            <span class="text-primary icon-Wallet fs-40" style="color: #0828B9 !important;"><span
                                    class="path1"></span><span class="path2"></span><span class="path3"></span><span
                                    class="path4"></span></span>
                            <div class="text-warning fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Checkout
                            </div>
                            <div class="text-mute fs-13" style="color: #000 !important;">Pay with paypal 100%</div>
                        </div>
                    </a>
                </div>
            </div>










            <!-- <div class="row">
				<div class="col-12">
						  <div class="col-12">
				<div class="box card-inverse bg-img" style="background-image: url(../../../images/gallery/full/slide-2.jpg); padding-top: 275px">
				  <div class="flexbox align-items-center px-20" data-overlay="4">
					<div class="flexbox align-items-center me-auto">
					  <a href="#">
					  	@if(auth()->user()->icon == '')
					  	<img class="avatar avatar-xl avatar-bordered" src="../../../images/avatar/noimage.jpg" alt="">
					  	@else
					  	<img class="avatar avatar-xl avatar-bordered" src="../../../images/avatar/{{auth()->user()->icon}}" alt="">
					  	@endif
						
					  </a>
					  <div class="ps-10 d-none d-md-block">
						<h5 class="mb-0"><a class="hover-primary text-white" href="#">{{auth()->user()->name}}</a></h5>
						<span>@if(auth()->user()->wallet == '') {{$symbol}}0.00 @else {{$symbol}}{{number_format(auth()->user()->wallet,2)}} @endif {{auth()->user()->country_name}}</span>
					  </div>
					</div>

					<ul class="flexbox flex-justified text-center py-20">
					  <li class="px-10">
						<span class="opacity-60">Referred</span><br>
						<span class="fs-20">{{$referred}}</span>
					  </li>
					  <li class="px-10">
						<span class="opacity-60">Orders</span><br>
						<span class="fs-20">{{$orders}}</span>
					  </li>
					  <li class="ps-10">
						<span class="opacity-60">Coupon</span><br>
						<span class="fs-20">{{$coupon}}</span>
					  </li>
					</ul>
				  </div>

				</div>
			  </div>
				</div>
			</div> -->






            <div class="row">
                <div class="col-12">
                    <div class="box">
                        <div class="row g-0 py-2">

                            <div class="col-12 col-lg-3">
                                <div class="box-body be-1 border-light">
                                    <div class="flexbox mb-1">
                                        <span>
                                            <span class="icon-Selected-file fs-40"><span class="path1"></span><span
                                                    class="path2"></span></span><br>
                                            <a href="/user/record">Orders</a>
                                        </span>
                                        <span class="text-primary fs-20"><a href="/user/record">{{$orders}}</a></span>
                                    </div>
                                    <div class="progress progress-xxs mt-10 mb-0">
                                        <div class="progress-bar" role="progressbar" style="width: 35%; height: 4px;"
                                            aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-12 col-lg-3 hidden-down">
                                <div class="box-body be-1 border-light">
                                    <div class="flexbox mb-1">
                                        <span>
                                            <span class="icon-User fs-40"><span class="path1"></span><span
                                                    class="path2"></span></span><br>
                                            Referrals
                                        </span>
                                        <span class="text-info fs-20">{{$referred}}</span>
                                    </div>
                                    <div class="progress progress-xxs mt-10 mb-0">
                                        <div class="progress-bar bg-info" role="progressbar"
                                            style="width: 55%; height: 4px;" aria-valuenow="10" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-12 col-lg-3 d-none d-lg-block">
                                <div class="box-body be-1 border-light">
                                    <div class="flexbox mb-1">
                                        <span>
                                            <span class="icon-Info-circle fs-40"><span class="path1"></span><span
                                                    class="path2"></span><span class="path3"></span></span><br>
                                            <a href="/user/mycoupons">Available Coupon</a>
                                        </span>
                                        <span class="text-warning fs-20"><a
                                                href="/user/mycoupons">{{$av_coup}}</a></span>
                                    </div>
                                    <div class="progress progress-xxs mt-10 mb-0">
                                        <div class="progress-bar bg-warning" role="progressbar"
                                            style="width: 65%; height: 4px;" aria-valuenow="65" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-12 col-lg-3 d-none d-lg-block">
                                <div class="box-body">
                                    <div class="flexbox mb-1">
                                        <span>
                                            <span class="icon-Wallet fs-40"><span class="path1"></span><span
                                                    class="path2"></span></span><br>
                                            Referral Bonus
                                        </span>
                                        <span class="text-danger fs-20">@if(auth()->user()->wallet == '')
                                            {{$symbol}}0.00 @else {{$symbol}}{{number_format(auth()->user()->wallet,2)}}
                                            @endif </span>
                                    </div>
                                    <div class="progress progress-xxs mt-10 mb-0">
                                        <div class="progress-bar bg-danger" role="progressbar"
                                            style="width: 40%; height: 4px;" aria-valuenow="40" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
                <!-- /.col -->

            </div>
            <!-- /.row -->











            <div class="row">
                <div class="col-lg-4 col-12">
                    <div class="box bg-img"
                        style="background-image: url(/images/abstract-1.svg);background-position: right top; background-size: 30% auto;">
                        <div class="box-body">
                            <a href="javascript:void(0);" class="box-title fw-600 hover-primary fs-18">Post-Graduate
                                Placement</a>
                            <div class="fw-bold text-primary mt-20 mb-10"><a href="{{route('user.placement.index')}}"
                                    class="btn btn-info btn-sm">Apply</a></div>
                            <p class="text-fade">
                                Gain technical skills through your placement year.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="box bg-img"
                        style="background-image: url(/images/abstract-2.svg);background-position: right top; background-size: 30% auto;">
                        <div class="box-body">
                            <a href="#" class="box-title fw-600 hover-primary fs-18">My Certificate and Badges</a>
                            <div class="fw-bold text-primary mt-20 mb-10"><a href="{{route('user.brint.badges')}}"
                                    class="btn btn-primary btn-sm">View</a></div>
                            <p class="text-fade">
                                Access all your training certificates and badges.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="box bg-img"
                        style="background-image: url(/images/abstract-3.svg);background-position: right top; background-size: 30% auto;">
                        <div class="box-body">
                            <a href="#" class="box-title fw-600 hover-primary fs-18">My Brint Videos</a>
                            <div class="fw-bold text-primary mt-20 mb-10"><a href="/user/mybrintvideos"
                                    class="btn btn-success btn-sm">View</a></div>
                            <p class="text-fade">
                                Access all videos from your BrinT subscriptions.
                            </p>
                        </div>
                    </div>
                </div>



















                @if(count($ads) > 0)

                <div class="row">
                    <div class="col-12">
                        <div class="">





                            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0"
                                        class="active" aria-current="true" aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
                                        aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
                                        aria-label="Slide 3"></button>
                                </div>
                                <div class="carousel-inner">
                                    @foreach($ads_one as $one)
                                    <div class="carousel-item active">
                                        <img src="{{$one->image}}" class="d-block img-fluid" alt="..." width="700;">
                                        <div class="carousel-caption d-none d-md-block">
                                            <a href="{{$one->link}}" class="btn btn-primary btn-sm">Link</a>
                                            <p>{!! $one->desc !!}</p>
                                        </div>
                                    </div>
                                    @endforeach

                                    @foreach($ads as $ad)
                                    <div class="carousel-item">
                                        <img src="{{$ad->image}}" class="d-block img-fluid" alt="..." width="700;">
                                        <div class="carousel-caption d-none d-md-block">
                                            <a href="{{$ad->link}}" class="btn btn-primary btn-sm">Link</a>
                                            <p>{!! $ad->desc !!}</p>
                                        </div>
                                    </div>
                                    @endforeach

                                </div>
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>







                        </div>
                    </div>
                </div>
                @else

                @endif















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


    var _tokens = $('input[name=_token]').val();

    Calculate();

    function Calculate() {


        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('user.Calculate')}}",
            method: "POST",
            data: {
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#total_amount_in_cart').empty();
                $('#total_in_cart').empty();

                $('#total_amount_in_cart').html(data.symbol + '' + addCommas(data.total_amount));
                $('#total_in_cart').html(data.total_num);

            }

        })

    }






    $('#trigger_placement').click(function() {

        $('#PlacementModal').show();

    });

    $('#close_up_placement').click(function() {

        $('#PlacementModal').hide();

    });



    $('#submit_application_form').click(function(event) {

        event.preventDefault();
        var first_name = $('#first_name').val();
        var second_name = $('#second_name').val();
        var school_name = $('#school_name').val();
        var course = $('#course').val();


        if (first_name == '') {
            swal("First Name!", "Field is Required", "info");
        } else if (second_name == '') {
            swal("Second Name!", "Field is Required", "info");
        } else if (school_name == '') {
            swal("School Name!", "Field is Required", "info");
        } else if (course == '') {
            swal("Course!", "Field is Required", "info");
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
                        url: "{{route('user.placement.create')}}",
                        method: "POST",
                        data: {
                            first_name: first_name,
                            second_name: second_name,
                            school_name: school_name,
                            course: course,
                            _tokens: _tokens
                        },
                        success: function(data) {

                            //console.log(data);

                            if (data == 1) {

                                swal("Success!", "Submitted Successfully",
                                    "success");

                                $('#first_name').val('');
                                $('#second_name').val('');
                                $('#school_name').val('');
                                $('#course').val('');

                            } else {

                                swal("Opps!", data, "error");

                            }

                        }

                    })

                } else {
                    swal("Cancelled", "No data was sent to database", "info");
                }
            })


        }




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

@include('Inc.placement_form')
@endsection