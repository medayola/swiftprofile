@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Calender Time</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Edit</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="/admin/calender/viewaddedtimes/{{$time->time_c_id}}">View</a></li>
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
						  


<form id="upload_testimony" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}

<div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Start Time</label>
            <input type="time" name="starting_time" id="starting_time" class="form-control">
<small style="color: #fff; font-weight: 500;">Previous: {{$time->starting_time}}</small>
</div>

        <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">End Time</label>
            <input type="time" name="ending_time" id="ending_time" class="form-control">
<small style="color: #fff; font-weight: 500;">Previous: {{$time->ending_time}}</small>
</div>

    <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Day</label>
      <select class="form-control" id="day_abbr_name" name="day_abbr_name">
        <option value="">Select</option>
        <option value="Sun">Sun</option>
        <option value="Mon">Mon</option>
        <option value="Tue">Tue</option>
        <option value="Wed">Wed</option>
        <option value="Thurs">Thurs</option>
        <option value="Fri">Fri</option>
        <option value="Sat">Sat</option>
      </select>
<small style="color: #fff; font-weight: 500;"></small>
<input type="hidden" name="old_day_abbr_name" id="old_day_abbr_name" value="{{$time->day_abbr_name}}">
</div>

  <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #fff;">Status</label>
             <select class="form-control" id="status" name="status">
               <option value="">Select</option>
               <option value="active">Active</option>
               <option value="inactive">InActive</option>
          
             </select>
             <input type="hidden" name="old_status" id="old_status" value="{{$time->time_status}}">
             <small style="color: #fff; font-weight: 500;"></small>
           </div>

 
<input type="hidden" name="id" id="id" value="{{$time->calender_time_id}}">


 


            <div>
    <div class="loader"></div>
      <button class="btn btn-warning" type="submit">
              <i class="fa fa-pencil"></i> Update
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




    var old_status = $('#old_status').val();
    $('#status').val(old_status);

 var old_day_abbr_name = $('#old_day_abbr_name').val();
    $('#day_abbr_name').val(old_day_abbr_name);


















$('#upload_testimony').on('submit', function(event){



  event.preventDefault();



  var package_id = $('#package_id').val();
  var starting_date = $('#starting_date').val();
var ending_date = $('#ending_date').val();
var day_abbr_name = $('#day_abbr_name').val();
var status = $('#name').val();

  


 if (status == '') {

$('#message').css('display', 'block');
$('#message').html('Status Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (day_abbr_name == '') {
swal("Day Name!", "Field is Required", "info");
  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.calender.updateaddedtime') }}",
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

   	swal("Success!", "Updated Successfully", "success");

    window.location.reload();


  // $('#package_id').val('');
  // $('#starting_date').val('');
  // $('#ending_date').val('');
  // $('#status').val('');
	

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