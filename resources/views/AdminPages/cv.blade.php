@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Cv/Resume</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">{{$category->category_name}} - {{$order->order_unique_id}}</li>
					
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


            <ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
  <li class="nav-item">
    <a href="#home1" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 active">
      <i class="mdi mdi-home-variant d-md-none d-block"></i>
      <span class="d-none d-md-block">Info</span>
    </a>
  </li>
  <li class="nav-item">
    <a href="#profile1" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0">
      <i class="mdi mdi-account-circle d-md-none d-block"></i>
      <span class="d-none d-md-block">File</span>
    </a>
  </li>
  <li class="nav-item">
    <a href="#settings1" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
      <i class="mdi mdi-settings-outline d-md-none d-block"></i>
      <span class="d-none d-md-block">Chat</span>
    </a>
  </li>
</ul>

<div class="tab-content px-20">
  <div class="tab-pane show active" id="home1">
  

    <div class="row">

      <div class="col-md-6">
         <div class="box bg-twitter">
           <div class="box-body">

            <h5 class="text-center" style="color: #fff;">{{$order->order_unique_id}}</h5>
            <div class="table-responsive">
              <table class="table">
                <thead>
                <tr style="color: #fff;">
                  <th>Name</th>
                  <td>{{$user->name}}</td>
                </tr>
                <tr style="color: #fff;">
                <th>Email</th>
                  <td>{{$user->email}}</td>
                </tr>
                <tr style="color: #fff;">
                <th>Phone</th>
                  <td>{{$user->phone_no}} - {{$user->country_name}}</td>
                </tr>
              </thead>
              </table>
            </div>
            <div class="table-responsive">
            <table class="table table-hover" id="info_datatable">
              <thead>

                <tr style="background: #fff;">
                  <th>#</th>
                  <th>PK</th>
                  <th>Instruction</th>
                </tr>
              </thead>

              <tbody>

                <?php $no = 1;?>
                    @foreach($details as $detail)

                   <tr style="background: #fff;">
                    <td>{{$no}}</td>
                    <td>{{$detail->p_name}}</td>
                    <td>{!! $detail->p_instruction !!}</td>                            
                                              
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
         <div class="box bg-twitter">
           <div class="box-body">
            <h6 class="text-center" style="color: #fff;">Upload File for user</h6>
             

            <form id="upload_cv_file" method="POST" enctype="multipart/form-data">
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
  
  <input type="hidden" name="cat_id" id="cat_id" value="{{$category->category_id}}">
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
         <div class="box">
           <div class="box-body">

                   <h5 class="text-center">Uploaded Files By User</h5>
            <div class="table-responsive">
            <table class="table table-hover" id="user_file_datatable">
              <thead>
                <tr style="background: #0096FF; color: #fff;">
                  <th>#</th>
                  <th>Description</th>
                  <th>Action</th>
                  <th>Created At</th>
                </tr>
              </thead>

              <tbody>

                <?php $no = 1;?>
                    @foreach($uploaded_files as $file)

                   <tr style="background: #0096FF; color: #fff;">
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
      <div class="box-body bg-twitter">
          
        <h5 class="text-center" style="color: #fff;">Uploaded Files</h5>
          <div class="table-responsive">
            <table class="table table-hover" id="admin_uploaded_file_datatable">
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
                    <td><a href="/assets/fileupload/{{$file->file_name}}" class="btn btn-success btn-icon" download ><i class="fa fa-download"></i></a> <a href="javascript:void(0);" class="btn btn-danger btn-icon" data-id="{{$file->admin_upload_file_id}}" id="delete_file" data-status="delete"><i class="fa fa-trash"></i></a>

                      @if($file->status == '1')
                      <a href="javascript:void(0);" class="btn btn-success btn-icon" data-id="{{$file->admin_upload_file_id}}" id="delete_file" data-status="deactivate"><i class="fa fa-eye" style="color: red;"></i></a>
                      @else
                      <a href="javascript:void(0);" class="btn btn-primary btn-icon" data-id="{{$file->admin_upload_file_id}}" id="delete_file" data-status="activate"><i class="fa fa-eye" style="color: #fff;"></i></a>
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
  <div class="tab-pane" id="settings1">
    <p>coming soon ..... <i class="fa fa-eye"></i><i class="fa fa-eye"></i></p>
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

$('#admin_uploaded_file_datatable').DataTable();
$('#user_file_datatable').DataTable();
$('#info_datatable').DataTable();



$('#upload_cv_file').on('submit', function(event){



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
    url:"{{ route('admin.user.packages.adminuploadfile') }}",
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
    url:"{{route('admin.user.packages.deleteadminuploadfile')}}",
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