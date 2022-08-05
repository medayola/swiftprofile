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
								<li class="breadcrumb-item" aria-current="page">Details: {{$id}}</li>
					
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>





<input type="hidden" name="code" id="code" value="{{$code}}">
<input type="hidden" name="rate" id="rate" value="{{$rate}}">
<input type="hidden" name="symbol" id="symbol" value="{{$symbol}}">
<input type="hidden" name="cart_user_id" id="cart_user_id" value="{{$user->id}}">
<input type="hidden" name="cart_placement_code" id="cart_placement_code" value="{{$id}}">



<!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-12">
          <div class="box">
            
            <div class="box-body">
              




          @if($order_count == 0)
<div class="box-body">
  <h5 class="text-center">Select two(2) packages</h5>

<div class="row">
  <div class="col-md-3"></div>
    <div class="col-md-6">
        <form>
     {{ csrf_field() }}
    <div class="form-group">
                <label class="form-label">Packages <span class="text-danger">*</span></label>
                <div class="controls">
                  <div class="input-group">
                   <select class="form-control" id="cart_package_id" name="cart_package_id">
                     <option value="">Select</option>
                     @foreach($packages as $pac)
                     <option value="{{$pac->package_id}}">{{$pac->p_name}}</option>
                     @endforeach
                   </select>
                    <button class="btn btn-info btn-sm" type="button" id="add_to_cart">Select</button> &nbsp;<button class="btn btn-success btn-sm" type="button" id="submit_packages">Submit</button> 
                  </div>
                </div>
              </div>
  </form>
    </div>
      <div class="col-md-3"></div>
</div>


  <center><div class="row" id="package_body">

  </div></center>


</div>

          @else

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
      <span class="d-none d-md-block">Sent Files</span>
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
        <div class="box">
           <div class="box-body">
             <h5 class="text-center" style="color: #000;">Placement: {{$placement->unique_code}}</h5>
              <div class="table-responsive">
            <table class="table table-hover" id="info_datatable">
              <thead>
                <tr style="background: #fff;">
                  <th>Packages & Payment</th>
                  
                  <th align="center"></th>
                  <th></th>
                </tr>
              </thead>

              <tbody>
               @foreach($brints as $brint)
               <tr>
                 <th class="bg-success">{{$brint->p_name}}:</th>
                    <td>
                      @if($brint->reg == null)
                      <button class="btn btn-primary btn-sm" id="open_setup" data-order="{{$brint->order_unique_id}}" data-package="{{$brint->package_id}}" data-category="{{$brint->p_cat_id}}" data-title="{{$brint->p_name}}" data-user="{{$user->id}}">Setup</button>
                    @else
                    {{$brint->reg->batch_name}} <button class="btn btn-warning btn-sm btn-icon" id="open_setup" data-order="{{$brint->order_unique_id}}" data-package="{{$brint->package_id}}" data-category="{{$brint->p_cat_id}}" data-title="{{$brint->p_name}}" data-user="{{$user->id}}"><i class="fa fa-pencil"></i></button>
                  @endif
                </td>
                    <td>
                      @if($brint->reg == null)
                      <i>Setup</i>
                    @else
                    <a href="/admin/brint/v2/{{$brint->package_id}}/{{$brint->p_cat_id}}/{{$brint->order_unique_id}}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                  @endif
                    </td>
               </tr>

               @endforeach
                <tr style="background: #fff;">
                    <th class="bg-success">Payment Status:</th>
                    <td>@if($placement->payment_status == 'pending' AND $placement->placement_status == 'approved') <span class="badge badge-warning">Pending</span> @elseif($placement->payment_status == 'pending' AND $placement->placement_status == 'pending') <span class="badge badge-warning">Pending</span> @elseif($placement->payment_status == 'FPP' ) <<span class="badge badge-success">First Payment</span> @elseif($placement->payment_status == 'PSP' ) <span class="badge badge-info">Second Payment</span> @elseif($placement->payment_status == 'PTP' )<span class="badge badge-primary">Third Payment</span> @elseif($placement->payment_status == 'manual' )<span class="badge badge-primary">Manual Payment</span> @else <span class="badge badge-primary">Full Payment</span> @endif </td>
                    <td>£{{number_format($placement->paid)}}</td>
                  </tr>
              </tbody>

               <thead>
                <tr style="background: #fff;">
                  <th>Basic Data</th>
                  
                  <th align="center"></th>
                  <th></th>
                </tr>
              </thead>

              <tbody>
                <tr style="background: #fff;">
                    <th class="bg-success">First Name:</th>
                    <td>{{strtoupper($placement->first_name)}}</td>
                    <td></td>
                  </tr>
                  <tr style="background: #fff;">
                    <th class="bg-success">Last Name:</th>
                    <td>{{strtoupper($placement->second_name)}}</td>
                    <td></td>
                  </tr>
                  <tr style="background: #fff;">
                    <th class="bg-success">Contact Number:</th>
                    <td>{{strtoupper($placement->contact_number)}}</td>
                    <td></td>
                  </tr>
                     <tr style="background: #fff;">
                    <th class="bg-success">School:</th>
                    <td>{{strtoupper($placement->school_name)}}</td>
                    <td></td>
                  </tr>
                   <tr style="background: #fff;">
                    <th class="bg-success">Course:</th>
                    <td>{{strtoupper($placement->course)}}</td>
                    <td></td>
                  </tr>
                  
              </tbody>

            </table>
          </div>


           </div>
         </div>
      </div>

      <div class="col-md-6">
        <div class="table-responsive">
            <table class="table table-hover" id="info_datatable">
         

               <thead>
                <tr style="background: #fff;">
                  <th>Basic Data</th>
                  
                  <th align="center"></th>
                  <th></th>
                </tr>
              </thead>

              <tbody>
              
                
                  <tr style="background: #fff;">
                    <th class="bg-success">Curriculum Vitae:</th>
                    <td><a href="{{$placement->cv}}" class="btn btn-success btn-icon btn-sm" target="_blank"><i class="fa fa-download"></i></a></td>
                    <td></td>
                  </tr>

                <tr style="background: #fff;">
                    <th class="bg-success">Starting Date:</th>
                    <td>{{strtoupper($placement->starting_date)}}</td>
                    <td></td>
                  </tr>
                  <tr style="background: #fff;">
                    <th class="bg-success">Ending Date:</th>
                    <td>{{strtoupper($placement->ending_date)}}</td>
                    <td></td>
                  </tr>
                 
                 
              </tbody>

                <thead>
                <tr style="background: #fff;">
                  <th>Company Assign</th>
                  
                  <th align="center"></th>
                  <th></th>
                </tr>
              </thead>


              <tbody>
                  <tr style="background: #fff;">
                    <th class="bg-success">Company:</th>
                    <td>@if(count($coms) > 0) @foreach($coms as $com) {{$com->company_name}} @endforeach  @else <button class="btn btn-success btn-sm" id="open_assign">Assign</button>@endif</td>
                    <td>@if(count($coms) > 0)  <button class="btn btn-warning btn-sm" id="open_assign"><i class="fa fa-pencil" title="update assign"></i></button> @else @endif</td>
                  </tr>
              </tbody>

            </table>
          </div>
                 <div class="box bg-gray">
           <div class="box-body">
            <h6 class="text-center" style="color: #fff;">Upload File</h6>
             

            <form id="upload_file" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}

            <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">File</label>
            <input type="file" name="file_name" id="file_name" class="form-control" accept="application/pdf,.zip,.rar,.7zip,.docx" >
