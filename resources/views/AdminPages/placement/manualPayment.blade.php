@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Placement Manual Payment</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">{{$placement->unique_code}}</li>
								<li class="breadcrumb-item active" aria-current="page">{{$user->name}}</li>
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
						  


<form id="make_manual_payment" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}


 <input type="hidden" name="user_id" id="user_id" value="{{$user->id}}">
 <input type="hidden" name="placement_id" id="placement_id" value="{{$placement->placement_id}}">
 <input type="hidden" name="unique_code" id="unique_code" value="{{$placement->unique_code}}">


<div class="row">
       <div class="col-md-4">
           <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">First and Last Name</label>
            <input type="text" class="form-control" value="{{$placement->first_name}} {{$placement->second_name}}" readonly >
<small style="color: #000; font-weight: 500;"></small>
</div>
       </div>
        <div class="col-md-4">
               <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Phone Number</label>
            <input type="text" class="form-control" value="{{$placement->contact_number}}" readonly >
<small style="color: #000; font-weight: 500;"></small>
</div>
        </div>


                <div class="col-md-4">
               <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Email Address</label>
            <input type="text" class="form-control" value="{{$user->email}}" readonly >
<small style="color: #000; font-weight: 500;"></small>
</div>
        </div>

              <div class="col-md-4">
               <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">School Name</label>
            <input type="text" class="form-control" value="{{$placement->school_name}}" readonly >
<small style="color: #000; font-weight: 500;"></small>
</div>
        </div>



              <div class="col-md-4">
               <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Course Title</label>
            <input type="text" class="form-control" value="{{$placement->course}}" readonly >
<small style="color: #000; font-weight: 500;"></small>
</div>
        </div>



              <div class="col-md-4">
               <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Starting and Ending Date</label>
            <input type="text" class="form-control" value="S: {{$placement->starting_date}}, E: {{$placement->ending_date}}" readonly >
<small style="color: #000; font-weight: 500;"></small>
</div>
        </div>
          

        
     </div>


<hr>

<div class="row">

    <div class="col-md-3">
                 <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Initial Amount</label>
       <div class="input-group mb-3">
      <span class="input-group-text bg-primary"><i class="" id="">£</i></span>
            <input type="text" name="p_price" id="p_price" class="form-control" value="{{$placement->amount}}" readonly >
          </div>
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label for="control-label" style="font-weight: 500; color: #000;">Coupon Code</label>
   <input type="text" name="coupon_code" id="coupon_code" class="form-control" placeholder="Enter Coupon Code" >
  <small style="color: #0828B9; font-weight: 500;">Optional.</small>
                 </div>
  </div>

   <div class="col-md-2">
  <div class="form-group">
      <label for="control-label" style="font-weight: 500; color: #000;">Coupon Rate</label>
   <input type="text" name="coupon_rate" id="coupon_rate" class="form-control" readonly >
 
  </div>
  </div>

   <div class="col-md-3">
 <div class="form-group">
  <label for="control-label" style="font-weight: 500; color: #000;">Coupon Discount</label>
  <div class="input-group mb-3">
      <span class="input-group-text bg-primary"><i class="" id="">£</i></span>
    <input type="text" name="coupon_bonus" id="coupon_bonus" class="form-control" value="0" readonly >
        </div>
                                       
        </div>
  </div>

</div>


<hr>

<div class="row">
 
 


   <div class="col-md-6">
<div class="form-group">
  <label for="control-label" style="font-weight: 500; color: #000;">Amount</label>
  <div class="input-group mb-3">
      <span class="input-group-text bg-primary"><i class="" id="">£</i></span>
    <input type="text" name="amount" id="amount" class="form-control" placeholder="Enter Amount">
        </div>
                                       
        </div>
  </div>


    <div class="col-md-6">
 <div class="form-group">
  <label for="control-label" style="font-weight: 500; color: #000;">Total Amount</label>
  <div class="input-group mb-3">
      <span class="input-group-text bg-primary"><i class="" id="">£</i></span>
    <input type="text" name="total_amount" id="total_amount" class="form-control" value="{{$placement->amount}}" readonly >
        </div>
                                       
        </div>
  </div>


      <div class="col-md-12">
 <div class="form-group">
      <label for="control-label" style="font-weight: 500; color: #000;">Payment Comment</label>
  <textarea cols="" rows="" class="form-control" name="comment" id="comment" placeholder="Say Something....."></textarea>
  <small style="color: red;">Optional</small>
  </div>
  </div>

 
