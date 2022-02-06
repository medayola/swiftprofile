@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Ads</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Edit</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.ads.view')}}">View</a></li>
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
 	
 			<div class="col-md-6">
 				  <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Link</label>
            <input type="text" name="link" id="link" class="form-control" placeholder="Url" value="{{$ad->link}}">
            <input type="hidden" name="id" id="id" value="{{$ad->ads_id}}">
<small style="color: #fff; font-weight: 500;"></small>
</div>
 			</div>

 	<div class="col-md-6">
 		
  <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Image</label>
            <input type="file" name="image" id="image" class="form-control" >
<small style="color: #fff; font-weight: 500;"></small>
<img src="/images/preview/{{$ad->image}}" width="300px;">
</div>
 	</div>


 	</div>

 	<div class="col-md-12">
 		
 		<div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Desc</label>
  
            <textarea class="form-control" name="desc" id="desc" rows="8">{!! $ad->desc !!}</textarea>
<small style="color: #fff; font-weight: 500;"></small>
</div>



            <div>
    <div class="loader"></div>
      <button class="btn btn-warning" type="submit" value="Edit Ads">
               Edit Ads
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

var _tokens = $('input[name=_token]').val();



$('#upload_testimony').on('submit', function(event){

     for (instance in CKEDITOR.instances) 
{
    CKEDITOR.instances[instance].updateElement();
}

  event.preventDefault();


  var link = $('#link').val();
  var image = $('#image').val();
  var desc = $('#desc').val();

  
// else if (image == '') {

// $('#message').css('display', 'block');
// $('#message').html('Image Field Must not be empty');
// $('#message').addClass('alert-danger');


//   }

if (link == '') {

$('#message').css('display', 'block');
$('#message').html('Link Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (desc == '') {

$('#message').css('display', 'block');
$('#message').html('Desc Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
  	if (confirm("Are you sure?")) {

  		$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

  		$('#loader').show();
$.ajax({
    url:"{{ route('admin.ads.update') }}",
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

   	swal("Success!", "Update Successfully", "success");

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