<small style="color: #fff; font-weight: 500;"></small>
</div>

         <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Description</label>
            <textarea class="form-control" rows="" cols="" id="desc" name="desc" placeholder="Say Something here..........."></textarea>
<small style="color: #fff; font-weight: 500;"></small>
</div>
  

<input type="hidden" name="placement_code" id="placement_code" value="{{$id}}">
<input type="hidden" name="user_id" id="user_id" value="{{$user->id}}">
<input type="hidden" name="placement_id" id="placement_id" value="{{$placement->placement_id}}">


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

                   <h5 class="text-center" style="color: #000; font-size: 1000;">Received Files</h5>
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
                    <td><a href="{{$file->file_name}}" class="btn btn-success btn-icon" download ><i class="fa fa-download"></i></a>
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
    </div>
  </div>



    <div class="tab-pane" id="profile1">
         <div class="box">
      <div class="box-body">
          
        <!-- <h5 class="text-center" style="color: #fff;">Files</h5> -->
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
                    <td>{{$file->desc}}
                      @if($file->status == '1')
                      <span class="badge btn-success">shown</span>
                      @else
                      <span class="badge btn-danger">hidden</span>
                      @endif</td>
                    <td><a href="{{$file->file_name}}" class="btn btn-success btn-icon" download ><i class="fa fa-download"></i></a> <a href="javascript:void(0);" class="btn btn-danger btn-icon" data-id="{{$file->placement_file_upload_id}}" id="delete_file" data-status="delete"><i class="fa fa-trash"></i></a>

                     
                       @if($file->status == '1')
                      <a href="javascript:void(0);" class="btn btn-success btn-icon" data-id="{{$file->placement_file_upload_id}}" id="delete_file" data-status="deactivate"><i class="fa fa-eye" style="color: red;"></i></a>
                      @else
                      <a href="javascript:void(0);" class="btn btn-primary btn-icon" data-id="{{$file->placement_file_upload_id}}" id="delete_file" data-status="activate"><i class="fa fa-eye" style="color: #fff;"></i></a>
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




      <div class="tab-pane" id="chat1">
    <p>...</p>
  </div>



