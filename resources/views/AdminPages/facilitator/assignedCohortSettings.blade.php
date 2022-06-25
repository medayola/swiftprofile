@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Assigned Cohort</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Settings</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.facilitator.cohort.assign')}}">Create</a></li>
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>

    <input type="hidden" name="cohort_id" id="cohort_id" value="{{$fca->cohort_id}}">
    <input type="hidden" name="package_id" id="package_id" value="{{$fca->package_id}}">
    <input type="hidden" name="facilitator_id" id="facilitator_id" value="{{$fca->facilitator_id}}">
    
    <input type="hidden" name="assigned_by" id="assigned_by" value="{{$fca->assigned_by}}">
    <input type="hidden" name="my_id" id="my_id" value="{{auth()->guard('admin')->user()->id}}">
     <input type="hidden" name="currency" id="currency" value="{{$fca->currency}}">
    
    
    

		<!-- Main content -->
		<section class="content">
			<div class="row">
				<div class="col-12">
					<div class="box">
						<div class="box-header with-border">
						<h5 id="edit_page">Edit</h5>
						</div>
						<div class="box-body">
						  
<form id="update_form" method="POST" enctype="multipart/form-data">

 <div class="alert" id="message3" style="display: none;"></div>
 {{ csrf_field() }}
<div class="row">
  <div class="col-md-6">
     <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Facilitator</label>
     <select name="update_facilitator_id" id="update_facilitator_id" class="form-control">
       <option value="">Select a Facilitator</option>
       @foreach($facilitators as $fa)
       <option value="{{$fa->id}}">{{$fa->name}} : {{$fa->job_title}} ({{$fa->currency}})</option>
       @endforeach
     </select>
            
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>

  <div class="col-md-6">
       <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #000;">Package</label>
             <select class="form-control" id="update_package_id" name="update_package_id">
               <option value="">Select a Package</option>
               @foreach($packages as $pac)
               <option value="{{$pac->package_id}}">{{$pac->p_name}}</option>
               @endforeach
             </select>
             <small style="color: #000; font-weight: 500;"></small>
           </div>
  </div>


 <div class="col-md-6">
    <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #000;">Cohort / Batch</label>
             <select class="form-control" id="update_calender_id" name="update_calender_id">
               <option value="">Select</option>
              
             </select>
             <small style="color: #000; font-weight: 500;"></small>
           </div>
  </div>


   <div class="col-md-6">
    <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #000;">Amount</label>
             <input type="number" name="update_amount" id="update_amount" class="form-control" placeholder="Enter Expected Amount" value="{{$fca->amount}}">
             <small style="color: #000; font-weight: 500;"></small>
           </div>
  </div>


<input type="hidden" name="id" id="id" value="{{$fca->f_c_a_id}}">


</div>

@if($fca->assigned_by == auth()->guard('admin')->user()->id)
<div>
    <div class="loader"></div>
      <button class="btn btn-warning btn-sm" type="submit" value="Update">
              <i class="fa fa-plus-circle fa-lg"></i> Update
              </button>
            </div>            

@endif



      </form>


						</div>
					</div>
				</div>
			</div>




      <div class="row">
        <div class="col-12">
          <div class="box">
            <div class="box-header with-border">
                  <h5 id="add_a_coordinator"> Add a Coordinator</h5>  @if($fca->assigned_by == auth()->guard('admin')->user()->id) <a href="javascript:void(0);" class="btb btn-primary btn-sm" id="coordinators_form_btn">Create <i class="fa fa-plus"></i></a> @endif
            </div>
            <div class="box-body">
              


<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coordinator_datatable">
    <thead>
                                                    <tr style="font-size: 10px;">
                                                      <th>#</th>
                                                        <th>Admin Name</th>
                                                      <th>Role</th>
                                                      <th>Created At</th>
                                                      <th>Action</th>
                                                   
                                                       
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 10px;">
                                                    <th>#</th>
                                                          <th>Admin Name</th>
                                                      <th>Role</th>
                                                      <th>Created At</th>
                                                      <th>Action</th>
                                                      </tr>
                                                </tfoot>
                                                
                                                <tbody id="coordinator_list">
                                   
                                    
                                                </tbody>

                                            </table>
                                        </div>







            </div>
          </div>
        </div>
      </div>





      <div class="row">
        <div class="col-12">
          <div class="box">
            <div class="box-header with-border">
            <h5 id="add_payment">Add Payment Total: {{$fca->currency}}<span>{{number_format($fca->amount)}}</span> Paid: {{$fca->currency}}<span id="paid_text">{{number_format($fca->paid)}}</span></h5> @if($fca->assigned_by == auth()->guard('admin')->user()->id) <a href="javascript:void(0);" class="btb btn-dark btn-sm right" id="add_money_form">Add <i class="fa fa-plus"></i></a> @endif
            </div>
            <div class="box-body">
              



