@extends('FacilitatorLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Video Categories</h4>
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
						  
              <div class="row">
              @foreach($videos as $video)

              
            <div class="col-xl-4 col-12"><a href="/facilitator/cohort/videos/{{$video->f_c_a_id}}/{{$video->cohort_id}}" target="_blank">
        <div class="box box-body bg-primary shadow">
          <h6 class="text-uppercase">{{$video->cohort->batch_name}}</h6> <span>{{$video->package->p_name}}</span>
          <div class="flexbox mt-2">
          <span class="icon-Group-chat fs-40"><img src="{{$video->package->p_icon}}" width="50px;" class="bg-white shadow"></span>
          <span class="fs-30 text-white-70">{{$video->videos->count()}}</span>
          </div>
        </div></a>
      </div>
             

              @endforeach

 </div>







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

var _tokens = $('input[name=_token]').val();

$('#coupons_datatable').DataTable();

$('body').delegate('#trigger','click', function(event){
$('#TriggerModal').show();

var per = $(this).data('per');
var code = $(this).data('code');
var id = $(this).data('id');

$('#coup_per').html(per+"%");

$('#coup_id').val(id);
$('#coup_code').val(code);



});

$('#close_up_trigger').click(function(){

$('#TriggerModal').hide();

});


function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }












	});
</script>

@include('AdminInc.coupon_assign')
@endsection