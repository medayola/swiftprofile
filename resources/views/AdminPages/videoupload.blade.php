@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Brint Controller</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Create</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.brint.uploadedvideos')}}">View</a></li>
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
               <option value="{{$pac->package_id}}">{{$pac->p_name}}</option>
               @endforeach
             </select>
             <small style="color: #fff; font-weight: 500;"></small>
           </div>
   </div>

   <div class="col-md-4">
          <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #fff;">Cohort / Batch</label>
             <select class="form-control" id="calender_id" name="calender_id">
               <option value="">Select</option>
              
             </select>
             <small style="color: #fff; font-weight: 500;"></small>
           </div>
   </div>


   <div class="col-md-4">
               <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Cover Picture</label>
            <input type="file" name="cover_image" id="cover_image" class="form-control" placeholder="Display Name" >
<small style="color: #fff; font-weight: 500;"></small>
</div>
   </div>
  
 </div>



  <div class="row">
   
   <div class="col-md-5">
               <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Video Name</label>
            <input type="text" name="video_name" id="video_name" class="form-control" placeholder="Display Name" >
<small style="color: #fff; font-weight: 500;"></small>
</div>
   </div>
   <div class="col-md-5">
    <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Video Server Name</label>
            <input type="text" name="video_server_name" id="video_server_name" class="form-control" placeholder="must have .mp4 e.t.c" >
<small style="color: #fff; font-weight: 500;"></small>
</div>
   </div>
      <div class="col-md-2">
    <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">By Text</label>
            <input type="text" name="by_text" id="by_text" class="form-control">
<small style="color: #fff; font-weight: 500;"></small>
</div>
   </div>
 </div>

  

 


            <div>
    <div class="loader"></div>
      <button class="btn btn-success" type="submit">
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



$('#upload_testimony').on('submit', function(event){



  event.preventDefault();



  var package_id = $('#package_id').val();
  var video_name = $('#video_name').val();
var video_server_name = $('#video_server_name').val();
var cover_image = $('#cover_image').val();
var calender_id = $('#calender_id').val();
var by_text = $('#by_text').val();


  


if (package_id == '') {

$('#message').css('display', 'block');
$('#message').html('Package Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (calender_id == '') {

$('#message').css('display', 'block');
$('#message').html('Batch / Cohort Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (cover_image == '') {

$('#message').css('display', 'block');
$('#message').html('Cover Picture Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (video_name == '') {

$('#message').css('display', 'block');
$('#message').html('Video Name Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (video_server_name == '') {

$('#message').css('display', 'block');
$('#message').html('Video Server Name Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (by_text == '') {

$('#message').css('display', 'block');
$('#message').html('By Text Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.brint.videouploads') }}",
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


$('#package_id').val('');
$('#video_name').val('');
$('#video_server_name').val('');
$('#cover_image').val('');
$('#calender_id').val('');
$('#by_text').val('');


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












function FetchCalender(package_id=""){

        $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.brint.fetchbatches')}}",
        method:"POST",
        data:{package_id:package_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);
    var option = '<option value="">Select</option>';
    $('#calender_id').empty();
    if (data == '') {
      $('#calender_id').html('<option value="">No Record Found</option>');
    }else{

      $('#calender_id').append(option);
       $.each(data, function(i, value){

        let start_date = new Date(value.starting_date);
        var starting_date = start_date.toLocaleString('en-us', { day: 'numeric', month: 'short', year: 'numeric' });

         let end_date = new Date(value.ending_date);
        var ending_date = end_date.toLocaleString('en-us', { day: 'numeric', month: 'short', year: 'numeric' });

        var calender_id = '<option value="'+value.calender_id+'">'+value.batch_name+' ('+starting_date+' - '+ending_date+')</option>';
          //$('#calender_id').html(option);
          $('#calender_id').append(calender_id); 
      });

    }

          }
        
         })

}







$("#package_id").keyup(function(){

  var package_id = $(this).val();
   
   FetchCalender(package_id);

 });

$("#package_id").bind("change keyup", function(event){
  var package_id = $(this).val();
   
   FetchCalender(package_id);

 });






















	});
</script>


@endsection