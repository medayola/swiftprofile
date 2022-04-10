@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Backend User</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Edit</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.backend.user.index')}}">View</a></li>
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
						         <a href="{{route('admin.backend.user.index')}}" class="btb btn-success btn-sm right">Record <i class="fa fa-book"></i></a>
						</div>
						<div class="box-body">
						  


<form id="upload_backend_user" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}



<div class="row">
  <div class="col-md-6">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" value="{{$admin->name}}">
<small style="color: #000; font-weight: 500;"></small>
</div>
  </div>
  <div class="col-md-6">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Email Address</label>
            <input type="email" name="email" id="email" class="form-control" value="{{$admin->email}}">
<small style="color: #000; font-weight: 500;"></small>
</div>
  </div>
</div>


<div class="row">
  <div class="col-md-4">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Phone Number</label>
            <input type="number" name="phone_no" id="phone_no" class="form-control" placeholder="Enter Phone Number" value="{{$admin->phone_no}}">
<small style="color: #000; font-weight: 500;"></small>
</div>
  </div>
  <div class="col-md-4">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">User-Type</label>
            <select name="user_type" id="user_type" class="form-control">
              <option value="">Select</option>
              <option value="Admin">Admin</option>
             <option value="Finance LEAD">Finance LEAD</option>
              <option value="GMHR">GMHR</option>
              <option value="GMHR LEAD">GMHR LEAD</option>
              <option value="ENGR">ENGR</option>
              <option value="ENGR LEAD">ENGR LEAD</option>
              <option value="OPS">OPS</option>
              <option value="OPS LEAD">OPS LEAD</option>
            </select>
<small style="color: #000; font-weight: 500;"></small>
<input type="hidden" name="old_user_type" id="old_user_type" value="{{$admin->type}}">
<input type="hidden" name="id" id="id" value="{{$admin->id}}">
</div>
  </div>
    <div class="col-md-4">
      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Password <i class="fa fa-lock"></i></label>
            <input type="text" name="password" id="password" class="form-control" placeholder="Enter Password" >
<small style="color: #000; font-weight: 500;">Optional</small>
</div>
  </div>
</div>

 


            <div>
    <div class="loader"></div>
      <button class="btn btn-warning" type="submit" value="Add Slide">
              <i class="fa fa-plus-circle fa-lg"></i> Update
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
var old_user_type = $('#old_user_type').val();
$('#user_type').val(old_user_type);


$('#upload_backend_user').on('submit', function(event){

  event.preventDefault();

    var name = $('#name').val();
    var email = $('#email').val();
     var phone_no = $('#phone_no').val();
    var user_type = $('#user_type').val();
    var password = $('#password').val();

  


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


  }else if (user_type == '') {

$('#message').css('display', 'block');
$('#message').html('User Type Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.backend.user.update') }}",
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

   	swal("Success!", "Updated Successfully", "success");

    window.location.reload();


	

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