<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="payment_datatable">
    <thead>
                                                    <tr style="font-size: 10px;">
                                                      <th>#</th>
                                                        <th>Amount</th>
                                                      <th>ref ID</th>
                                                      <th>Status</th>
                                                      <th>Created at</th>
                                                      <th>Action</th>
                                                   
                                                       
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 10px;">
                                                    <th>#</th>
                                                                 <th>Amount</th>
                                                      <th>ref ID</th>
                                                      <th>Status</th>
                                                      <th>Created at</th>
                                                      <th>Action</th>
                                                      </tr>
                                                </tfoot>
                                                
                                                <tbody id="payment_list">
                                   
                                    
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

 var f = $('#facilitator_id').val();
 $('#update_facilitator_id').val(f);   
 var p = $('#package_id').val();
 $('#update_package_id').val(p);   
FetchCalender(p);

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



// $('#coordinator_datatable').DataTable();

$('#coordinators_form_btn').click(function(){
$('#AssignModal').show();





});

$('#close_up_assign').click(function(){

$('#AssignModal').hide();

});


function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


$('#assign_btn').click(function(event){

  event.preventDefault();

  var cohort_id = $('#cohort_id').val();
  var admin_id = $('#admin_id').val();
  var role = $('#role').val();
  var id = $('#id').val();


  if (admin_id == '') {

$('#message').css('display', 'block');
$('#message').html('Admin Field Must not be empty');
$('#message').addClass('alert-danger');

  }else if (role == '') {

$('#message').css('display', 'block');
$('#message').html('Role Field Must not be empty');
$('#message').addClass('alert-danger');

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
        url:"{{route('admin.facilitator.assigned.cohort.settings.add_coordinator')}}",
        method:"POST",
        data:{id:id,cohort_id:cohort_id,admin_id:admin_id,role:role,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 1) {
//swal("Success!", "Successful", "success");

$('#message').css('display', 'block');
$('#message').html('Added Successfully');
$('#message').addClass('alert-success');

getCoordinators();

$('#admin_id').val('');
$('#role').val('');

    }else{
  $('#message').css('display', 'block');
$('#message').html(data);
$('#message').addClass('alert-danger');

    }

          }
        
         })

      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })

  }



});






getCoordinators();

        function getCoordinators(){
       var cohort_id = $('#cohort_id').val();  
       var assigned_by = $('#assigned_by').val();   
       var my_id = $('#my_id').val();  

             $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.facilitator.assigned.cohort.settings.coordinator_list')}}",
        method:"POST",
        data:{cohort_id:cohort_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    $('#coordinator_list').empty();

    var no = 1;
     $.each(data, function(i, value){

      if (my_id == assigned_by) {

        var delete_btn = '<button class="btn btn-danger btn-sm" id="delete_action" data-id="'+value.cohort_coordinator_id +'"><i class="fa fa-trash"></i></button>';

      }else{

        var delete_btn = '';

      }
        
     var coordinator_list = '<tr><td>'+no+'</td><td>'+value.admin.name+' - '+value.admin.type+'</td><td>'+value.role+'</td><td>'+value.created_at+'</td><td>'+delete_btn+'</td></tr>';

     $('#coordinator_list').append(coordinator_list);  
     no++;
      });

     $('#coordinator_datatable').DataTable();



                }
        
         })



        }  







    $('body').delegate('#delete_action', 'click', function(e){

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
    url:"{{route('admin.facilitator.assigned.cohort.settings.delete_coordinator')}}",
    method:"POST",
    data:{id:id,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 1) {
  //   swal({
  //   title: "Success!",
  //   text: "Deleted successfully",
  //   icon: "success",
  //   timer: 3000,
  //   showConfirmButton: false

  // })
     getCoordinators();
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










$('#add_money_form').click(function(event){

  event.preventDefault();

$('#AddMoneyModal').show();

});



$('#close_up_add_money').click(function(){

$('#AddMoneyModal').hide();

});






$('#add_money_btn').click(function(event){

  event.preventDefault();

  var amount = $('#amount').val();
  var facilitator_id = $('#facilitator_id').val();
  var cohort_id = $('#cohort_id').val();
  var package_id = $('#package_id').val();
  var id = $('#id').val();


  if (amount == '') {

$('#message2').css('display', 'block');
$('#message2').html('Amount Field Must not be empty');
$('#message2').addClass('alert-danger');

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
        url:"{{route('admin.facilitator.assigned.cohort.settings.add_money')}}",
        method:"POST",
        data:{amount:amount,facilitator_id:facilitator_id,cohort_id:cohort_id,package_id:package_id,id:id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data.status == 1) {
//swal("Success!", "Successful", "success");

$('#message2').css('display', 'block');
$('#message2').html('Added Successfully');
$('#message2').addClass('alert-success');


$('#amount').val('');
fetchPayment();
$('#paid_text').html(addCommas(data.paid));

    }else{

$('#message2').css('display', 'block');
$('#message2').html(data);
$('#message2').addClass('alert-danger');

    }

          }
        
         })

      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })

  }



});











