@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">{{$interviewprep->preps->title}}</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">{{$interviewprep->preps->package->p_name}}</li>
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>



    <section class="content">
      <div class="row">

      	<div class="col-12">
          <center><div class="">

		@if($interviewprep != null)

		
		@if($interviewprep->preps->user_access == null)

  <div class="embed-responsive embed-responsive-16by9 d-block d-md-none">
 
              <video width="320" height="240" class="" poster="{{$interviewprep->preps->cover}}" controls controlsList="nodownload" >

  <source src="{{$interviewprep->preps->video_link}}" type="video/mp4">
  <source src="{{$interviewprep->preps->video_link}}" type="video/ogg">
Your browser does not support the video tag.
</video>
            </div>



                 <div class="embed-responsive embed-responsive-21by9 d-none d-md-block">

              <video width="1000" height="500" class="" poster="{{$interviewprep->preps->cover}}" controls controlsList="nodownload" >

  <source src="{{$interviewprep->preps->video_link}}" type="video/mp4">
  <source src="{{$interviewprep->preps->video_link}}" type="video/ogg">
Your browser does not support the video tag.
</video>
            </div>


		@else


		<center><h6>Opps, We've Nothing for you!.</h6></center>
		@endif
		@else

		<center><h6>Opps, We've Nothing for you!.</h6></center>
		@endif






	</div>
      </div>
    </section>
    <!-- /.content -->

  </div>
  </div>
  <!-- /.content-wrapper -->
  <script type="text/javascript" src="{{asset('js/app.js')}}"></script>
@endsection
