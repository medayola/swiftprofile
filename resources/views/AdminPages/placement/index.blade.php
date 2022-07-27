@extends('AdminLayouts.app')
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
								<li class="breadcrumb-item" aria-current="page">Record</li>
					
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>




  <input type="hidden" name="user_type" id="user_type" value="{{auth()->guard('admin')->user()->type}}">



<!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-12">
          <div class="box">
            <!-- <div class="box-header with-border bg-twitter">
              <h4 class="box-title" style="color: #fff;">Record</h4>
            </div> -->
            <div class="box-body">
              



<div class="table-responsive">
  

  <table class="table table-centered table-nowrap table-hover table-stripped" id="orders_datatable">
    <thead>
                                                    <tr style="font-size: 9px;">
                                                      <th>#</th>
                                                        <th>Email</th>
                                                     
                                                      <th>firstName</th>
                                                      
                                                      <th>Payment Status</th>
                                                      <th>schoolName</th>
                                                      <th>Course</th>
                                                      <th>cv</th>
                                                      <th>Status</th>
                                                      <th>Created At</th>
                                                      
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 9px;">
                                                     <th>#</th>
                                                        <th>Email</th>
                                                     
                                                      <th>firstName</th>
                                                      
                                                      <th>Payment Status</th>
                                                      <th>schoolName</th>
                                                      <th>Course</th>
                                                      <th>cv</th>
                                                      <th>Status</th>
                                                      <th>Created At</th>
                                                    </tr>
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
<!--   <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

      <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script> -->
 

<script type="text/javascript">
	
	$(document).ready(function(){
var user_type = $('#user_type').val();
var _tokens = $('input[name=_token]').val();



// $('#click').click(function(){
//   Export();
// });

List();


function List(){

     $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.placement.list')}}",
        method:"POST",
        data:{_tokens:_tokens},
        success:function(data){

    //console.log(data);
    $('#list').empty();

    if (data == '') {

    }else{
      var no = 1;
      $.each(data, function(i, value){
        var cv = '<a href="'+value.cv+'" class="btn btn-primary btn-sm btn-icon" target="_blank"><i class="fa fa-eye"></i></a>';

        if (value.placement_status == 'pending') {
          if (user_type == 'Admin') {
            var placement_status = '<button class="btn btn-success btn-sm" data-id="'+value.placement_id+'" data-user="'+value.id+'" id="approval_btn">Approve</button> <button class="btn btn-danger btn-sm" data-id="'+value.placement_id+'" data-user="'+value.id+'" id="reject_btn" title="Reject Option"><i class="fa fa-trash"></i></button>';
          }else{

            var placement_status = '<span class="badge badge-warning">Pending</span>';
          }
          
        }else if (value.placement_status == 'rejected') {

                if (user_type == 'Admin') {
          var placement_status = '<span class="badge badge-danger">Rejected</span>';
          }else{

            var placement_status = '<span class="badge badge-danger">Rejected</span>';
          } 

          }else{
             if (user_type == 'Admin') {
          var placement_status = '<a href="/admin/placement/details/'+value.unique_code+'" class="btn btn-primary btn-sm">Details</a> - <button class="btn btn-danger btn-sm" data-id="'+value.placement_id+'" data-user="'+value.id+'" id="reject_btn" title="Reject Option"><i class="fa fa-trash"></i></button>';
          }else{

            var placement_status = '<span class="badge badge-success">Approved</span>';
          }
        }

     


        if (user_type == 'Admin') {

             if (value.payment_status == 'FPP') {
 var payment_status = '<span class="badge badge-info">First Payment</span>';
        }else if (value.payment_status == 'PSP') {
 var payment_status = '<span class="badge badge-info">Second Payment</span>';
        }else if (value.payment_status == 'PTP') {
           var payment_status = '<span class="badge badge-info">Third Payment</span>';
        }else if (value.payment_status == 'pending') {
           var payment_status = '<span class="badge badge-warning">Pending</span>';
        }else{
          var payment_status = '<span class="badge badge-primary">Full Payment</span>';
        }

        }else if (user_type == 'OPS') {

             if (value.payment_status == 'FPP') {
 var payment_status = '<span class="badge badge-info">First Payment</span>';
        }else if (value.payment_status == 'PSP') {
 var payment_status = '<span class="badge badge-info">Second Payment</span>';
        }else if (value.payment_status == 'PTP') {
           var payment_status = '<span class="badge badge-info">Third Payment</span>';
        }else if (value.payment_status == 'pending') {
           var payment_status = '<span class="badge badge-warning">Pending</span>';
        }else{
          var payment_status = '<span class="badge badge-primary">Full Payment</span>';
        }

        }else if (user_type == 'OPS LEAD') {

             if (value.payment_status == 'FPP') {
 var payment_status = '<span class="badge badge-info">First Payment</span>';
        }else if (value.payment_status == 'PSP') {
 var payment_status = '<span class="badge badge-info">Second Payment</span>';
        }else if (value.payment_status == 'PTP') {
           var payment_status = '<span class="badge badge-info">Third Payment</span>';
        }else if (value.payment_status == 'pending') {
           var payment_status = '<span class="badge badge-warning">Pending</span>';
        }else{
          var payment_status = '<span class="badge badge-primary">Full Payment</span>';
        }

        }else{

   if (value.payment_status == 'FPP') {
 var payment_status = '-';
        }else if (value.payment_status == 'PSP') {
 var payment_status = '-';
        }else if (value.payment_status == 'PTP') {
           var payment_status = '-';
        }else if (value.payment_status == 'pending') {
           var payment_status = '-';
        }else{
          var payment_status = '-';
        }

        }


var list = '<tr style="font-size:9px;"><td>'+no+'</td><td>'+value.email+' - '+value.contact_number+'</td><td>'+value.first_name+' '+value.second_name+'</td><td>'+payment_status+'</td><td>'+value.school_name+'</td><td>'+value.course+'</td><td>'+cv+'</td><td>'+placement_status+'</td><td>'+value.created_at+'</td></tr>';
$('#list').append(list);
 no++;
      });

      $('#orders_datatable').DataTable();

    }

          }
        
         })

}




$('body').delegate('#approval_btn','click',function(e){

  var id = $(this).data('id');
  var user = $(this).data('user');

  $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.placement.approval')}}",
        method:"POST",
        data:{id:id,user:user,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 1) {
List();
    }else{
 swal("Error!", data, "error");
    }

          }
        
         })


});








$('body').delegate('#reject_btn','click',function(e){

  var id = $(this).data('id');
  var user = $(this).data('user');

  if (confirm("Reject Option: Are you sure about this ?")) {

    $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.placement.reject')}}",
        method:"POST",
        data:{id:id,user:user,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 1) {
List();
    }else{
 swal("Error!", data, "error");
    }

          }
        
         })
    
  }

  


});






	});
</script>




@endsection