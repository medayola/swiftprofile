@extends('MainLayouts.app')
@section('content')


@if(count($details) > 0)
@foreach($details as $det)

 <section id="" class="section gray-bg" style="background: #fff;margin-top: 60px;">
      <div class="container">
      	<div class="row">
      		<div class="col-lg-2"></div>

      		<div class="col-lg-8">
      <div class="contact-form white-bg p-30px box-shadow" style="margin-top: 30px;">               
              <h5 class="dark-color font-alt m-20px-b text-center">Facilitators Survey Form</h5>
              <p class="dark-color font-alt m-20px-b text-center"> -- </p>
              <div class="alert alert-success" id="alert_success" style="display: none;"></div>
              <div class="alert alert-danger" id="alert_danger" style="display: none;"></div>
                <form id="survey_form" method="POST" enctype="multipart/form-data">
                  {{ csrf_field() }}

                    <input type="hidden" name="id" id="id" value="{{$det->survey_form_id}}">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <input id="" type="text" name="" class="form-xl form-control" value="{{$det->name}}" readonly >
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <input id="" type="text" name="" class="form-xl form-control" value="{{$det->email}}" readonly >
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                      	<label>Course Title</label>
                        <input id="" type="text" name="" class="form-xl form-control" value="{{$det->p_name}}" readonly >
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                      	<label>Rate the facilitator and class</label>
                        <select class="form-control" id="rate" name="rate">
                    			<option value="">Select</option>
                    			<option value="1">1</option>
                    			<option value="2">2</option>
                    			<option value="3">3</option>
                    			<option value="4">4</option>
                    			<option value="5">5</option>
                    		</select>

                    		<div id="display_stars">
                    			
                    		</div>
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="form-group">
                      	<label>Comment</label>
                        <textarea id="comment" placeholder="Your Comment" name="comment" class="form-xl form-control"></textarea>
                      </div>
                    </div>

                    <div class="col-md-12">
                    	<div class="form-xl form-group">
                    		<label>How did you hear about us ?</label>
                    		<select class="form-control" id="hear" name="hear">
                    			<option value="">Select</option>
                    			<option value="LinkedIn">LinkedIn</option>
                    			<option value="Facebook">Facebook</option>
                    			<option value="Instagram">Instagram</option>
                    			<option value="Others">Others</option>
                    		</select>
                        <input id="others" name="others" type="text" placeholder="Type here" class="form-xl form-control" style="display: none;">
                      </div>
                    </div>
                 
                    <div class="col-md-12">
                        <div class="send">
                           <button class="m-btn m-btn-t-theme" type="submit" name="send" id="sendBtn">Submit</button> 
                        </div>
                    </div>
                  </div>
                </form>
            </div>
      		</div>

      		<div class="col-lg-2"></div>
      	</div>


      </div>
  </section>
@endforeach
  @else

 <section id="" class="section gray-bg" style="background: #fff;margin-top: 60px;">
      <div class="container">
<center><h4>Invalid Link !!!</h4></center>
      </div>
  </section>

  @endif
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
	
	$(document).ready(function(){





// $("#search_ticket").keyup(function(){
//     var search_ticket = $(this).val();
   
//    FetchBets(search_ticket);

//  });



$("#hear").bind("change keyup", function(event){
    var hear = $(this).val();
   
   	if (hear == 'Others') {

   		$('#hear').hide();
   		$('#others').show();
   	}else{
   		$('#hear').show();
   		$('#others').hide();
   	}

 });


$("#rate").bind("change keyup", function(event){
    var rate = $(this).val();

    if (rate == 1) {
    	$('#display_stars').html('<span class="fa fa-star checked"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span>');
    }else if (rate == 2) {
   	$('#display_stars').html('<span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span>');
    }else if(rate == 3){
   	$('#display_stars').html('<span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star"></span><span class="fa fa-star"></span>');
    }else if (rate == 4) {
   	$('#display_stars').html('<span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star"></span>');
    }else if (rate == 5) {
       	$('#display_stars').html('<span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span><span class="fa fa-star checked"></span>');	
    }else{
        $('#display_stars').html('');
    }
   
 });



// $('#sendBtn').click(function(event){
  $('#survey_form').on('submit', function(event){

  event.preventDefault();


  var rate = $('#rate').val();
  var comment = $('#comment').val();
  var hear = $('#hear').val();
  var others = $('#others').val();
  
 
  



  if (rate == '') {
    $('#alert_danger').show();
$('#alert_danger').html('Please, kindly rate the facilitator and class.');
//alert('oka');
  }else if (comment == '') {

$('#alert_danger').show();
$('#alert_danger').html('Please, kindly enter a comment.');

  }else if (hear == '') {

       $('#alert_danger').show();
$('#alert_danger').html('Please, Select an option for how you hear about us.');

  }else if (hear == 'Others' && others == '') {

   $('#alert_danger').show();
$('#alert_danger').html('Please, Kindly tell us where you hear about us.');
  }else{
$('#alert_danger').hide();
$('#alert_success').show();
$('#alert_success').html('<i>Processing......</i>');

$.ajax({
    url:"{{ route('main.survey.form.post') }}",
    method:"POST",
    data:new FormData(this),
    dataType:'JSON',
    contentType:false,
    cache:false,
    processData:false,
    success:function(data){

    console.log(data);

  if (data == 1) {

  $('#alert_success').show();
$('#alert_success').html('<i>Submitted Successfully, Thank you.</i>');
  $('#hear').val('');
  $('#comment').val('');
$('#others').val('');
  $('#rate').val('');
   $('#display_stars').html('');

    }else{

  $('#alert_danger').show();
$('#alert_danger').html(data);

    }


          }
        
         })



  }










});







	});
</script>









@endsection