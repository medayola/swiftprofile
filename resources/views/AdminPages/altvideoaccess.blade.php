@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Brint Video Access</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">{{$package->p_name}}</li>
								<li class="breadcrumb-item active" aria-current="page">{{$video->video_name}} (Alternative)</li>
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
						  



<input type="hidden" name="video_id" id="video_id" value="{{$v_id}}">
<input type="hidden" name="package_id" id="package_id" value="{{$package->package_id}}">
<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr>
                                                      <th>#</th>
                                                        <th>User Name</th>
                                                      <th>User Email</th>
                                                      
                                                      
                                                      <th>Action</th>
                                                       
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                    <th>#</th>
                                                    <th>User Name</th>
                                                      <th>User Email</th>
                                                      
                                                      
                                                      <th>Action</th>
                                                </tfoot>
                                                
                                                <tbody id="list">
                                                  
                                    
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

    List();

var _tokens = $('input[name=_token]').val();




$('body').delegate('#access', 'click', function(){

  var type = $(this).data('type');
  var package = $(this).data('package');
  // var category = $(this).data('category');
  var video = $(this).data('video');
  // var order = $(this).data('order');
  var user = $(this).data('user');
  

  // swal({
  //     title: "Are you sure?",
  //     text:"",
  //     icon: "warning",
  //     buttons: [
  //       'No, cancel it!',
  //       'Yes, I am sure!'
  //     ],
  //     dangerMode: true,
  //   }).then(function(isConfirm) {
  //     if (isConfirm) {

         

 $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.brint.altaccess')}}",
        method:"POST",
        data:{type:type,package:package,video:video,user:user,_tokens:_tokens},
        success:function(data){

        //console.log(data);

           if (data == 'success') {

    // swal("Success!", "Updated Successfully", "success");

    // window.location.reload();

    List();
  
   }else{
//List();
    swal("Error!", data, "error");

   }


          }
        
         })

      
    //   } else {
    //     swal("Cancelled", "No data was sent to database" ,"info");
    //   }
    // })






});





function List(){

  var video_id = $('#video_id').val();
var package_id = $('#package_id').val();

         $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.brint.video.alt.access.list')}}",
        method:"POST",
        data:{video_id:video_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);
    $('#list').empty();

    if (data == '') {
      $('#list').html("NO RECORD FOUND!!!");
    }else{

      var no = 1;
       $.each(data, function(i, value){

        if (value.alt_access.length == 0) {
          var icon = value.name+' <button class="btn btn-danger btn-sm btn-icon"><i class="fa fa-times"></i></button>';
          var button = '<button class="btn btn-success btn-sm" id="access" data-package="'+package_id+'" data-user="'+value.id+'" data-video="'+video_id+'" data-type="grant">Grant Access</button>';
        }else{
          var icon = value.name+' <button class="btn btn-success btn-sm btn-icon"><i class="fa fa-check"></i></button>';
          var button = '<button class="btn btn-danger btn-sm" id="access" data-package="'+package_id+'" data-user="'+value.id+'" data-video="'+video_id+'" data-type="decline">Decline Access</button>';
        }

        var list = '<tr><td>'+no+'</td><td>'+icon+'</td><td>'+value.email+'</td><td>'+button+'</td></tr>';
          $('#list').append(list);
  no++;

});

       $('#coupons_datatable').DataTable();


    }

    $('#coupons_datatable').DataTable();



    }
        
         })

}









	});
</script>


@endsection