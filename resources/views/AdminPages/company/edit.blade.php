@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Placement Controller</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Edit Company</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.company.index')}}">View Record</a></li>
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
						  <h4 class="box-title" style="color: #fff;">Create</h4>
						</div> -->
						<div class="box-body">
						  


<form id="upload_testimony" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}


 <div class="row">
   <div class="col-md-4">
     <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Company Name</label>
            <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company Name" value="{{$com->company_name}}">
<small style="color: #000; font-weight: 500;"></small>
</div>
   </div>
   <div class="col-md-4">
                <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Company Number</label>
            <input type="text" name="company_phone_no" id="company_phone_no" class="form-control" placeholder="Company Number" value="{{$com->company_phone_no}}">
<small style="color: #000; font-weight: 500;"></small>
</div>
   </div>
   <div class="col-md-4">
     <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Company Email</label>
            <input type="email" name="company_email" id="company_email" class="form-control" placeholder="Company Email" value="{{$com->company_email}}">
<small style="color: #000; font-weight: 500;"></small>
</div>
   </div>
 </div>




              <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Company Url</label>
            <input type="text" name="company_url" id="company_url" class="form-control" placeholder="Company Url" value="{{$com->company_url}}">
<small style="color: #000; font-weight: 500;"></small>
</div>

  
              <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Company Gov.uk</label>
            <input type="text" name="company_gov_uk" id="company_gov_uk" class="form-control" placeholder="Company Gov.uk" value="{{$com->company_gov_uk}}">
<small style="color: #000; font-weight: 500;"></small>
</div>


<input type="hidden" name="id" id="id" value="{{$com->company_id}}">
  

 


            <div>
    <div class="loader"></div>
      <button class="btn btn-warning btn-sm" type="submit">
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

var _tokens = $('input[name=_token]').val();



$('#upload_testimony').on('submit', function(event){



  event.preventDefault();



var company_name = $('#company_name').val();
var company_phone_no = $('#company_phone_no').val();
var company_email = $('#company_email').val();
var company_url = $('#company_url').val();
var company_gov_uk = $('#company_gov_uk').val();


  


if (company_name == '') {

$('#message').css('display', 'block');
$('#message').html('Company Name Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (company_phone_no == '') {

$('#message').css('display', 'block');
$('#message').html('Company Phone Number Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (company_email == '') {

$('#message').css('display', 'block');
$('#message').html('Company Email Address Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (company_url == '') {

$('#message').css('display', 'block');
$('#message').html('Company Url Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (company_gov_uk == '') {

$('#message').css('display', 'block');
$('#message').html('Company Gov.uk Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.company.update') }}",
    method:"POST",
    data:new FormData(this),
    dataType:'JSON',
    contentType:false,
    cache:false,
    processData:false,
    success:function(data){

   //console.log(data);   


   if (data == 1) {

   	$('#loader').hide();
   	$('#message').hide();

   	swal("Success!", "Updated Successfully", "success");


// $('#company_url').val('');
// $('#company_email').val('');
// $('#company_name').val('');
// $('#company_phone_no').val('');
// $('#company_gov_uk').val('');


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