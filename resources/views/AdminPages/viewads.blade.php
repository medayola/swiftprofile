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
								<li class="breadcrumb-item" aria-current="page">View</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.ads.create')}}">Create</a></li>
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>

		<!-- Main content -->
		<section class="content">
			<div class="row">
		


@foreach($ads as $ad)


						  <div class="col-md-6 col-lg-4">
				<div class="box box-inverse bg-dark">
				  <div class="box-header no-border">
				  	<a href="edit/{{$ad->ads_id}}" style="color: #fff;"><span class="fa fa-pencil fs-30"></span></a>
					
					  <div class="box-tools pull-right">
						<a href="{{$ad->link}}" class="btn btn-success btn-sm">Link</a>
					  </div>
				  </div>
				  <blockquote class="blockquote blockquote-inverse no-border m-0 py-15">
            <img src="/images/preview/{{$ad->image}}"  class="img-fluid" >
					<p>{!! $ad->desc !!}<br/></p>
					<div class="flexbox">
			
					  <span><i class="fa fa-trash" style="color: red;" data-id="{{$ad->ads_id}}" id="delete_ad" ></i></span>
					</div>
				  </blockquote>
				</div>
			  </div>

			  @endforeach




			</div>
		</section>
		<!-- /.content -->
	  
	  </div>
  </div>
  <!-- /.content-wrapper -->

  <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
  <script type="text/javascript">
  	$(document).ready(function(){

var _tokens = $('input[name=_token]').val();




  		$('body').delegate('#delete_ad', 'click', function(e){

    e.preventDefault();
    var id = $(this).data('id');

  


swal({
      title: "Are you sure?",
      text:"",
      icon: "warning",
      buttons: [
        'No, cancel it!',
        'Yes, I am sure!'
      ],
      dangerMode: true,
    }).then(function(isConfirm) {
      if (isConfirm) {

       
        $.ajax({

    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},    
    url:"{{route('admin.ads.delete')}}",
    method:"POST",
    data:{id:id,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 'success') {
    swal({
    title: "Success!",
    text: "deleted successfully",
    icon: "success",
    timer: 3000,
    showConfirmButton: false

  })
     $('.overlays').hide();
     window.location.reload();
    }else{
          swal({
    title: "Opps!",
    text: data,
    icon: "error",
    timer: 3000,
    showConfirmButton: false

  })
 $('.overlays').hide();
    }
    
    
       
    }

})       



      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })


    //}

});










  	});
  </script>



@endsection