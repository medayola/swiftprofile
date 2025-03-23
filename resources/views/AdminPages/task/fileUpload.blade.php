@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Task</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">{{$task->task_unique_code}} - {{$type}}</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.task.index')}}">Back</a></li>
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
						         <a href="{{route('admin.task.index')}}" class="btb btn-success btn-sm right">Record <i class="fa fa-book"></i></a>
						</div>

            @if($type == 'Upload')
						<div class="box-body">
						  


<form id="upload_backend_user" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}



 <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #000;">Task File</label>
           <input type="file" name="task_file" id="task_file" class="form-control" accept="application/pdf,.zip,.rar,.7zip,.docx">
           <br>
         <small style="color: #000; font-weight: 500;">Uploaded File: @if($task->task_file == '') No File @else 
         <a href="{{$task->task_file}}" class="btn btn-primary btn-sm" target="_blank">Open File</a>
         @endif </small>
           </div>

<input type="hidden" name="id" id="id" value="{{$task->task_id}}">
     <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Description </label>
            
    <textarea name="desc" id="desc" class="form-control" placeholder="Enter Description">{!! $task->task_desc !!}</textarea>
<small style="color: red; font-weight: 500;">Update Description, that's if you have any additional message</small>
</div>

            <div>
    <div class="loader"></div>
      <button class="btn btn-success btn-sm" type="submit" value="Upload File">
              <i class="fa fa-plus-circle fa-lg"></i> Upload File
              </button>
              

</div>  
          
 	</div>

  @else
        <div class="box-body">
              


<form id="update_status" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}



 <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #000;">Status</label>
           <select class="form-control" id="task_status" name="task_status">
            <option value="">Select</option>
           <!--   <option value="OK">OK - represent, admin status seen/recieved</option> -->
             <option value="reviewing">Review - means, you're reviewing admin update</option>
             <option value="correction">Correct - this means error was found in the admin update and it requires immediate amendment.</option>
             <option value="completed">Complete - means the task has been completed</option>
           </select>
           <small style="color: #000; font-weight: 500;">Previous Status: {{$task->task_status}} --- Admin Status: {{$task->task_admin_status}}</small>
           </div>

<input type="hidden" name="id" id="id" value="{{$task->task_id}}">
     <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Description </label>
            
    <textarea name="task_desc" id="task_desc" class="form-control" placeholder="Enter Description">{!! $task->task_desc !!}</textarea>
<small style="color: red; font-weight: 500;">Update Description, that's if you have any additional message</small>
</div>

            <div>
    <div class="loader"></div>
      <button class="btn btn-success btn-sm" type="submit" value="Upload File">
              <i class="fa fa-plus-circle fa-lg"></i> Upload File
              </button>
              

</div>  
          
  </div>
  @endif
 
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

 <script>
    CKEDITOR.replace('task_desc');
  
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

     for (instance in CKEDITOR.instances) 
{
    CKEDITOR.instances[instance].updateElement();
}

  event.preventDefault();

     var task_file = $('#task_file').val();
     var desc = $('#desc').val();
  


if (task_file == '') {

$('#message').css('display', 'block');
$('#message').html('File Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (desc == '') {

$('#message').css('display', 'block');
$('#message').html('Description Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.task.uploadFile') }}",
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


















$('#update_status').on('submit', function(event){

     for (instance in CKEDITOR.instances) 
{
    CKEDITOR.instances[instance].updateElement();
}

  event.preventDefault();

     var task_status = $('#task_status').val();
     var task_desc = $('#task_desc').val();
  


if (task_status == '') {

$('#message').css('display', 'block');
$('#message').html('Status Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (task_desc == '') {

$('#message').css('display', 'block');
$('#message').html('Description Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
    if (confirm("Are you sure?")) {

      $('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

      $('#loader').show();
$.ajax({
    url:"{{ route('admin.task.updateStatus') }}",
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