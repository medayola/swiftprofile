@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Vidoes</h4>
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
          <div class="box bg-primary">
            <div class="box-body d-flex p-0">
              <div class="flex-grow-1 p-30 flex-grow-1 bg-img bg-none-md" style="background-position: right bottom; background-size: auto 100%; background-image: url(http://edulearn-lms-admin-template.multipurposethemes.com/images/svg-icon/color-svg/custom-30.svg)">
                <div class="row">
                  <div class="col-12 col-xl-7">
                    <h1 class="mb-0 fw-600">Learn With Effectively With Us!</h1>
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
                    </div>
                  </div>
                  <div class="col-12 col-xl-5"></div>
                </div>
              </div>
            </div>
          </div>                    
        </div>




  <div class="col-xl-3 col-12">
          <div class="box bg-transparent no-shadow">
            <div class="box-body p-xl-0 text-center">             
              <h3 class="px-30 mb-20">Have More<br>knowledge to learn?</h3>
              <a href="{{route('user.packages')}}" class="waves-effect waves-light w-p100 btn btn-primary"><i class="fa fa-plus me-15"></i> Get a Course!</a>
            </div>
          </div>
          <div class="row">
            <div class="col-6">
              <a class="box box-link-shadow text-center pull-up" href="javascript:void(0)">
                <div class="box-body py-5 bg-primary-light px-5">
                  <p class="fw-500 text-primary text-overflow">Available Vidoes</p>
                </div>
                <div class="box-body p-10">
                  <h1 class="countnm fs-40 m-0">600</h1>
                </div>
              </a>
            </div>
            <div class="col-6">
              <a class="box box-link-shadow text-center pull-up" href="javascript:void(0)">
                <div class="box-body py-5 bg-primary-light px-5">
                  <p class="fw-500 text-primary text-overflow">Available Docs</p>
                </div>
                <div class="box-body p-10">
                  <h1 class="countnm fs-40 m-0">505</h1>
                </div>
              </a>
            </div>
          </div>
        </div>



        @if(count($videos) > 0)

        @foreach($videos as $video)
        <div class="col-xl-4 col-lg-6">
          <div class="box">
          <div class="box-header p-0">
            <div class="media-list media-list-hover">
              <a href="#" class="media media-single">
                <img class="avatar pull-left me-10" src="/../../../images/product_images/{{$video->p_icon}}" alt="" />
                <div>
                  <h5 class="mb-0">{{$video->p_name}}</h5>
                  <p class="text-fade fs-12 mb-0">{{$video->category_name}}</p>             
                </div>
              </a>
            </div>
          </div>
          <div class="box-body bg-img py-70 bar-0" style="background-image: url(../../../images/brint/{{$video->cover_image}})" data-overlay="3">
            <blockquote class="blockquote blockquote-inverse no-border no-margin">
              <!-- <p class="fs-22">{{$video->video_name}}</p> -->
              <!-- <footer>Someone famous in <cite title="Source Title">Source Title</cite></footer> -->
                      <center><a href="/user/watch/{{$video->video_name}}/{{$video->brint_video_id}}" class="btn btn-primary">Watch</a></center>
            </blockquote>
          </div>
          <div class="box-body">
            <h4>{{$video->video_name}}</h4>
    
          </div>
          </div>
        </div>
        @endforeach


        @else

<center><p>You have no access to any of our videos</p></center>
        @endif


        
      </div>
    </section>
    <!-- /.content -->











	  
	  </div>
  </div>
  <!-- /.content-wrapper -->
  <script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
	
	$(document).ready(function(){

    function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


var _tokens = $('input[name=_token]').val();

$('#coupons_datatable').DataTable();







	});
</script>




@endsection