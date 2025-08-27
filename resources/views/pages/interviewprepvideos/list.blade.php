@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Interview Prep Videos</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">{{$cohort->package->p_name}}</li>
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


                    <img src="/images/1300+ student.png" class="img-fluid" style="margin-bottom: 20px;" />
                        
        </div>





 <div class="col-xl-3 col-12">
          <div class="box bg-transparent no-shadow">
            <div class="box-body p-xl-0 text-center">             
              <h6 class="px-30 mb-20">Learn More</h6>
              <a href="{{route('user.packages')}}" class="waves-effect waves-light w-p100 btn btn-primary text-white" style="background: #0828B9; border: 1px solid #0828B9;"><i class="fa fa-plus me-15"></i> Find more courses!</a>
            </div>
          </div>
          <div class="row">
            <div class="col-6">
              <a class="box box-link-shadow text-center pull-up" href="javascript:void(0)">
                <div class="box-body py-5 bg-primary-light px-5">
                  <p class="fw-500 text-primary text-overflow" style="font-size: 11px; color: #0828B9 !important;">Available Videos</p>
                </div>
                <div class="box-body p-10">
                  <h1 class="countnm fs-20 m-0">{{$count_videos}}</h1>
                </div>
              </a>
            </div>
            <div class="col-6">
              <a class="box box-link-shadow text-center pull-up" href="javascript:void(0)">
                <div class="box-body py-5 bg-primary-light px-5">
                  <p class="fw-500 text-primary text-overflow" style="font-size: 11px; color: #0828B9 !important;">Available Docs</p>
                </div>
                <div class="box-body p-10">
                  <h1 class="countnm fs-20 m-0">{{$count_videos + 5}}</h1>
                </div>
              </a>
            </div>

               <div class="box bg-transparent no-shadow">
            <div class="box-body p-xl-0 text-center">             
             
              <a href="/user/brint/brintvideos/{{$cohort->c_p_id}}/{{$cohort->calender_id}}" class="waves-effect waves-light w-p100 btn btn-warning text-white"><i class="fa fa-film me-15"></i> Go back to Videos</a>
            </div>
          </div>


          </div>
        </div>



     


        @if($preps->count() > 0)





         @foreach($preps as $prep)
         @if($prep->preps->user_access == null)
        <div class="col-xl-4 col-lg-6">
          <div class="box">
          <div class="box-header p-0">
            <div class="media-list media-list-hover">
              <a href="#" class="media media-single">
                <img class="avatar pull-left me-10" src="{{$prep->preps->package->p_icon}}" alt="" />
                <div>
                  <h6 class="mb-0" style="font-size: 11px;">{{$prep->preps->title}}</h6>
                        
                </div>
              </a>
            </div>
          </div>
          <div class="box-body bg-img py-70 bar-0" style="background-image: url({{$prep->preps->cover}})" data-overlay="3">
            <blockquote class="blockquote blockquote-inverse no-border no-margin">
             <center><a href="/user/interviewprepvideos/watch/{{base64_encode($prep->preps->id)}}/{{base64_encode($prep->cohort_id)}}" class="btn btn-primary text-white" style="background: #0828B9; border: 1px solid #0828B9;">Watch</a></center>
                         
            </blockquote>
          </div>
         <!--  <div class="box-body">
            <h4>dflskdfkasdjfkasldkf</h4>
    
          </div> -->
          </div>
        </div>
        @endif
        @endforeach






        @else

        <center><h6>NO RECORD FOUND!</h6></center>

        @endif













      </div>
    </section>
    <!-- /.content -->




  </div>
  </div>
  <!-- /.content-wrapper -->
  <script type="text/javascript" src="{{asset('js/app.js')}}"></script>
@endsection
