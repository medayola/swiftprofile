@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">NO ORDER</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Users</li>
								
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
		<!-- 				  <h4 class="box-title" style="color: #fff;">Record</h4> -->
                <a href="/admin/csv/noOrderRecordUsers" class="btn btn-primary btn-sm"> Export</a>
						</div>

						<div class="box-body">
						  




<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr>
                                                      <th>#</th>
                                                 <th>Name</th>
                                                      <th>Email</th>
                                                 
                                                      <th>Phone</th>
                                            
                                                        <th>Created At</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                    <th>#</th>
                                                       <th>Name</th>
                                                      <th>Email</th>
                                                 
                                                      <th>Phone</th>
                                            
                                                        <th>Created At</th>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($no_order_record_users as $user)

                                                  <tr>

                                                    <td>{{$no}}</td>
                                                    <td>{{$user->name}}</td>
                                                   
                                                    <td>{{$user->email}}</td>
                                             
                                                    <td>{{$user->phone_no}} - {{$user->country_name}}</td>
                                                   
                                                   
                                                   
                                                    <td>{{$user->created_at}}</td>
                                                    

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



$('body').delegate('#delete_file', 'click', function(e){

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
    url:"{{route('admin.user.delete')}}",
    method:"POST",
    data:{id:id,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 'success') {
    swal({
    title: "Success!",
    text: "Deleted Successfully",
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




$('body').delegate('#consult_btn', 'click', function(e){

    e.preventDefault();
    var id = $(this).data('id');
    var type = $(this).data('type');
  

  


// swal({
//       title: "Are you sure?",
//       text:"",
//       icon: "warning",
//       buttons: [
//         'No, cancel it!',
//         'Yes, I am sure!'
//       ],
//       dangerMode: true,
//     }).then(function(isConfirm) {
//       if (isConfirm) {

       
        $.ajax({

    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},    
    url:"{{route('admin.consultation.consult')}}",
    method:"POST",
    data:{id:id,type:type,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    



      if (type == 'consult') {

    if (data == 1) {
  //   swal({
  //   title: "Success!",
  //   text: "Consulted Successfully",
  //   icon: "success",
  //   timer: 3000,
  //   showConfirmButton: false

  // })
  //    $('.overlays').hide();
  //    window.location.reload();

  $('#consult_btn').hide();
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



      }else{


    if (data == 1) {
    swal({
    title: "Success!",
    text: "Remove Successfully",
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









    
    
       
    }

})       



      
    //   } else {
    //     swal("Cancelled", "No data was sent to database" ,"info");
    //   }
    // })


    //}

});








	});
</script>


@endsection