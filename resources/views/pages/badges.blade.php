@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Certificates and Badges</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Record</li>
					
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
           
            <div class="box-body">
              


              @if(count($badges) > 0)
              <div class="row">
              @foreach($badges as $badge)

                  <div class="col-lg-6 col-12">
        <div class="box">
          <div class="text-white box-body bg-img text-center py-50" style="background-image: url({{$badge->cover_image}});" data-overlay="5">
          <a href="#">
            <img class="avatar avatar-xxl rounded-circle bg-warning-light" src="{{$badge->p_icon}}" alt="">
          </a>
          <h3 class="mt-2 mb-0">{{$badge->p_name}}</h3>
          <span>{{$badge->batch_name}}</span>
          </div>
          <ul class="flexbox flex-justified text-center p-20">
          <li>
            <span class="text-muted">Action</span><br>
            <span class="fs-18"><i class="fa fa-check" style="color: green;"></i></span>
          </li>
          <li class="be-1 bs-1 border-light">
            <span class="text-muted">Download</span><br>
            <span class="fs-18"><a href="{{$badge->cert}}" target="_blank"><i class="fa fa-download"></i></a></span>
          </li>
          <li>
            <span class="text-muted">Date</span><br>
            <span class="fs-14">{{date('Y-m-d',strtotime($badge->date))}}</span>
          </li>
          </ul>
        </div>
        </div> 
              @endforeach
            </div>
              @else

              <center><h5>NO RECORD FOUND!!!</h5></center>
              @endif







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