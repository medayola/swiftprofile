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
								<li class="breadcrumb-item" aria-current="page">View</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.company.create')}}">Create</a></li>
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
						<!-- <div class="box-header with-border">
						  <h4 class="box-title" style="color: #fff;">Record</h4>
						</div> -->
						<div class="box-body">
						  




<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr style="font-size: 11px;">
                                                      <th>#</th>
                                                        <th>Name</th>
                                                      <th>Email</th>
                                                      <th>Phone</th>
                                                      <th>Url</th>
                                                      <th>Gov.uk</th>
                                                      <th>record</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 11px;">
                                                    <th>#</th>
                                                      <th>Name</th>
                                                      <th>Email</th>
                                                      <th>Phone</th>
                                                      <th>Url</th>
                                                      <th>Gov.uk</th>
                                                      <th>record</th>
                                                      <th>Action</th>
                                                      </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($companys as $com)

                                                  <tr style="font-size: 11px;">

                                                    <td>{{$no}}</td>
                                                    <td>{{$com->company_name}}</td>
                                                    <td>{{$com->company_email}}</td>
                                                    <td>{{$com->company_phone_no}}</td>
                                                    <td><a href="{{$com->company_url}}">{{$com->company_url}}</a></td>
                                                    <td><a href="{{$com->company_gov_uk}}">{{$com->company_gov_uk}}</a></td>
                                                    <td>{{$com->assigned->count()}} <a href="assign/{{$com->company_id}}" class="btn btn-success btn-sm"><i class="fa fa-eye"></i></a></td>
                                                    <td>@if($com->company_status == 1) 
                                                      <button class="btn btn-danger btn-sm" id="action" data-type="deactivate" data-id="{{$com->company_id}}">Deactivate</button>
                                                    @else 
                                                     <button class="btn btn-success btn-sm" id="action" data-type="activate" data-id="{{$com->company_id}}">Activate</button>
                                                  @endif <a href="edit/{{$com->company_id}}" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a></td>

                                                  
                                                    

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


$('body').delegate('#action', 'click', function(e){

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
    url:"{{route('admin.company.action')}}",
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



      
    //   } else {
    //     swal("Cancelled", "No data was sent to database" ,"info");
    //   }
    // })


    //}

});











	});
</script>
@endsection