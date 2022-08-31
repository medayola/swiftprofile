@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Job Category</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Edit / {{$cat->category_name}}</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.careers.category.view')}}">View</a></li>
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
						  


<form id="update_job_category" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}

            <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" value="{{$cat->category_name}}">
<small style="color: #fff; font-weight: 500;"></small>
</div>

 
<input type="hidden" name="id" id="id" value="{{$id}}">

            <div>
    <div class="loader"></div>
      <button class="btn btn-warning btn-sm" type="submit" value="Update">
              <i class="fa fa-pencil fa-lg"></i> Update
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



$('#update_job_category').on('submit', function(event){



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
    url:"{{ route('admin.careers.category.update') }}",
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


 // $('#name').val('');
	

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