@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Brint</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">v2</li>
					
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





<ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
  <li class="nav-item">
    <a href="#home1" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 active">
      <i class="mdi mdi-home-variant d-md-none d-block"></i>
      <span class="d-none d-md-block">Setup & Info</span>
    </a>
  </li>
  <li class="nav-item">
    <a href="#profile1" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0">
      <i class="mdi mdi-account-circle d-md-none d-block"></i>
      <span class="d-none d-md-block">Documents</span>
    </a>
  </li>
<!--   <li class="nav-item">
    <a href="#settings1" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
      <i class="mdi mdi-settings-outline d-md-none d-block"></i>
      <span class="d-none d-md-block">Vidoes</span>
    </a>
  </li> -->

  <li class="nav-item">
    <a href="#chat1" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
      <i class="mdi mdi-chat-outline d-md-none d-block"></i>
      <span class="d-none d-md-block">Chat</span>
    </a>
  </li>
</ul>

<div class="tab-content px-20">
  <div class="tab-pane  show active" id="home1">
 
    <div class="row">

      <div class="col-md-6">
         <div class="box bg-info">
           <div class="box-body">

            <h5 class="text-center" style="color: #fff;">{{$order->order_unique_id}}</h5>
       <div class="table-responsive">
            <table class="table table-hover" id="info_datatable">
              <thead>
                <tr style="background: #fff;">
                  <th>#</th>
                  <!-- <th>Name</th> -->
                  <th>Setup & Info
                   <!--  @foreach($brint_reg as $reg)
                    @if($calender > 0 AND $reg->status == 'active')<button class="btn btn-danger btn-sm" id="reset" data-package="{{$reg->b_p_id}}" data-order="{{$reg->b_order_id}}">Reset Setup</button>

                    @else

                    @endif

                  @endforeach --></th>
                </tr>
              </thead>

              <tbody>

                <?php $no = 1;?>
                    @foreach($brint_reg as $reg)

                    <tr style="background: #fff;">
                    <th class="bg-success">User:</th>

                    <td>{{$user->name}} - {{$user->email}}</td>                            
                                              
                  </tr>

                   <tr style="background: #fff;">
                    <th class="bg-success">Date:</th>

                    <td>From: {{date('d M, Y', strtotime($reg->starting_date))}} - To: {{date('d M, Y', strtotime($reg->ending_date))}}</td>                            
                                              
                  </tr>

                  <tr style="background: #fff;">
                    <th class="bg-success">Time:</th>

                    <td>From: {{date('h:i A', strtotime($reg->starting_time))}} - To: {{date('h:i A', strtotime($reg->ending_time))}}</td>                            
                                              
                  </tr>
                  <tr>
                    <td class="bg-success">Name:</td>
                    <td align="" class="bg-light">{{strtoupper($reg->p_name)}} <i class="fa fa-check" style="color: green;"></i></td>
                  </tr>

                  <tr>
                    <td class="bg-success">Category:</td>
                    <td align="" class="bg-dark">{{strtoupper($reg->category_name)}} <i class="fa fa-check" style="color: green;"></i></td>
                  </tr>

                  <tr>
                    <td class="bg-primary">Access:</td>
                    <td align="" class="bg-light">

                      @foreach($brint_reg as $reg)
                       @if($reg->access == 1) <button class="btn btn-success btn-sm btn-icon">Active <i class="fa fa-check"></i></button>@else <button class="btn btn-danger btn-sm btn-icon">InActive <i class="fa fa-times"></i></button> @endif</td>
                      @endforeach
                     
                  </tr>
                                                 

              <?php $no++;?>
              @endforeach
              </tbody>
            </table>
            </div>
             
           </div>
         </div> 

      </div>
      <div class="col-md-6">
         <div class="box bg-info">
           <div class="box-body">
            <h6 class="text-center" style="color: #fff;">Upload File for user</h6>
             

            <form id="upload_file" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}

            <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">File</label>
            <input type="file" name="file_name" id="file_name" class="form-control" accept="application/pdf,.zip,.rar,.7zip,.docx" >
<small style="color: #fff; font-weight: 500;"></small>
</div>

         <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #fff;">Description</label>
            <textarea class="form-control" rows="" cols="" id="desc" name="desc" placeholder="Say Something here..........."></textarea>
<small style="color: #fff; font-weight: 500;"></small>
</div>
  
  <input type="hidden" name="p_id" id="p_id" value="{{$package->package_id}}">
  <input type="hidden" name="order_id" id="order_id" value="{{$order->order_unique_id}}">
  <input type="hidden" name="user_id" id="user_id" value="{{$user->id}}">
 


            <div>
    <div class="loader"></div>
      <button class="btn btn-success" type="submit">
              <i class="fa fa-plus-circle fa-lg"></i> Upload
              </button>
              

