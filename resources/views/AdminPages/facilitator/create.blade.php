@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Facilitator</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Create</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.facilitator.account.index')}}">View</a></li>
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
						<div class="box-header with-border">
						         <a href="{{route('admin.facilitator.account.index')}}" class="btb btn-success btn-sm right">Record <i class="fa fa-book"></i></a>
						</div>
						<div class="box-body">
						  


<form id="create_facilitators_account" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}



<div class="row">
  <div class="col-md-4">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" >
<small style="color: #000; font-weight: 500;"></small>
</div>
  </div>
  <div class="col-md-4">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Email Address</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Enter Email Address" >
<small style="color: #000; font-weight: 500;"></small>
</div>
  </div>
    <div class="col-md-4">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Signed Contract</label>
            <input type="file" name="contract" id="contract" class="form-control" accept="application/pdf,.zip,.rar,.7zip,.docx" >
<small style="color: #000; font-weight: 500;">Optional</small>
</div>
  </div>
</div>


<div class="row">
  <div class="col-md-3">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Phone Number</label>
            <input type="number" name="phone_no" id="phone_no" class="form-control" placeholder="Enter Phone Number" >
<small style="color: #000; font-weight: 500;"></small>
</div>
  </div>
   <div class="col-md-4">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Job Title</label>
            <input type="text" name="job_title" id="job_title" class="form-control" placeholder="Job Title" >
<small style="color: #000; font-weight: 500;"></small>
</div>
  </div>
  <div class="col-md-2">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Currency</label>
            <select name="currency" id="currency" class="form-control">
            
            </select>
<small style="color: #000; font-weight: 500;"></small>
</div>
  </div>
    <div class="col-md-3">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Password <i class="fa fa-lock"></i></label>
            <input type="text" name="password" id="password" class="form-control" placeholder="Enter Password" >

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

    function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

var _tokens = $('input[name=_token]').val();



$('#create_facilitators_account').on('submit', function(event){

  event.preventDefault();

    var name = $('#name').val();
    var email = $('#email').val();
     var phone_no = $('#phone_no').val();
    var contract = $('#contract').val();
    var currency = $('#currency').val();
    var password = $('#password').val();
    var job_title = $('#job_title').val();

  


if (name == '') {

$('#message').css('display', 'block');
$('#message').html('Name Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (email == '') {

$('#message').css('display', 'block');
$('#message').html('Email Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (validateEmail(email) == false) {

$('#message').css('display', 'block');
$('#message').html('Invalid Email Address');
$('#message').addClass('alert-danger');

  }else if (phone_no == '') {

$('#message').css('display', 'block');
$('#message').html('Phone Number Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (job_title == '') {

$('#message').css('display', 'block');
$('#message').html('Job Title Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (currency == '') {

$('#message').css('display', 'block');
$('#message').html('User-Type Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (password == '') {

$('#message').css('display', 'block');
$('#message').html('Password Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.facilitator.account.upload') }}",
    method:"POST",
    data:new FormData(this),
    dataType:'JSON',
    contentType:false,
    cache:false,
    processData:false,
    success:function(data){

   console.log(data);   


   if (data == 1) {

   	$('#loader').hide();
   	$('#message').hide();

   	swal("Success!", "Created Successfully", "success");


  $('#name').val('');
  $('#email').val('');
  $('#phone_no').val('');
  $('#currency').val('');
  $('#contract').val('');
  $('#password').val('');
    $('#job_title').val('');

	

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




getCountries();

        function getCountries(){


             $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('main.fetchcountries')}}",
        method:"POST",
        data:{_tokens:_tokens},
        success:function(data){

    //console.log(data);

    $('#currency').empty();

    var e_option = '<option value="">Select a Currency</option>';
     $('#currency').append(e_option);
     $.each(data, function(i, value){
        
        var currency = '<option value="'+value.payment_symbol+'">'+value.payment_symbol+' - '+value.payment_code+'</option>';
            $('#currency').append(currency);

 
});



                }
        
         })

        }  









	});
</script>


@endsection