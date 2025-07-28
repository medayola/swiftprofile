@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">{{$prep->title}}</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i> InterviewPrep student Cohort Access</a></li>
								<li class="breadcrumb-item" aria-current="page">{{$cohort->batch_name}}</li>
					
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
            <!-- <div class="box-header with-border bg-twitter">
              <h4 class="box-title" style="color: #fff;">Record</h4>
            </div> -->
            <div class="box-body">

<div class="table-responsive">
  

  <table class="table table-centered table-nowrap table-hover table-stripped" id="videos_datatable">
    <thead>
                                                    <tr style="font-size: 11px;">
                                                      <th>#</th>
                                                        <th>Student Details</th>
                                                     
                                                      
                                                      <th>Access Status</th>
                                                     
                                                     
                                                      <th>Action</th>
                                                      
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 11px;">
                                                     <th>#</th>
                                                        <th>Student Details </th>
                                                     
                                                      
                                                      <th>Access Status</th>
                                                     
                                                     
                                                      <th>Action</th>
                                                    </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                 
                                                 <?php $no = 1;?>
                                                  @foreach($students as $student)

                                                  <tr style="font-size: 12px;">
                                                    <td>{{$no}}</td>
                                                      <td>{{$student->order->user->name}} - {{$student->order->user->email}}</td>
                                                    		<td>
                                                    			
                                                    			@if($student->prep_access == null)

 																			<span class="badge badge-success">hasACCESS</span>


                                                    	

                                                      @else
                                                       
																						<span class="badge badge-danger">NO ACCESS</span>

                                                    			@endif

                                                    	</td>
                                                
                                                    	 	 	<td>
                                                    	 	 		@if($student->prep_access != null)

                                                    	 	 		<button class="btn btn-success btn-sm" id="actionBtn" data-prep_video_id="{{$prep->id}}" data-package_id="{{$prep->package_id}}" data-cohort_id="{{$cohort->calender_id}}" data-type="Grant" data-user_id="{{$student->order->user->id}}" data-brint_reg_id="{{$student->brint_reg_id}}" >Grant</button>
                                                    	 	 		@else

                                                            <button class="btn btn-danger btn-sm" id="actionBtn" data-prep_video_id="{{$prep->id}}" data-package_id="{{$prep->package_id}}" data-cohort_id="{{$cohort->calender_id}}" data-type="Revoke" data-user_id="{{$student->order->user->id}}" data-brint_reg_id="{{$student->brint_reg_id}}" >Revoke</button>

                                                    	 	 		@endif
                                                    	 	 	</td>
                                                  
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

$('#videos_datatable').DataTable();





        $('body').delegate('#actionBtn', 'click', function(event) {
            event.preventDefault();

             var user_id = $(this).data('user_id');
            var brint_reg_id = $(this).data('brint_reg_id');
            var prep_video_id = $(this).data('prep_video_id');
            var package_id = $(this).data('package_id');
            var cohort_id = $(this).data('cohort_id');
            var type = $(this).data('type');

            //alert(type)

            swal({
                title: "Are you sure?",
                text: "",
                icon: "warning",
                buttons: [
                    'No, cancel it!',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function(isConfirm) {
                if (isConfirm) {


                    $.ajax({

                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{route('admin.interviewprepvideos.studentCohortAccessAction')}}",
                        method: "POST",
                        data: {
                        	brint_reg_id:brint_reg_id,user_id:user_id,
                            type: type,prep_video_id:prep_video_id,package_id:package_id,cohort_id:cohort_id,
                            _tokens: _tokens
                        },
                        success: function(data) {

                           // console.log(data)


                            if (data.status == 1) {

                                swal({
                                    title: "Success!",
                                    text: data.message,
                                    icon: "success",
                                    timer: 3000,
                                    showConfirmButton: false

                                })

                                window.location.reload();
                            } else {
                                swal({
                                    title: "Opps!",
                                    text: data.message,
                                    icon: "error",
                                    timer: 3000,
                                    showConfirmButton: false

                                })
                               // $('.overlays').hide();
                            }



                        }

                    })




                } else {
                    swal("Cancelled", "No data was sent to database", "info");
                }
            })




        });




	});
</script>
@endsection		