</div>




@endif

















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
$('#user_file_datatable').DataTable();
$('#admin_uploaded_file_datatable').DataTable();

var _tokens = $('input[name=_token]').val();

    function addCommas(nStr){

    nStr +='';
    x = nStr.split('.');
    x1 = x[0];
    x2 = x.length > 1 ? '.' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while(rgx.test(x1)){
      x1 = x1.replace(rgx, '$1' + ',' + '$2');
    }
    return x1 + x2;
  }



$('body').delegate('#open_setup', 'click', function(){

    var order_id = $(this).data('order');
    var category_id = $(this).data('category');
    var package_id = $(this).data('package');
     var title = $(this).data('title');
      var user_id = $(this).data('user');


   
    $('#title').html(title);
    $('#category_id').val(category_id);
    $('#user_id').val(user_id);
    $('#order_id').val(order_id);

FetchCalende(package_id);
  
    $('#BrintModal').show();
    

});

$('#close_up_brint').click(function(){

$('#BrintModal').hide();

});





function FetchCalende(package_id=""){

        $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.brint.package.fetchcalender')}}",
        method:"POST",
        data:{package_id:package_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);
    var option = '<option value="">Choose Your Preferred Date</option>';
    $('#calender_id').empty();
    if (data == '') {
      $('#calender_id').html('<option value="">No Record Found</option>');
    }else{

      $('#calender_id').append(option);
       $.each(data, function(i, value){

        let start_date = new Date(value.starting_date);
        var starting_date = start_date.toLocaleString('en-us', { day: 'numeric', month: 'short', year: 'numeric' });

         let end_date = new Date(value.ending_date);
        var ending_date = end_date.toLocaleString('en-us', { day: 'numeric', month: 'short', year: 'numeric' });

        var calender_id = '<option value="'+value.calender_id+'"> '+value.batch_name+' '+starting_date+' - '+ending_date+'</option>';
          //$('#calender_id').html(option);
          $('#calender_id').append(calender_id); 
      });

    }

          }
        
         })

}






function FetchTime(calender_id=""){

        $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.brint.package.fetchtime')}}",
        method:"POST",
        data:{calender_id:calender_id,_tokens:_tokens},
        success:function(data){

   // console.log(data);
    var option = '<option value="">Select Your Preferred Time</option>';
    $('#time_id').empty();
    if (data == '') {
      $('#time_id').html('<option value="">No Record Found</option>');
    }else{

      //$('#time_id').append(option);
       $.each(data, function(i, value){

        var time_id = '<option value="'+value.calender_time_id+'">'+value.starting_time+' - '+value.ending_time+' ('+value.day_name+')</option>';

          $('#time_id').append(time_id); 
      });

    }

          }
        
         })

}



$("#calender_id").keyup(function(){
    var calender_id = $(this).val();
   
   FetchTime(calender_id);

 });

$("#calender_id").bind("change keyup", function(event){
  var calender_id = $(this).val();
   
   FetchTime(calender_id);

 });







$('#submit_setup').click(function(event){

  event.preventDefault();

  var time_id = $('#time_id').val();
  var calender_id = $('#calender_id').val();
  var category_id = $('#category_id').val();
  var package_id = $('#package_id').val();
  var order_id = $('#order_id').val();
  var user_id = $('#user_id').val();

    var cohort = $('#cohort').val();
    var payment = $('#payment').val();
    var country = $('#country').val();
  

  if (calender_id == '') {
swal("Batch!", "Field is Required", "info");
  }else if (time_id == '') {
swal("Time!", "Field is Required", "info");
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
        url:"{{route('admin.brint.package.brintsetup')}}",
        method:"POST",
        data:{time_id:time_id,calender_id:calender_id,category_id:category_id,package_id:package_id,order_id:order_id,user_id:user_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 1) {

     

  swal("Success!", "Successful", "success");
//List(cohort,payment,country);
window.location.reload();


    }else{
  swal("Error!", data, "error");

    }

          }
        
         })

      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })

  }



});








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
    url:"{{ route('admin.placement.upload') }}",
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

    swal("Success!", "Uploaded Successfully", "success");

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
    url:"{{route('admin.placement.delete')}}",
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



$('#open_assign').click(function(){

$('#AssignModal').show();

})


$('#close_up_assign').click(function(){

$('#AssignModal').hide();

});





