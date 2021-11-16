@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Content Overview</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Create</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.category.view')}}">View</a></li>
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
						  


<form id="upload_testimony" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}

      

 

 <div class="row">
   <div class="col-md-4">
           <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Package</label>
           <select class="form-control" id="package_id" name="package_id">
             <option value="">Select</option>
             @foreach($packages as $pac)
             <option value="">{{$pac->package_id}}</option>
             @endforeach
           </select>
<small style="color: #fff; font-weight: 500;"></small>
</div>
   </div>
   <div class="col-md-4">
          <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Image</label>
            <input type="file" name="file_name" id="file_name" class="form-control">
<small style="color: #fff; font-weight: 500;"></small>
</div>
   </div>
   <div class="col-md-4">
         <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Duration</label>
            <input type="text" name="duration" id="duration" class="form-control" placeholder="Enter Duration" >
<small style="color: #fff; font-weight: 500;"></small>
</div>
   </div>
 </div>


   <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Course Overview</label>
  
            <textarea class="form-control" name="course_overview" id="course_overview" placeholder="Say Something Here......" rows="8"></textarea>
<small style="color: #fff; font-weight: 500;"></small>
</div>


 <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Training Prerequisite</label>
  
            <textarea class="form-control" name="training_prere" id="training_prere" placeholder="Say Something Here......" rows="8"></textarea>
<small style="color: #fff; font-weight: 500;"></small>
</div>

<div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Training Format & Setup</label>
  
            <textarea class="form-control" name="training_format" id="training_format" placeholder="Say Something Here......" rows="8"></textarea>
<small style="color: #fff; font-weight: 500;"></small>
</div>



<div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Course Content</label>
  
            <textarea class="form-control" name="course_content" id="course_content" placeholder="Say Something Here......" rows="8"></textarea>
<small style="color: #fff; font-weight: 500;"></small>
</div>


<div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Learning Outcome</label>
  
            <textarea class="form-control" name="learning_outcome" id="learning_outcome" placeholder="Say Something Here......" rows="8"></textarea>
<small style="color: #fff; font-weight: 500;"></small>
</div>


<div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Potential Job Roles</label>
  
            <textarea class="form-control" name="potential_job" id="potential_job" placeholder="Say Something Here......" rows="8"></textarea>
<small style="color: #fff; font-weight: 500;"></small>
</div>






            <div>
    <div class="loader"></div>
      <button class="btn btn-success" type="submit" value="Add Slide">
              <i class="fa fa-plus-circle fa-lg"></i> Create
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
    CKEDITOR.replace('course_overview');
    CKEDITOR.replace('training_prere');
    CKEDITOR.replace('training_format');
    CKEDITOR.replace('course_content');
    CKEDITOR.replace('learning_outcome');
    CKEDITOR.replace('potential_job');
  
</script>
<script type="text/javascript">
	
	$(document).ready(function(){

var _tokens = $('input[name=_token]').val();



$('#upload_testimony').on('submit', function(event){



  event.preventDefault();



  var name = $('#name').val();

  


if (name == '') {

$('#message').css('display', 'block');
$('#message').html('Name Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.category.upload') }}",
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

   	swal("Success!", "Inserted Successfully", "success");


  $('#name').val('');
	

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