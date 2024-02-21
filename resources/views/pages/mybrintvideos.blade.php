@extends('layouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Videos</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Brint Services</li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>







        <!-- Main content -->
        <section class="content">
            <div class="row">



                <div class="col-xl-9 col-12">
                    <!--   <div class="box" style="background: #0828B9;">
            <div class="box-body d-flex p-0">
              <div class="flex-grow-1 p-30 flex-grow-1 bg-img bg-none-md" > -->
                    <!-- <div class="row"> -->
                    <!--  style="background-position: right bottom; background-size: auto 100%; background-image: url(http://edulearn-lms-admin-template.multipurposethemes.com/images/svg-icon/color-svg/custom-30.svg)" -->
                    <!-- <div class="col-12 col-xl-7"> -->

                    <img src="/images/1300+ student.png" class="img-fluid" style="margin-bottom: 20px;" />
                    <!--             <h1 class="mb-0 fw-600">Learn With Effectively With Us!</h1>
                    <p class="my-10 fs-16 text-white-70">Get 30% off every course on january.</p>
                    <div class="mt-45 d-md-flex align-items-center">
                      <div class="me-30 mb-30 mb-md-0">
                        <div class="d-flex align-items-center">
                          <div class="me-15 text-center fs-24 w-50 h-50 l-h-50 bg-danger b-1 border-white rounded-circle">
                            <i class="fa fa-graduation-cap"></i>
                          </div>
                          <div>
                            <h5 class="mb-0">Students</h5>
                            <p class="mb-0 text-white-70">75,000+</p>
                          </div>
                        </div>
                      </div>
                      <div>
                        <div class="d-flex align-items-center">
                          <div class="me-15 text-center fs-24 w-50 h-50 l-h-50 bg-warning b-1 border-white rounded-circle">
                            <i class="fa fa-user"></i>
                          </div>
                          <div>
                            <h5 class="mb-0">Expert Mentors</h5>
                            <p class="mb-0 text-white-70">200+</p>
                          </div>
                        </div>
                      </div>
                    </div> -->
                    <!-- </div> -->
                    <!--  <div class="col-12 col-xl-5"></div>
                </div> -->
                    <!--  </div>
            </div>
          </div>  -->
                </div>




                <div class="col-xl-3 col-12">
                    <div class="box bg-transparent no-shadow">
                        <div class="box-body p-xl-0 text-center">
                            <h6 class="px-30 mb-20">Learn More</h6>
                            <a href="{{route('user.packages')}}" class="waves-effect waves-light w-p100 btn btn-primary"
                                style="background: #0828B9; border: 1px solid #0828B9;"><i class="fa fa-plus me-15"></i>
                                Find more
                                courses!</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <a class="box box-link-shadow text-center pull-up" href="javascript:void(0)">
                                <div class="box-body py-5 bg-primary-light px-5">
                                    <p class="fw-500 text-primary text-overflow"
                                        style="font-size: 11px; color: #0828B9 !important;">
                                        Available Videos</p>
                                </div>
                                <div class="box-body p-10">
                                    <h1 class="countnm fs-20 m-0">{{$count_videos}}</h1>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a class="box box-link-shadow text-center pull-up" href="javascript:void(0)">
                                <div class="box-body py-5 bg-primary-light px-5">
                                    <p class="fw-500 text-primary text-overflow"
                                        style="font-size: 11px; color: #0828B9 !important;">
                                        Available Docs</p>
                                </div>
                                <div class="box-body p-10">
                                    <h1 class="countnm fs-20 m-0">{{$count_videos + 5}}</h1>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>



                @if(count($alt_group) > 0)
                <h4>Alt Videos</h4>
                <div class="row">
                    @foreach($alt_group as $alt)
                    <div class="col-xl-4 col-12"><a
                            href="/user/alt/brintvideos/{{$alt->package_id}}/{{$alt->calender_id}}">
                            <div class="box box-body bg-primary shadow">
                                <h6 class="text-uppercase">{{$alt->p_name}} <sup>({{$alt->batch_name}})</sup></h6>
                                <div class="flexbox mt-2">
                                    <span class="icon-Group-chat fs-40"><img src="{{$alt->p_icon}}" width="50px;"
                                            class="bg-white shadow"></span>
                                    <span class="fs-30 text-white-70">{{$alt->total_count}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>

                @else

                <!-- <center><p>You have no access to any of our videos</p></center> -->
                @endif








                @if(count($reg_group) > 0)
                <h4>My Videos</h4>
                <div class="row">
                    @foreach($reg_group as $reg)
                    <div class="col-xl-4 col-12"><a
                            href="/user/brint/brintvideos/{{$reg->package_id}}/{{$reg->calender_id}}">
                            <div class="box box-body bg-primary shadow">
                                <h6 class="text-uppercase">{{$reg->p_name}} <sup>({{$reg->batch_name}})</sup></h6>
                                <div class="flexbox mt-2">
                                    <span class="icon-Group-chat fs-40"><img src="{{$reg->p_icon}}" width="50px;"
                                            class="bg-white shadow"></span>
                                    <span class="fs-30 text-white-70">{{$reg->total_count}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>

                @else

                <center>
                    <p>You have no access to any of our videos</p>
                </center>
                @endif


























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


    var _tokens = $('input[name=_token]').val();

    $('#coupons_datatable').DataTable();

    $('body').delegate('#no_access', 'click', function() {

        swal("No Access!", "You`ve no access to this video", "error");

    });





});
</script>




@endsection