</div>



            <div>
              <br>
    <div class="loader"></div>
      <button class="btn btn-info btn-md" type="submit" value="Pay">
              <i class="fa fa-plus-circle fa-lg"></i> Pay
              </button>
              

</div>  
          
 	</div>
 
 </div>





 
       

    


      </form>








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
   <script src="{{ asset('vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<!--   <script>
    CKEDITOR.replace('comment');
  
</script> -->
<script type="text/javascript">
	
	$(document).ready(function(){

    function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

var _tokens = $('input[name=_token]').val();



$('#make_manual_payment').on('submit', function(event){

  event.preventDefault();


     var coupon_code = $('#coupon_code').val();
    var coupon_rate = $('#coupon_rate').val();
    var amount = $('#amount').val();

    var p_price = $('#p_price').val();
     var total_amount = $('#total_amount').val();



  if (p_price == 0) {

$('#message').css('display', 'block');
$('#message').html('Initial Amount Field Must not be Zero (0)');
$('#message').addClass('alert-danger');


  }else if (parseFloat(amount) == '') {

$('#message').css('display', 'block');
$('#message').html('Amount Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (parseFloat(amount) == 0) {

$('#message').css('display', 'block');
$('#message').html('Amount Field Must not be Zero (0)');
$('#message').addClass('alert-danger');


  }else if (parseFloat(amount) > parseFloat(total_amount)) {

$('#message').css('display', 'block');
$('#message').html('Amount is greater than Total Amount');
$('#message').addClass('alert-danger');


  }else if (coupon_code != '' && coupon_rate == '') {

$('#message').css('display', 'block');
$('#message').html('Coupon Issue');
$('#message').addClass('alert-danger');


  }else{

        if (confirm("Are you sure?")) {

$('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

      $('#loader').show();


$.ajax({
    url:"{{ route('admin.placement.makeManualPayment') }}",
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
    $('#message').hide();

    swal("Success!", "Created Successfully", "success");


  window.location.href = '/admin/placement/index';

  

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















function FetchCoupon(coupon_code=""){

var user_id = $('#user_id').val();

        $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.placement.fetchCoupon')}}",
        method:"POST",
        data:{coupon_code:coupon_code,user_id:user_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);
   
   $('#coupon_bonus').empty();
   $('#coupon_rate').empty();
   var p_price = $('#p_price').val();
    if (data == '') {
   var coupon_rate = '';
   var coupon_bonus = 0;   
   $('#coupon_bonus').val(coupon_bonus);
   $('#coupon_rate').val(coupon_rate);
   // $('#trial_amount').val('0');
  $('#amount').val('0'); 
  $('#total_amount').val(p_price); 


  var total_amount = parseFloat(p_price) - parseFloat(coupon_bonus);

   $('#total_amount').val(Math.round(total_amount));
   //TotalAmount(p_price,coupon_bonus)

$('#message').css('display', 'block');
$('#message').html('Invalid coupon code / used coupon code');
$('#message').addClass('alert-danger');


    }else{

      $('#message').hide();
      
       $.each(data, function(i, value){

  var coupon_rate = value.percentage;
   var coupon_bonus = (coupon_rate/100) * parseFloat(p_price);

    $('#coupon_bonus').val(Math.round(coupon_bonus));
   $('#coupon_rate').val(coupon_rate);
   // $('#trial_amount').val('0');
  $('#amount').val('0');

var total_amount = parseFloat(p_price) - parseFloat(coupon_bonus);

   $('#total_amount').val(Math.round(total_amount));
   //TotalAmount(p_price,coupon_bonus)
      
      });

    }

          }
        
         })

}




$("#coupon_code").keyup(function(){
    var coupon_code = $(this).val();

    if (coupon_code == '') {

   var p_price = $('#p_price').val(); 
   $('#coupon_bonus').val(0);  
   $('#total_amount').val(p_price);  
   

    }else{
      FetchCoupon(coupon_code);
    }
   
   

 });



$("#coupon_code").bind("change keyup", function(event){
    var coupon_code = $(this).val();
   
    if (coupon_code == '') {

   var p_price = $('#p_price').val(); 
   $('#coupon_bonus').val(0);  
   $('#total_amount').val(p_price);  
   

    }else{
      FetchCoupon(coupon_code);
    }

 });









	});
</script>


@endsection