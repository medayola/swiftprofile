@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Backend</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Users</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.backend.user.create')}}">Create</a></li>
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
						 <a href="{{route('admin.backend.user.create')}}" class="btb btn-primary btn-sm right">Create <i class="fa fa-plus"></i></a>
						</div>
						<div class="box-body">
						  




<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr style="font-size: 11px;">
                                                      <th>#</th>
                                                        <th>Name</th>
                                                      <th>Email Address</th>
                                                      <th>Phone Number</th>
                                                      <th>User-Type</th>
                                                      <th>Edit Account</th>
                                                        <th>Created At</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 11px;">
                                                    <th>#</th>
                                                       <th>Name</th>
                                                      <th>Email Address</th>
                                                      <th>Phone Number</th>
                                                      <th>User-Type</th>
                                                      <th>Edit Account</th>
                                                        <th>Created At</th>
                                                      </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($admins as $admin)

                                                  <tr style="font-size: 11px;">

                                                    <td>{{$no}}</td>
                                                    <td>{{$admin->name}}</td>
                                                   
                                                    <td>{{$admin->email}}</td>
                                                    <td>{{$admin->phone_no}}</td>
                                                    <td><span class="badge badge-info">{{$admin->type}}</span></td>
                                                 <td><a href="/admin/backend/user/edit/{{$admin->id}}" class="btn btn-primary btn-sm">Edit</a></td>
                                                 <td>{{$admin->created_at}}</td>
                                              

                                                  </tr>

                                                  <?php $no++;?>
                                                  @endforeach
                                    
                                                </tbody>

                                            </table>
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

$('#coupons_datatable').DataTable();

$('body').delegate('#trigger','click', function(event){
$('#TriggerModal').show();

var per = $(this).data('per');
var code = $(this).data('code');
var id = $(this).data('id');

$('#coup_per').html(per+"%");

$('#coup_id').val(id);
$('#coup_code').val(code);



});

$('#close_up_trigger').click(function(){

$('#TriggerModal').hide();

});


function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


$('#send_coup').click(function(event){

  event.preventDefault();
  var email = $('#email').val();
  var coup_code = $('#coup_code').val();
  var coup_id = $('#coup_id').val();

  if (email == '') {
swal("Email!", "Email Address Field is Required", "info");

  }else if (validateEmail(email) == false) {
swal("Email Address!", "Invalid Email Address", "error");

  }else{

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
        url:"{{route('admin.coupon.assign')}}",
        method:"POST",
        data:{email:email,coup_code:coup_code,coup_id:coup_id,_tokens:_tokens},
        success:function(data){

    console.log(data);

    if (data == 'success') {
swal("Success!", "Sent Successfully", "success");

window.location.reload();

    }else{
swal("Opps!", data, "error");

    }

          }
        
         })


      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })



  }


});











	});
</script>

@include('AdminInc.coupon_assign')
@endsection