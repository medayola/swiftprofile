@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Payment System</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Edit</li>
								<li class="breadcrumb-item active" aria-current="page">{{$system->country_name}}</li>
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
						  <h4 class="box-title" style="color: #fff;">Edit</h4>
						</div>
						<div class="box-body bg-twitter">
						  


<form id="upload_payment" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}

 
<div class="row">
  <div class="col-md-8">
          <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Country Name</label>
            <input type="text" name="country_name" id="country_name" class="form-control" placeholder="Enter Country Name" value="{{$system->country_name}}" >
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>
  <div class="col-md-4">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Abbr</label>
            <input type="text" name="abbr" id="abbr" class="form-control" placeholder="Enter Abbr" value="{{$system->abbr}}">
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>
</div>


<div class="row">
  <div class="col-md-4">      
    <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Rate</label>
            <input type="text" name="rate" id="rate" class="form-control" placeholder="Enter Rate" value="{{$system->rate}}">
<small style="color: #fff; font-weight: 500;"></small>
</div>
</div>
  <div class="col-md-4">
    <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Payment Code</label>
            <input type="text" name="payment_code" id="payment_code" class="form-control" placeholder="Enter Payment Code" value="{{$system->payment_code}}">
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>
  <div class="col-md-4">
         <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Payment Symbol</label>
            <input type="text" name="payment_symbol" id="payment_symbol" class="form-control" placeholder="Enter Payment Symbol" value="{{$system->payment_symbol}}">
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>
</div>


<input type="hidden" name="payment_system_id" id="payment_system_id" value="{{$system->payment_system_id}}">
            <div>
    <div class="loader"></div>
      <button class="btn btn-warning" type="submit">
              <i class="fa fa-pencil"></i> Update
              </button>
              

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



$('#upload_payment').on('submit', function(event){

  event.preventDefault();


  var country_name = $('#country_name').val();
  var abbr = $('#abbr').val();
  var rate = $('#rate').val();
  var payment_symbol = $('#payment_symbol').val();
  var payment_code = $('#payment_code').val();
  


if (country_name == '') {

$('#message').css('display', 'block');
$('#message').html('Country Name Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (abbr == '') {

$('#message').css('display', 'block');
$('#message').html('Abbr Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (rate == '') {

$('#message').css('display', 'block');
$('#message').html('Rate Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (payment_code == '') {

$('#message').css('display', 'block');
$('#message').html('Payment Code Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (payment_symbol == '') {

$('#message').css('display', 'block');
$('#message').html('Payment Symbol Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.paymentsystem.update') }}",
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

   	swal("Success!", "Updated Successfully", "success");

  
 //  $('#country_name').val('');
	// $('#abbr').val('');
 //  $('#rate').val('');
 //  $('#payment_code').val('');
 //  $('#payment_symbol').val('');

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