fetchPayment();

        function fetchPayment(){
       var cohort_id = $('#cohort_id').val();  
       var assigned_by = $('#assigned_by').val();   
       var my_id = $('#my_id').val(); 
       var currency = $('#currency').val();  

             $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.facilitator.assigned.cohort.settings.fetch_money')}}",
        method:"POST",
        data:{cohort_id:cohort_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    $('#payment_list').empty();

    var no = 1;
     $.each(data, function(i, value){

      if (my_id == assigned_by) {

        var delete_btn = '<button class="btn btn-danger btn-sm" id="trans_delete_action" data-id="'+value.f_c_p_id +'"><i class="fa fa-trash"></i></button>';

      }else{

        var delete_btn = '';

      }
        
     var payment_list = '<tr><td>'+no+'</td><td>'+currency+''+addCommas(value.amount)+'</td><td>'+value.ref_id+'</td><td>'+value.status+'</td><td>'+value.created_at+'</td><td>'+delete_btn+'</td></tr>';

     $('#payment_list').append(payment_list);  
     no++;
      });

$('#payment_datatable').DataTable();


                }


        
         })

             

        }  







$('body').delegate('#trans_delete_action', 'click', function(e){

    e.preventDefault();

    var id = $(this).data('id');
    var f_c_a_id = $('#id').val();

  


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
    url:"{{route('admin.facilitator.assigned.cohort.settings.delete_money')}}",
    method:"POST",
    data:{id:id,f_c_a_id,f_c_a_id,_tokens:_tokens},
    success:function(data){

    console.log(data)
    

    if (data.status == 1) {
$('#paid_text').html(data.paid);
     fetchPayment();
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











var c = $('#cohort_id').val();
function FetchCalender(package_id=""){

        $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.brint.fetchbatches')}}",
        method:"POST",
        data:{package_id:package_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);
    var option = '<option value="">Select a Cohort</option>';
    $('#update_calender_id').empty();
    if (data == '') {
      $('#update_calender_id').html('<option value="">No Record Found</option>');
    }else{

      $('#update_calender_id').append(option);
       $.each(data, function(i, value){

        let start_date = new Date(value.starting_date);
        var starting_date = start_date.toLocaleString('en-us', { day: 'numeric', month: 'short', year: 'numeric' });

         let end_date = new Date(value.ending_date);
        var ending_date = end_date.toLocaleString('en-us', { day: 'numeric', month: 'short', year: 'numeric' });

        var update_calender_id = '<option value="'+value.calender_id+'">'+value.batch_name+' ('+starting_date+' - '+ending_date+')</option>';
          //$('#calender_id').html(option);
          $('#update_calender_id').append(update_calender_id); 
      });

       $('#update_calender_id').val(c);
    }

          }
        
         })

}







$("#package_id").keyup(function(){

  var package_id = $(this).val();
   
   FetchCalender(package_id);

 });

$("#package_id").bind("change keyup", function(event){
  var package_id = $(this).val();
   
   FetchCalender(package_id);

 });








$('#update_form').on('submit', function(event){

  event.preventDefault();

    var update_facilitator_id = $('#update_facilitator_id').val();
    var update_calender_id = $('#update_calender_id').val();
     var update_package_id = $('#update_package_id').val();
    var update_amount = $('#update_amount').val();
    

  


if (update_facilitator_id == '') {

$('#message3').css('display', 'block');
$('#message3').html('Facilitator Field Must not be empty');
$('#message3').addClass('alert-danger');


  }else if (update_package_id == '') {

$('#message3').css('display', 'block');
$('#message3').html('Package Field Must not be empty');
$('#message3').addClass('alert-danger');


  }else if (update_calender_id == '') {

$('#message3').css('display', 'block');
$('#message3').html('Cohort Field Must not be empty');
$('#message3').addClass('alert-danger');


  }else if (update_amount == '') {

$('#message3').css('display', 'block');
$('#message3').html('Amount Field Must not be empty');
$('#message3').addClass('alert-danger');


  }else if (update_amount == 0) {

$('#message3').css('display', 'block');
$('#message3').html('Amount Field Must not be empty');
$('#message3').addClass('alert-danger');


  }else{

 
    if (confirm("Are you sure?")) {

      $('#message3').css('display', 'block');
$('#message3').html('processing.........');
$('#message3').addClass('alert-success');

      $('#loader').show();
$.ajax({
    url:"{{ route('admin.facilitator.assigned.cohort.settings.update_settings') }}",
    method:"POST",
    data:new FormData(this),
    dataType:'JSON',
    contentType:false,
    cache:false,
    processData:false,
    success:function(data){

   console.log(data);   


   if (data == 1) {

    $('#loader').hide();
    $('#message3').hide();

    swal("Success!", "Updated Successfully", "success");

window.location.reload();

  

 

   }else{

      $('#loader').hide();
    $('#message3').hide();

    swal("Error!", data, "error");

   }







    }


  });

    }




  }


});




























	});
</script>

@include('AdminPages.facilitator.inc.coordinator')
@include('AdminPages.facilitator.inc.add_money')
@endsection