</div>  
          
 
      </form>

           </div>
         </div> 
      </div>
      <div class="col-md-12">
         <div class="box bg-light">
           <div class="box-body">

                   <h5 class="text-center" style="color: #fff;"><b>Uploaded Files By User</b></h5>
            <div class="table-responsive">
            <table class="table table-hover" id="user_file_datatable">
              <thead>
                <tr style="">
                  <th>#</th>
                  <th>Description</th>
                  <th>Action</th>
                  <th>Created At</th>
                </tr>
              </thead>

              <tbody>

                <?php $no = 1;?>
                    @foreach($uploaded_files as $file)

                   <tr>
                    <td>{{$no}}</td>
                    <td>{{$file->desc}}</td>
                    <td><a href="/assets/fileupload/{{$file->file_name}}" class="btn btn-success btn-icon" download ><i class="fa fa-download"></i></a> <!-- <a href="javascript:void(0);" class="btn btn-danger btn-icon" data-id="{{$file->file_upload_id}}" id="delete_file"><i class="fa fa-trash"></i></a> --></td>  
                    <td>{{$file->created_at}}</td>                            
                                              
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
  </div>
  <div class="tab-pane" id="profile1">
        <div class="box">
      <div class="box-body">
          
        <h5 class="text-center" style="color: #fff;">Uploaded Files</h5>
          <div class="table-responsive">
            <table class="table table-hover table-stripped" id="admin_uploaded_file_datatable">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Description</th>
                  <th>Action</th>
                  <th>Created At</th>
                </tr>
              </thead>

              <tbody>
                <?php $no = 1;?>
                    @foreach($admin_uploaded_files as $file)

                   <tr>
                    <td>{{$no}}</td>
                    <td>{{$file->desc}} @if($file->status == '1')
                      <span class="badge btn-success">shown</span>
                      @else
                      <span class="badge btn-danger">hidden</span>
                      @endif</td>
                    <td><a href="/assets/fileupload/{{$file->file_name}}" class="btn btn-success btn-icon" download ><i class="fa fa-download"></i></a> <a href="javascript:void(0);" class="btn btn-danger btn-icon" data-id="{{$file->brint_upload_id}}" id="delete_file" data-status="delete"><i class="fa fa-trash"></i></a>

                      @if($file->status == '1')
                      <a href="javascript:void(0);" class="btn btn-success btn-icon" data-id="{{$file->brint_upload_id}}" id="delete_file" data-status="deactivate"><i class="fa fa-eye" style="color: red;"></i></a>
                      @else
                      <a href="javascript:void(0);" class="btn btn-primary btn-icon" data-id="{{$file->brint_upload_id}}" id="delete_file" data-status="activate"><i class="fa fa-eye" style="color: #fff;"></i></a>
                      @endif


                    </td>  
                    <td>{{$file->created_at}}</td>                            
                                              
                  </tr>
                                                 

              <?php $no++;?>
              @endforeach
              </tbody>
            </table>
            </div>

      </div>
    </div>
  </div>
<!--   <div class="tab-pane" id="settings1">
    <p>...</p>
  </div> -->
  <div class="tab-pane" id="chat1">
    <p>...</p>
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

$('#user_file_datatable').DataTable();
$('#admin_uploaded_file_datatable').DataTable();


$('#upload_file').on('submit', function(event){



  event.preventDefault();



  var file_name = $('#file_name').val();
  var desc = $('#desc').val();

  


if (file_name == '') {

$('#message').css('display', 'block');
$('#message').html('File Name Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if(desc == '') {

$('#message').css('display', 'block');
$('#message').html('Description Field Must not be empty');
$('#message').addClass('alert-danger');


  } else{

 
    if (confirm("Are you sure?")) {

      $('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

      $('#loader').show();
$.ajax({
    url:"{{ route('admin.brint.uploadfiles') }}",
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

    swal("Success!", "Inserted Successfully", "success");

window.location.reload();
  $('#file_name').val('');
  $('#desc').val('');
  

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







$('body').delegate('#delete_file', 'click', function(e){

    e.preventDefault();
    var id = $(this).data('id');
    var status = $(this).data('status');

  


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
    url:"{{route('admin.brint.deleteuploadfiles')}}",
    method:"POST",
    data:{id:id,status:status,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 'success') {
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




@endsection