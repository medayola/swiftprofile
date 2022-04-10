@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Task File Upload</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">{{$task->task_unique_code}}</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.task.mytask')}}">Back</a></li>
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
						         <a href="{{route('admin.task.mytask')}}" class="btb btn-success btn-sm right">myRecord <i class="fa fa-book"></i></a>
						</div>
						<div class="box-body">
						  


<form id="upload_backend_user" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}



 <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #000;">My Task File</label>
           <input type="file" name="admin_task_file" id="admin_task_file" class="form-control" accept="application/pdf,.zip,.rar,.7zip,.docx">
           <br>
         <span style="color: red; font-weight: 500;">Uploaded File: @if($task->task_admin_file == '') No File @else 
         <a href="{{$task->task_admin_file}}" class="btn btn-primary btn-sm" target="_blank">Open File</a>
         @endif </span>
           </div>

<input type="hidden" name="id" id="id" value="{{$task->task_id}}">


            <div>
    <div class="loader"></div>
      <button class="btn btn-success btn-sm" type="submit" value="Upload File">
              <i class="fa fa-plus-circle fa-lg"></i> Upload File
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
    CKEDITOR.replace('desc');
  
</script>
<script type="text/javascript">
	
	$(document).ready(function(){

    function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

var _tokens = $('input[name=_token]').val();



$('#upload_backend_user').on('submit', function(event){
  event.preventDefault();

     var admin_task_file = $('#admin_task_file').val();
  


if (admin_task_file == '') {

$('#message').css('display', 'block');
$('#message').html('File Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.task.adminUploadFile') }}",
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

   	swal("Success!", "Uploaded Successfully", "success");


  // $('#name').val('');
  // $('#email').val('');
  // $('#phone_no').val('');
  // $('#user_type').val('');
  // $('#password').val('');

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