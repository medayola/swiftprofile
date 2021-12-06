@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Vidoe</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">{{$name}}</li>
					
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>





      @if(count($videos) > 0)

        @foreach($videos as $video) 

<!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-12">
          <center><div class="">
 


     <div class="embed-responsive embed-responsive-16by9 d-block d-md-none">
       <!--        <img src="static/img/video-bg.png" title="" alt=""> -->
              <!-- <a href="https://www.youtube.com/watch?v=RPVS8uH6UOU" class="icon popup-youtube"><i class="fas fa-play"></i></a> -->
  <!-- <iframe class="embed-responsive-item" src="static/video/v-1.mp4" allowfullscreen></iframe> -->
              <video width="320" height="240" class="" poster="/../../../images/brint/{{$video->cover_image}}" controls controlsList="nodownload" >

  <source src="/static/video/{{$video->video_server_name}}" type="video/mp4">
  <source src="/static/video/{{$video->video_server_name}}" type="video/ogg">
Your browser does not support the video tag.
</video>
            </div>



                 <div class="embed-responsive embed-responsive-21by9 d-none d-md-block">
       <!--        <img src="static/img/video-bg.png" title="" alt=""> -->
              <!-- <a href="https://www.youtube.com/watch?v=RPVS8uH6UOU" class="icon popup-youtube"><i class="fas fa-play"></i></a> -->
  <!-- <iframe class="embed-responsive-item" src="static/video/v-1.mp4" allowfullscreen></iframe> -->
              <video width="1000" height="500" class="" poster="/../../../images/brint/{{$video->cover_image}}" controls controlsList="nodownload" >

  <source src="/static/video/{{$video->video_server_name}}" type="video/mp4">
  <source src="/static/video/{{$video->video_server_name}}" type="video/ogg">
Your browser does not support the video tag.
</video>
            </div>
  

          </div></center>
       </div> 
      </div>
    </section>

      @endforeach


        @else

<center><p>You have no access to any of our videos</p></center>
        @endif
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


document.addEventListener('contextmenu', function(e) {
  e.preventDefault();
});




	});
</script>




@endsection