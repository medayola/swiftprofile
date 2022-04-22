@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Placement Coupon</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Create</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.placementcoupon.view')}}">View</a></li>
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
						<div class="box-header with-border bg-twitter">
						  <h4 class="box-title" style="color: #fff;">Create</h4>
						</div>
						<div class="box-body bg-twitter">
						  


<form id="upload_coupon" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}



<div class="row">
  <div class="col-md-6">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Percentage%</label>
            <input type="number" name="percentage" id="percentage" class="form-control" placeholder="Enter Percentage" >
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>
  <div class="col-md-6">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Count</label>
            <input type="number" name="count" id="count" class="form-control" placeholder="Enter Count" >
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>
</div>

 


            <div>
    <div class="loader"></div>
      <button class="btn btn-success" type="submit" value="Add Slide">
              <i class="fa fa-plus-circle fa-lg"></i> Create
              </button>
              

</div>  
          
 	</div>
 
 </div>





 
       

    


      </form>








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
   <script src="{{ asset('vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
  <script>
    CKEDITOR.replace('comment');
  
</script>
<script type="text/javascript">
	
	$(document).ready(function(){

var _tokens = $('input[name=_token]').val();



$('#upload_coupon').on('submit', function(event){

  event.preventDefault();

    var percentage = $('#percentage').val();
    var count = $('#count').val();

  


if (percentage == '') {

$('#message').css('display', 'block');
$('#message').html('Percentage Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (count == '') {

$('#message').css('display', 'block');
$('#message').html('Count Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.placementcoupon.upload') }}",
    method:"POST",
    data:new FormData(this),
    dataType:'JSON',
    contentType:false,
    cache:false,
    processData:false,
    success:function(data){

   console.log(data);   


   if (data == 'success') {

   	$('#loader').hide();
   	$('#message').hide();

   	swal("Success!", "Create Successfully", "success");


  $('#percentage').val('');
  $('#count').val('');
	

   }else{

   	 	$('#loader').hide();
   	$('#message').hide();

   	swal("Error!", data, "error");

   }







    }


  });

  	}




  }


});









	});
</script>


@endsection