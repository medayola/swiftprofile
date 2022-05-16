@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Badges and Certificates</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">{{$calender->batch_name}}</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.badge.create')}}">Create</a></li>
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
						 <a href="{{route('admin.badge.create')}}" class="btb btn-primary btn-sm right">Create <i class="fa fa-plus"></i></a>
						</div>
						<div class="box-body">
						  
              <div class="row">
              @foreach($badges as $badge)

              
     <div class="col-lg-4 col-12">
          <div class="box box-widget widget-user">
          <div class="widget-user-header bg-img" style="background: url({{$badge->cover_image}}) center center;" data-overlay="5">
            <h3 class="widget-user-username text-white">{{$badge->user->name}}</h3>
            <h6 class="widget-user-desc text-white-70">{{$badge->user->phone_no}} - {{$badge->user->country_name}}</h6>
          </div>
          <div class="widget-user-image">
            <img class="rounded-circle bg-warning-light" src="/../../../images/avatar/{{$badge->user->icon}}" alt="User Avatar">
          </div>
          <div class="box-footer">
            <div class="row mt-30">
            <div class="col-sm-4">
              <div class="description-block">
              <h5 class="description-header"><a href="{{$badge->cert}}" target="_blank"><i class="fa fa-download" title="Download or Open"></i></a></h5>
              <a href="{{$badge->cert}}" target="_blank"><span class="description-text text-fade">{{strtoupper('Download')}}</span></a>
              </div>
            </div>
            <div class="col-sm-4 be-1 bs-1">
              <div class="description-block">
              <h5 class="description-header"><i class="fa fa-user" title="{{$badge->name}}"></i></h5>
              <span class="description-text text-fade"><?php   
                       
                        echo strtok($badge->name, " ");?></span>
              </div>
            </div>
            @if(auth()->guard('admin')->user()->type == 'Admin')
            <div class="col-sm-4">
              <div class="description-block">
              <h5 class="description-header">@if($badge->badge_status == 1) <i class="fa fa-check color-info" style="color: green;" id="action_btn" data-type="inactive" data-id="{{$badge->badge_id}}" title="Active"></i>@else <i class="fa fa-times" style="color: red;" id="action_btn" data-type="active" data-id="{{$badge->badge_id}}" title="Inactive" ></i> @endif @if($badge->by == auth()->guard('admin')->user()->id) <i class="fa fa-times" style="color: red;" id="action_btn" data-type="delete" data-id="{{$badge->badge_id}}" title="Revoke" ></i> @else @endif</h5>
              <span class="description-text text-fade">Action</span>
              </div>
            </div>
            @else

             <div class="col-sm-4">
              <div class="description-block">
              <h5 class="description-header">@if($badge->badge_status == 1) <i class="fa fa-check color-info" style="color: green;" title="Active"></i>@else <i class="fa fa-times" style="color: red;" title="Inactive" ></i> @endif @if($badge->by == auth()->guard('admin')->user()->id) <i class="fa fa-times" style="color: red;" id="action_btn" data-type="delete" data-id="{{$badge->badge_id}}" title="Revoke" ></i> @else @endif</h5>
              <span class="description-text text-fade">Action</span>
              </div>
            </div>

            @endif
            </div>
          </div>
          </div>
        </div>


              @endforeach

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

var _tokens = $('input[name=_token]').val();

$('body').delegate('#action_btn', 'click', function(e){

    e.preventDefault();
    var type = $(this).data('type');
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
    url:"{{route('admin.badge.action')}}",
    method:"POST",
    data:{id:id,type:type,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 1) {
    swal({
    title: "Success!",
    text: "Done successfully",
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

@include('AdminInc.coupon_assign')
@endsection