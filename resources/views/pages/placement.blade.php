@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Placement</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Registration</li>
					
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>



		<!-- Main content -->
		<section class="content">
	    <div class="container h-p100">
        <div class="row align-items-center justify-content-md-center h-p100">   
            
            <div class="col-12">
                <div class="row justify-content-center g-0">
                    <div class="col-lg-5 col-md-5 col-12">
                        <div class="bg-white rounded10 shadow-lg">
                            <div class="content-top-agile p-20 pb-0">
                                <h2 class="text-primary fw-600">Placement</h2>
                                <p class="mb-0 text-fade">Registration.</p>                          
                            </div>
                            <div class="p-40">
                        
<form id="submit_application_form" method="POST" enctype="multipart/form-data" >
<div class="alert" id="message" style="display: none;"></div>

   <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">First Name <i class="fa fa-info-circle" style="color: red;"></i></label>
    <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name" >
<small style="color: #fff; font-weight: 500;"></small>
</div>


      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Last Name <i class="fa fa-info-circle" style="color: red;"></i></label>
    <input type="text" name="second_name" id="second_name" class="form-control" placeholder="Second Name" >
<small style="color: #fff; font-weight: 500;"></small>
</div>

    <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Main Contact Number <i class="fa fa-info-circle" style="color: red;"></i></label>
    <input type="text" name="contact_number" id="contact_number" class="form-control" placeholder="Main Contact Number" >
<small style="color: #fff; font-weight: 500;"></small>
</div>


      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">School Name <i class="fa fa-info-circle" style="color: red;"></i></label>
    <input type="text" name="school_name" id="school_name" class="form-control" placeholder="School Name" >
<small style="color: #fff; font-weight: 500;"></small>
</div>



  <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Course <i class="fa fa-info-circle" style="color: red;"></i></label>
    <input type="text" name="course" id="course" class="form-control" placeholder="Course" >
<small style="color: #fff; font-weight: 500;"></small>
</div>


 <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Starting Date <i class="fa fa-info-circle" style="color: red;"></i></label>
    <input type="date" name="starting_date" id="starting_date" class="form-control" >
<small style="color: #fff; font-weight: 500;"></small>
</div>

 <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Ending Date <i class="fa fa-info-circle" style="color: red;"></i></label>
    <input type="date" name="ending_date" id="ending_date" class="form-control" >
<small style="color: #fff; font-weight: 500;"></small>
</div>

        <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Upload your CV <i class="fa fa-info-circle" style="color: red;"></i></label>
            <input type="file" name="cv" id="cv" class="form-control" accept="application/pdf,.zip,.rar,.7zip,.docx" >
<small style="color: #fff; font-weight: 500;"></small>
</div>

   


                    {{ csrf_field() }}

    <div>
    <div class="loader"></div>
      <button class="btn btn-success btn-sm" type="submit">
              Submit
      </button>
              

</div> 

    </form> 


                            </div>                      
                        </div>
                    </div>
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

    function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


var _tokens = $('input[name=_token]').val();


$('#submit_application_form').on('submit', function(event){

  event.preventDefault();

  var first_name = $('#first_name').val();
  var second_name = $('#second_name').val();
  var school_name = $('#school_name').val();
  var course = $('#course').val();
  var cv = $('#cv').val();
    var contact_number = $('#contact_number').val();
  var starting_date = $('#starting_date').val();
  var ending_date = $('#ending_date').val();
  

  if (first_name == '') {
swal("First Name!", "Field is Required", "info");
  }else if (second_name == '') {
swal("Last Name!", "Field is Required", "info");
  }else if (contact_number == '') {
swal("Contact Number!", "Field is Required", "info");
  }else if (school_name == '') {
swal("School Name!", "Field is Required", "info");
  }else if (course == '') {
swal("Course!", "Field is Required", "info");
  }else if (starting_date == '') {
swal("Starting Date!", "Field is Required", "info");
  }else if (ending_date == '') {
swal("Ending Date!", "Field is Required", "info");
  }else if (cv == '') {
swal("Cv!", "Field is Required", "info");
  }else{

    if (confirm("Are you sure?")) {
$.ajax({
    url:"{{ route('user.placement.create') }}",
    method:"POST",
    data:new FormData(this),
    dataType:'JSON',
    contentType:false,
    cache:false,
    processData:false,
    success:function(data){

   console.log(data);   


  if (data == 1) {

swal("Success!", "Submitted Successfully", "success");

    $('#first_name').val('');
  $('#second_name').val('');
  $('#school_name').val('');
  $('#course').val('');
  $('#cv').val('');

    }else{

swal("Opps!", data, "error");

    }





    }


  });

    }


}




});







	});
</script>




@endsection