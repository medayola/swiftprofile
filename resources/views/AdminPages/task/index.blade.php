@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Task</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Record</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.task.create')}}">Create</a></li>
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
					
						<div class="box-body">
						  



<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr style="font-size: 8px;">
                                                      <th>#</th>
                                                      <th>Pac.</th>
                                                        <th>Code</th>
                                                        <th>Action</th>
                                                      <th>Admin Status</th>
                                                      <th>Task Status</th>
                                                      <th>Admin File</th>
                                                      <th>Task File</th>
                                                        <th>Deadline</th>
                                                        <th>Assigned To</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 8px;">
                                                       <th>#</th>
                                                      <th>Pac.</th>
                                                        <th>Code</th>
                                                        <th>Action</th>
                                                      <th>Admin Status</th>
                                                      <th>Task Status</th>
                                                      <th>Admin File</th>
                                                      <th>Task File</th>
                                                        <th>Deadline</th>
                                                        <th>Assigned To</th>
                                                      </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($tasks as $task)

                                                  <tr style="font-size: 10px;">

                                                    <td>{{$no}}</td>
                                                    <td>@foreach($task->detail as $det)
                                                      {{$det->p_name}} @endforeach</td>

                                                    <td>{{$task->name}} - {{$task->task_unique_code}}</td>

                                                    <td>
                                                      @foreach($task->detail as $det2)
                                                      <a href="/admin/task/fileUpload/{{$task->task_id}}/Upload" class="btn btn-info btn-sm btn-icon" title="Upload" target="_blank"><i class="fa fa-upload"></i></a> <a href="/admin/task/fileUpload/{{$task->task_id}}/Status" target="_blank" class="btn btn-warning btn-sm btn-icon" title="Status Update"><i class="fa fa-refresh"></i></a> <button class="btn btn-dark btn-sm btn-icon" title="View Details" id="view_detail_btn" data-code="{{$task->task_unique_code}}" data-package="{{$det2->p_name}}" data-name="{{$det2->name}}" data-email="{{$det2->email}}" data-phone="{{$det2->phone_no}}" data-country="{{$det2->country_name}}" data-category="{{$task->category_name}}" data-assigned_date="{{$task->task_assigned_date}}" data-desc="{!! $task->task_desc !!}"><i class="fa fa-eye"></i></button>
                                                      @endforeach
                                                    </td>

                                                    <td>@if($task->task_admin_status == 'pending') <span class="badge badge-warning">{{$task->task_admin_status }}</span>@elseif($task->task_admin_status == 'in progress') <span class="badge badge-info">{{$task->task_admin_status }}</span> @elseif($task->task_admin_status == 'review') <span class="badge badge-primary">{{$task->task_admin_status }}</span> @elseif($task->task_admin_status == 'file uploaded') <span class="badge badge-success">{{$task->task_admin_status }}</span>  @else <span class="badge badge-dark">{{$task->task_admin_status }}</span> @endif</td>

                                                    <td>@if($task->task_status == 'active') <span class="badge badge-success">{{$task->task_status }}</span>@elseif($task->task_status == 'reviewing') <span class="badge badge-info">{{$task->task_status }}</span> @elseif($task->task_status == 'OK') <span class="badge badge-success">{{$task->task_status }}</span> @elseif($task->task_status == 'pending') <span class="badge badge-warning">{{$task->task_status }}</span> @elseif($task->task_status == 'correction') <span class="badge badge-danger">{{$task->task_status }}</span>  @elseif($task->task_status == 'file changed') <span class="badge badge-info">{{$task->task_status }}</span> @else <span class="badge badge-dark">{{$task->task_status }}</span> @endif</td>

                                                    <td>@if($task->task_admin_file == '') No File @else  <a href="{{$task->task_admin_file}}" class="btn btn-info btn-sm btn-icon" target="_blank"><i class="fa fa-eye"></i></a>@endif</td>
                                                    <td>@if($task->task_file == '') No File @else  <a href="{{$task->task_file}}" class="btn btn-info btn-sm btn-icon" target="_blank"><i class="fa fa-eye"></i></a>@endif</td>


                                                    <td>@if($task->deadline != '') {{$task->deadline}} 

                                                      @if($task->deadline == date('Y-m-d') AND $task->task_status != 'completed')
                                                      
                                                      @elseif($task->deadline > date('Y-m-d') AND $task->task_status != 'completed') @else <i class="fa fa-info-circle" style="color: red;" title="Due"></i> @endif


                                                    @else

                                                     @foreach($task->cohort as $date)

                                                    {{$date->ending_date}}
                                                    
                                                    @if(date('Y-m-d',strtotime($date->ending_date)) == date('Y-m-d') AND $task->task_status != 'completed')

                                                    @elseif(date('Y-m-d',strtotime($date->ending_date)) > date('Y-m-d') AND $task->task_status != 'completed') @else <i class="fa fa-info-circle" style="color: red;" title="Due"></i> @endif

                                                    @endforeach

                                                     @endif</td>



                                                    <td><?php   
                       echo strtok($task->name, " ");?> @if($task->task_status == 'active') <i style="color: red;" class="fa fa-trash" id="delete_task" data-id="{{$task->task_id}}"></i> @endif </td>
                                                    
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


$('body').delegate('#status_btn', 'click', function(e){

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
    url:"{{route('admin.task.adminUpdateStatus')}}",
    method:"POST",
    data:{id:id,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 1) {
    swal({
    title: "Success!",
    text: "Updated successfully",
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



//$('#view_detail_btn').click(function(){

  $('body').delegate('#view_detail_btn','click',function(){

  $('#DetailModal').show();

  var code = $(this).data('code');
  var package = $(this).data('package');
  var category = $(this).data('category');
  var name = $(this).data('name');
  var email = $(this).data('email');
  var phone = $(this).data('phone');
  var country = $(this).data('country');
    var assigned_date = $(this).data('assigned_date');
  var desc = $(this).data('desc');



  $('#code').html(code);
  $('#user_name').val(name);
  $('#user_email').val(email);
  $('#user_number').val(phone);
  $('#user_country').val(country);
  $('#task_code').val(code);
  $('#package').val(package);
  $('#category').val(category);
  $('#assigned_date').val(assigned_date);
  $('#desc').html(desc);

  // CKEDITOR.instances['desc'].setData(desc);
  

});


$('#close_up_detail').click(function(){

  $('#DetailModal').hide();

});









$('body').delegate('#delete_task', 'click', function(e){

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
    url:"{{route('admin.task.delete')}}",
    method:"POST",
    data:{id:id,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 1) {
    swal({
    title: "Success!",
    text: "Deleted successfully",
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

@include('AdminPages.task.inc.detail')
@endsection