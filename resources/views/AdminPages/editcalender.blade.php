@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Calender</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Edit</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.calender.view')}}">View</a></li>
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

<div class="row">
    <div class="col-md-4">
      <div class="form-group">
<label for="control-label" style="font-weight: 500; color: #fff;">Batch Name</label>
<input type="text" name="batch_name" id="batch_name" class="form-control" placeholder="Enter Batch Name" value="{{$calender->batch_name}}">
<small style="color: #fff; font-weight: 500;"></small>
</div>
    </div>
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
           <input type="hidden" name="old_package_id" id="old_package_id" value="{{$calender->c_p_id}}">
    </div>
    <div class="col-md-4">
      <div class="form-group">
<label for="control-label" style="font-weight: 500; color: #fff;">Starting Date</label>
<input type="date" name="starting_date" id="starting_date" class="form-control">
<small style="color: #fff; font-weight: 500;">previous: {{$calender->starting_date}}</small>
</div>
    </div>
  </div>


<div class="row">
    <div class="col-md-6">
           <div class="form-group">
<label for="control-label" style="font-weight: 500; color: #fff;">Ending Date</label>
<input type="date" name="ending_date" id="ending_date" class="form-control" >
<small style="color: #fff; font-weight: 500;">previous: {{$calender->ending_date}}</small>
</div>
    </div>
    <div class="col-md-6">
            <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #fff;">Status</label>
             <select class="form-control" id="status" name="status">
               <option value="">Select</option>
               <option value="active">Active</option>
               <option value="inactive">InActive</option>
               <option value="started">Start</option>
               <option value="ended">End</option>
             </select>
             <input type="hidden" name="old_status" id="old_status" value="{{$calender->status}}">
             <small style="color: #fff; font-weight: 500;"></small>
           </div>
    </div>
  </div>
 
<input type="hidden" name="id" id="id" value="{{$calender->calender_id}}">


 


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



var old_package_id = $('#old_package_id').val();
    $('#package_id').val(old_package_id);
    var old_status = $('#old_status').val();
    $('#status').val(old_status);


















$('#upload_testimony').on('submit', function(event){



  event.preventDefault();



  var package_id = $('#package_id').val();
  var starting_date = $('#starting_date').val();
var ending_date = $('#ending_date').val();
var status = $('#status').val();
var batch_name = $('#batch_name').val();

  


if (batch_name == '') {

$('#message').css('display', 'block');
$('#message').html('Batch Name Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (package_id == '') {

$('#message').css('display', 'block');
$('#message').html('Package Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (status == '') {

$('#message').css('display', 'block');
$('#message').html('Status Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.calender.update') }}",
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