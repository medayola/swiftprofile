@extends('layouts.app')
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
  <li class="nav-item">
    <a href="#settings1" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
      <i class="mdi mdi-settings-outline d-md-none d-block"></i>
      <span class="d-none d-md-block">Vidoes</span>
    </a>
  </li>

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
                    @foreach($brint_reg as $reg)
                    @if($calender > 0 AND $reg->status == 'active')<button class="btn btn-danger btn-sm" id="reset" data-package="{{$reg->b_p_id}}" data-order="{{$reg->b_order_id}}">Reset Setup</button>

                    @else

                    @endif

                  @endforeach</th>
                </tr>
              </thead>

              <tbody>

                <?php $no = 1;?>
                    @foreach($brint_reg as $reg)

                    <tr style="background: #fff;">
                    <th class="bg-success">Cohort:</th>
                    <td>{{strtoupper($reg->batch_name)}}</td>
                  </tr>


                   <tr style="background: #fff;">
                    <th class="bg-success">Date:</th>

                    <td>From: {{date('d M, Y', strtotime($reg->starting_date))}} - To: {{date('d M, Y', strtotime($reg->ending_date))}}</td>                            
                                              
                  </tr>

                  <tr style="background: #fff;">
                    <th class="bg-success">Every:</th>

                    <td>{{ $reg->day_name}}</td>                            
                                              
                  </tr>

                  <tr style="background: #fff;">
                    <th class="bg-success">Time:</th>

                    <td>From: {{date('h:i A', strtotime($reg->starting_time))}} - To: {{date('h:i A', strtotime($reg->ending_time))}}</td>                            
                                              
                  </tr>

                  


                  <tr>
                    <td class="bg-success">Title:</td>
                    <td align="" class="bg-light">{{strtoupper($reg->p_name)}} <i class="fa fa-check" style="color: green;"></i></td>
                  </tr>

                  <tr>
                    <td class="bg-success">Category:</td>
                    <td align="" class="bg-dark">{{strtoupper($reg->category_name)}} <i class="fa fa-check" style="color: green;"></i></td>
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
         <div class="box bg-dark">
           <div class="box-body">
            <h6 class="text-center" style="color: #fff;">Upload File</h6>
             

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
  
  @foreach($details as $detail)
  <input type="hidden" name="p_id" id="p_id" value="{{$detail->detail_p_id}}">
  <input type="hidden" name="cat_id" id="cat_id" value="{{$detail->detail_cat_id}}">
  <input type="hidden" name="order_id" id="order_id" value="{{$order->order_unique_id}}">
 @endforeach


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

                   <h5 class="text-center" style="color: #fff; font-size: 1000;">Uploaded Files</h5>
            <div class="table-responsive">
            <table class="table table-hover" id="user_file_datatable">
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
                    @foreach($uploaded_files as $file)

                   <tr>
                    <td>{{$no}}</td>
                    <td>{{$file->desc}}</td>
                    <td><a href="/assets/fileupload/{{$file->file_name}}" class="btn btn-success btn-icon" download ><i class="fa fa-download"></i></a> <a href="javascript:void(0);" class="btn btn-danger btn-icon" data-id="{{$file->brint_upload_id}}" id="delete_file"><i class="fa fa-trash"></i></a></td>  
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
    



<ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
  <li class="nav-item">
    <a href="#files1" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 active">
      <i class="mdi mdi-home-variant d-md-none d-block"></i>
      <span class="d-none d-md-block">Files</span>
    </a>
  </li>
  <li class="nav-item">
    <a href="#docs1" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0">
      <i class="mdi mdi-account-circle d-md-none d-block"></i>
      <span class="d-none d-md-block">Docs</span>
    </a>
  </li>
 
</ul>

<div class="tab-content px-20">
  <div class="tab-pane show active" id="files1">
    
       <div class="box">
      <div class="box-body">
          
        <h5 class="text-center" style="color: #fff;">Files</h5>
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
                    <td>{{$file->desc}}</td>
                    <td><a href="/assets/fileupload/{{$file->file_name}}" class="btn btn-success btn-icon" download ><i class="fa fa-download"></i></a>

                     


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
  <div class="tab-pane" id="docs1">
    <p>...</p>
  </div>

</div>
          



  </div>
  <div class="tab-pane" id="settings1">
    
    <div class="row">
        @if(count($videos) > 0)

      @foreach($videos as $video)
        <div class="col-xl-4 col-lg-6">
          <div class="box">
          <div class="box-header p-0">
            <div class="media-list media-list-hover">
              <a href="#" class="media media-single">
                <img class="avatar pull-left me-10" src="/../../../images/product_images/{{$video->p_icon}}" alt="" />
                <div>
                  <h6 class="mb-0" style="font-size: 11px;">{{$video->p_name}}</h6>
                 <!--  <p class="text-fade fs-12 mb-0">{{$video->category_name}}</p>   -->           
                </div>
              </a>
            </div>
          </div>
          <div class="box-body bg-img py-70 bar-0" style="background-image: url(/../../../images/brint/{{$video->cover_image}})" data-overlay="3">
            <blockquote class="blockquote blockquote-inverse no-border no-margin">
              <!-- <p class="fs-22">{{$video->video_name}}</p> -->
              <!-- <footer>Someone famous in <cite title="Source Title">Source Title</cite></footer> -->

              @if($video->access == 1)
                      <center><a href="/user/watch/{{$video->video_name}}/{{$video->brint_video_id}}" class="btn btn-primary" style="background: #0828B9; border: 1px solid #0828B9;">Watch</a></center>
                      @else
                      <center><a href="javascript:void(0);" class="btn btn-danger" style="background: red; border: 1px solid red;" id="no_access">No Access</a> </center>
                      @endif
            </blockquote>
          </div>
          <div class="box-body">
            <h4>{{$video->video_name}}</h4>
    
          </div>
          </div>
        </div>
        @endforeach


        @else

<center><p>..........................................</p></center>
        @endif
        </div>

  </div>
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
    url:"{{ route('user.brintuploadfiles') }}",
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
    url:"{{route('user.deletebrintuploadfiles')}}",
    method:"POST",
    data:{id:id,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 'success') {
    swal({
    title: "Success!",
    text: "deleted successfully",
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


$('body').delegate('#no_access','click',function(){

swal("No Access!", "You`ve no access to this video", "error");

});






$('body').delegate('#reset', 'click', function(e){

    e.preventDefault();
    var package = $(this).data('package');
    var order = $(this).data('order');
     var cat_id = $('#cat_id').val();

  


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
    url:"{{route('user.resetsetup')}}",
    method:"POST",
    data:{package:package,order:order,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 1) {

    swal({
    title: "Success!",
    text: "reset successfully",
    icon: "success",
    timer: 3000,
    showConfirmButton: false

  })
     $('.overlays').hide();

     window.location.href = '/user/brint/v1/'+cat_id+'/'+order;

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



@include('Inc.brint')
@endsection