$('#assign_btn').click(function(event){

  event.preventDefault();

  var placement_id = $('#placement_id').val();
  var company_id = $('#company_id').val();
  var user_id = $('#user_id').val();
  var placement_code = $('#placement_code').val();


  if (company_id == '') {
swal("Company!", "Field is Required", "info");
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
        url:"{{route('admin.placement.assign')}}",
        method:"POST",
        data:{company_id:company_id,placement_code:placement_code,placement_id:placement_id,user_id:user_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 1) {
swal("Success!", "Successful", "success");
//List(cohort,payment,country);
window.location.reload();


    }else{
  swal("Error!", data, "error");

    }

          }
        
         })

      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })

  }



});







$('#add_to_cart').click(function(event){

  event.preventDefault();

var cart_package_id = $('#cart_package_id').val();
var cart_user_id = $('#cart_user_id').val();

if (cart_package_id == '') {
swal("Package!","Field is required", "error");
}else{

    $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.placement.add_to_cart')}}",
        method:"POST",
        data:{cart_package_id:cart_package_id,cart_user_id:cart_user_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if(data == 1){
//swal("Success!","Added Successfully", "success");
$('#cart_package_id').val('');
fetchPackages();
    }else{
fetchPackages();
swal("Error!",data, "error");

    }

          }
        
         })

}


});



 var code = $('#code').val();
    var rate = $('#rate').val();
    var symbol = $('#symbol').val();







    fetchPackages();

function fetchPackages(){

var cart_user_id = $('#cart_user_id').val();

        $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.placement.list_cart')}}",
        method:"POST",
        data:{cart_user_id:cart_user_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    $('#package_body').empty();
    if (data == '') {

    }else{

       $.each(data, function(i, value){



//                   if (value.usercart == '') {

//     var cart = '<a href="javascript:void(0);" class="btn btn-sm btn-primary-light" id="add_to_cart" data-id="'+value.package_id+'">Add <i class="fa fa-shopping-cart"></i></a> ';      
// var cart_status = 0;
//         }else{

var cart = '<a href="javascript:void(0);" class="btn btn-sm btn-danger-light" id="remove_from_cart" data-id="'+value.package_id+'">Remove <i class="fa fa-shopping-cart"></i></a> ';
  var cart_status = 1;        
        //}


         var price_1 = rate * value.p_price;
        var price = Math.ceil(price_1);

        if (value.p_old_price == '') {
          var older = '';
        }else{
          var old_price_1 = rate * value.p_old_price;
        var old_price = Math.ceil(old_price_1);
          var older = '<p class="fs-16 mb-0 text-fade me-10"><del>'+symbol+''+addCommas(old_price)+'</del></p>';
          
        }

        // if (value.p_cat_id == 1) {
var view = '<a href="/package/'+value.p_name+'" class="btn btn-sm btn-primary me-2" target="_blank">View details</a>';
        // }else{
        //   var view = '<a href="javascript:void(0);" class="btn btn-sm btn-primary me-2" id="view_package" data-text="'+value.p_desc+'" data-title="'+value.p_name+'">View details</a>';
        // }



var package_body = '<div class="col-xl-3 col-md-6 col-12"><div class="box"><div class="box-body"><div class="overlay position-relative"><center><img src="'+value.p_icon+'" alt="" class="" style="width: 70px;"></center></div><div class="mt-30 pro-dec text-center"><h5 class="fw-500"><a href="#">'+value.p_name+'</a></h5><p>'+value.category_name+'</p><div class="price-dle d-flex justify-content-center align-items-center">'+older+'<p class="fs-16 mb-0 fw-600">'+symbol+''+addCommas(price)+'</p></div> <div class="pt-btn">'+cart+''+view+'</div> </div></div></div></div>';
      $('#package_body').append(package_body);

 
});


    }




          }
        
         })

}









$('body').delegate('#remove_from_cart','click', function(event){

  event.preventDefault();

  var id = $(this).data('id');
  var cart_user_id = $('#cart_user_id').val();

 $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.placement.remove_from_cart')}}",
        method:"POST",
        data:{id:id,cart_user_id:cart_user_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 1) {
//swal("Success!","Removed Successfully", "success");

fetchPackages();
    }else{
fetchPackages();
swal("Opps!",data, "error");

    }

          }
        
         })



});





$('#submit_packages').click(function(event){

  event.preventDefault();

  var cart_placement_code = $('#cart_placement_code').val();
   var cart_user_id = $('#cart_user_id').val();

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
        url:"{{route('admin.placement.submit_from_cart')}}",
        method:"POST",
        data:{cart_placement_code:cart_placement_code,cart_user_id:cart_user_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if(data == 1){
swal("Success!","Submitted Successfully", "success");
$('#package_id').val('');
fetchPackages();
window.location.reload();
    }else{
fetchPackages();
swal("Error!",data, "error");

    }

          }
        
         })


      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })

});













	});
</script>



@include('AdminInc.brint_reg')
@include('AdminPages.placement.inc.assign')
@endsection