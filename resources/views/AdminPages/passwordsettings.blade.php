@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Authentication</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Password Reset</li>
					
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
						<!-- <div class="box-header with-border bg-twitter">
						  <h4 class="box-title" style="color: #fff;">Change Password</h4>
						</div> -->
						<div class="box-body bg-twitter">
						  


<form id="upload_testimony" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}

  <div class="form-group">
     <label for="control-label" style="font-weight: 700; color: #fff;">Old Password</label>
     <input type="password" name="old_password" id="old_password" class="form-control" placeholder="Enter Old Password" >
	 <small style="color: #fff; font-weight: 700;"></small>
     </div>

     <div class="row">
     	<div class="col-md-6">
     		<div class="form-group">
     <label for="control-label" style="font-weight: 700; color: #fff;">Password</label>
     <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password" >
	 <small style="color: #fff; font-weight: 700;"></small>
     </div>
     	</div>
     	<div class="col-md-6">
     		 <div class="form-group">
     <label for="control-label" style="font-weight: 700; color: #fff;">Password Confirmation</label>
     <input type="password" name="password_again" id="password_again" class="form-control" placeholder="Enter Password Again" >
	 <small style="color: #fff; font-weight: 700;"></small>
     </div>
     	</div>
     </div>

     

    

 


            <div>
    <div class="loader"></div>
      <button class="btn btn-warning btn-sm" type="submit" value="Change Password">
              <i class="fa fa-pencil fa-lg"></i> Change Password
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
<script type="text/javascript">
	
	$(document).ready(function(){

var _tokens = $('input[name=_token]').val();



$('#upload_testimony').on('submit', function(event){



  event.preventDefault();



  var old_password = $('#old_password').val();
  var password = $('#password').val();
  var password_again = $('#password_again').val();

  


if (old_password == '') {

$('#message').css('display', 'block');
$('#message').html('Old Password Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (password == '') {

$('#message').css('display', 'block');
$('#message').html('Password Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (password_again == '') {

$('#message').css('display', 'block');
$('#message').html('Password Again Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (password != password_again) {

$('#message').css('display', 'block');
$('#message').html('Password and Password Again Not Match');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  $('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.account.passwordupdate') }}",
    method:"POST",
    data:new FormData(this),
    dataType:'JSON',
    contentType:false,
    cache:false,
    processData:false,
    success:function(data){

   //console.log(data);   


   if (data == 'success') {

   	$('#loader').hide();
   	$('#message').hide();

   	swal("Success!", "Changed Successfully", "success");


  $('#old_password').val('');
  $('#password').val('');
  $('#password_again').val('');
	

   }else{

   	 	$('#loader').hide();
   	$('#message').css('display', 'block');
$('#message').html(data);
$('#message').addClass('alert-danger');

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