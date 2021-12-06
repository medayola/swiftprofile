@extends('MainLayouts.app')
@section('header')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
@endsection
@section('content')


<section class="page-title bg-cover bg-no-repeat" style="background-image: url(/static/img/pg3.jpeg);">
      <div class="container">
        <div class="pt-title">
          <!-- <h1 class="font-alt dark-color" style="color: grey;">Packages</h1> -->
          <ol class="cs-breadcrumb">
              <li><a href="/">Home</a></li>
              <li class="active">{{$package->p_name}}</li>
          </ol>
        </div>
      </div>
    </section>

<input type="hidden" name="code" id="code" value="{{$code}}">
<input type="hidden" name="rate" id="rate" value="{{$rate}}">
<input type="hidden" name="symbol" id="symbol" value="{{$symbol}}">


 <section id="" class="section gray-bg packaging" style="background: #fff;">
      <div class="container">
        
        <div class="row">
          <div class="col-md-8">
            @if($overview->file_type == 'image')
              <img src="{{asset('images/product_images/'.$overview->file_name)}}">
            @else

            @endif


        <nav>
  <div class="nav nav-tabs" id="nav-tab" role="tablist">
    <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Course Overview</button>
    <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Course Format</button>
    <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-contact" type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Course Outline</button>

    <button class="nav-link" id="nav-payment-tab" data-bs-toggle="tab" data-bs-target="#nav-payment" type="button" role="tab" aria-controls="nav-payment" aria-selected="false">Fees & Payments</button>
    <button class="nav-link" id="nav-outcome-tab" data-bs-toggle="tab" data-bs-target="#nav-outcome" type="button" role="tab" aria-controls="nav-outcome" aria-selected="false">Learning Outcomes</button>


  </div>
</nav>
<div class="tab-content" id="nav-tabContent">
  <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">{!! $overview->course_overview !!}</div>
  <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">{!! $overview->format !!}</div>
  <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">{!! $overview->course_outline !!}</div>


  <div class="tab-pane fade" id="nav-payment" role="tabpanel" aria-labelledby="nav-payment-tab">{!! $overview->fee_and_payment !!}</div>
  <div class="tab-pane fade" id="nav-outcome" role="tabpanel" aria-labelledby="nav-outcome-tab">{!! $overview->learning_outcome !!}</div>


</div>    






          </div>
          <div class="col-md-4">
            <div>
              <h5>Title</h5>
              <p>{{$package->p_name}}</p>
            </div>
            <div>
              <h5>Location (Online)</h5>
            </div>
            <div>
              <h5>Duration</h5>
              <p>{{$overview->duration}}</p>
            </div>





@if(count($calenders) > 0)
<div style="margin: 0px!important;">
<h6>UPCOMING TRAININGS</h6>
<hr style="border-top: 2px solid red;" />
<h5><b>UPCOMING EVENTS</b></h5>
</div>
  <ul class="list-unstyled">

    @foreach($calenders as $cal)
  <li class="media my-4">
     <div class="card border-primary text-center date" style="margin-right: 20px !important;">
      <div class="card-heading month">
          <span class="card-title strong">
               {{strtoupper(date('M',strtotime($cal->starting_date)))}}
           </span>
            </div>
            <div class="card-body day text-danger">
              {{strtoupper(date('d',strtotime($cal->starting_date)))}}
            </div>
        </div>
    <div class="media-body">
      <h6 class="mt-0 mb-1">{{$cal->p_name}}</h6>
      <i class="fa fa-hourglass-start"></i> Start Date: {{date('M d, Y',strtotime($cal->starting_date))}} <br/>
        <p><b>Classes:</b></p>
            @foreach($cal->times as $time)
  
       <tr>
         <td><i class="fa fa-clock"></i> {{$time->day_name}}, {{date('h:i A',strtotime($time->starting_time))}} - {{date('h:i A',strtotime($time->ending_time))}}<br/></td>
       </tr>
        @endforeach
     

     
    </div>
  </li>
  @endforeach
 
</ul>
@else

@endif










          </div>
        </div>
        


      </div>


   
    </section>










<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script type="text/javascript">
    $(document).ready(function(){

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


$('body').delegate('#testimony', 'click', function(){

    var title = $(this).data('title');
    var text = $(this).data('text');

    $('#title_name').html(title);
    $('#text_name').html(text);

    $('#IndexModal').show();
    

});

$('#close_up_index').click(function(){

$('#IndexModal').hide();

});

$('#close_up_login').click(function(){

$('#LoginModal').hide();

});

$('#close_up_register').click(function(){

$('#RegisterModal').hide();

});

var _tokens = $('input[name=_token]').val();



Calculate();
function Calculate(){


   $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('main.Calculate')}}",
        method:"POST",
        data:{_tokens:_tokens},
        success:function(data){

    //console.log(data);

    $('#total_amount_in_cart').empty();
    $('#total_in_cart').empty();

    $('#total_amount_in_cart').html(data.symbol+''+data.total_amount);
    $('#total_in_cart').html(data.total_num);

          }
        
         })

}

 var code = $('#code').val();
    var rate = $('#rate').val();
    var symbol = $('#symbol').val();


fetchPackages();
function fetchPackages(p_name="", p_cat_id=""){

   $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('main.fetchPackages_page')}}",
        method:"POST",
        data:{p_name:p_name,p_cat_id:p_cat_id,_tokens:_tokens},
        success:function(data){

          //console.log(data);

          $('#packages_body').empty();

          if (data == '') {

        var packages_body = '<center><h5>NO RECORD FOUND</h5></center>';
      $('#packages_body').html(packages_body);

          }else{


             $.each(data, function(i, value){


                  if (value.usercart == '') {

    var cart = '<a href="javascript:void(0);" class="btn btn-success" id="add_to_cart" data-id="'+value.package_id+'">Add <i class="fa fa-shopping-cart"></i></a> ';      
var cart_status = 0;
        }else{

var cart = '<a href="javascript:void(0);" class="btn btn-danger" id="remove_from_cart" data-id="'+value.package_id+'">Remove <i class="fa fa-shopping-cart"></i></a> ';
  var cart_status = 1;        
        }

            var price_1 = rate * value.p_price;
        var price = Math.ceil(price_1);

        if (value.p_old_price == '') {
          older = '';
        }else{
          var old_price_1 = rate * value.p_old_price;
        var old_price = Math.ceil(old_price_1);
          older = '<span>/<s>'+symbol+''+addCommas(old_price)+'</s></span>';
          
        }


              var packages_body = '<div class="col-lg-3 col-md-6 m-15px-tb"><div class="price-table"><div class="icon" style="background: #fff;"><img src="images/product_images/'+value.p_icon+'" title="" alt=""></div><div class="pt-head"><h6 class="dark-color">'+value.p_name+'</h6><div class="pt-price theme-color">'+symbol+''+addCommas(price)+''+older+'</div></div><div class="pt-body"><ul><li> '+value.category_name+' </li></ul></div><div class="pt-btn">'+cart+'<a href="javascript:void(0);" class="btn btn-primary" id="view_package" data-text="'+value.p_desc+'" data-title="'+value.p_name+'">View</a></div></div></div>';

              $('#packages_body').append(packages_body);
 
        });
          }

    

          }
        
         })


}




$('body').delegate('#view_package', 'click', function(){

    var title = $(this).data('title');
    var text = $(this).data('text');

    $('#title_name').html(title);
    $('#text_name').html(text);

    $('#IndexModal').show();
    

});




         $("#p_cat_id").keyup(function(){
    var p_cat_id = $(this).val();
    var p_name = $('#p_name').val();
   
   fetchPackages(p_name,p_cat_id);

 });



$("#p_cat_id").bind("change keyup", function(event){
    var p_cat_id = $(this).val();
   
 var p_name = $('#p_name').val();
   
   fetchPackages(p_name,p_cat_id);

 });




             $("#p_name").keyup(function(){
    var p_name = $(this).val();
   
    var p_cat_id = $('#p_cat_id').val();
   
   fetchPackages(p_name,p_cat_id);

 });



$("#p_name").bind("change keyup", function(event){
    var p_name = $(this).val();
   
   var p_cat_id = $('#p_cat_id').val();
   
   fetchPackages(p_name,p_cat_id);

 });










///////////////////////////////////////////Cart Area///////////////////////////////////////////////////////////////


$('body').delegate('#add_to_cart', 'click', function(){

var p_name = $('#p_name').val();
var p_cat_id = $('#p_cat_id').val();

  var id = $(this).data('id');

    $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('main.addTocart')}}",
        method:"POST",
        data:{id:id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if(data == 'success'){
swal("Success!","Added Successfully", "success");

fetchPackages(p_name,p_cat_id);
Calculate();
    }else if (data == 'login') {

      $('#LoginModal').show();

    }else{

swal("Error!",data, "error");
    }

          }
        
         })


});
















  function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }




$('#login_cart').click(function(event){

  event.preventDefault();

  var p_name = $('#p_name').val();
var p_cat_id = $('#p_cat_id').val();

  var login_email = $('#login_email').val();
  var login_password = $('#login_password').val();

  if (login_email == '') {

    swal("Error!","Enter Email Address", "error");
  }else if (validateEmail(login_email) == false) {

swal("Error!","Enter Valid Email Address", "error");
  }else if (login_password == '') {

    swal("Error!","Enter Your Password", "error");

  }else{


      $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('main.logMeIn')}}",
        method:"POST",
        data:{login_email:login_email,login_password:login_password,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 'success') {

      swal("Success!","Logged in successfully, you can now add to your cart.", "success");
  $('#login_email').val('');
  $('#login_password').val('');
  $('#LoginModal').hide();

  fetchPackages(p_name,p_cat_id);
Calculate();

    }else{

swal("Error!",data, "error");
    }

          }
        
         })


  }



});






$('#open_register_cart').click(function(){

$('#LoginModal').hide();
$('#RegisterModal').show();

});


$('#open_login_cart').click(function(){

$('#LoginModal').show();
$('#RegisterModal').hide();

});






$('#register_cart').click(function(event){

  event.preventDefault();


  var p_name = $('#p_name').val();
var p_cat_id = $('#p_cat_id').val();

  var register_name = $('#register_name').val();
  var register_phone_no = $('#register_phone_no').val();
  var register_email = $('#register_email').val();
  var register_password = $('#register_password').val();
  var register_country_name = $('#register_country_name').val();
  var register_password_again = $('#register_password_again').val();
  var referred_by = $('#referred_by').val();

 if(register_name == ''){
swal("Error!","Enter Your Full Name", "error");
 }else if (register_email == '') {

    swal("Error!","Enter Email Address", "error");
  }else if (validateEmail(register_email) == false) {

swal("Error!","Enter Valid Email Address", "error");
  }else if (register_phone_no == '') {

    swal("Error!","Enter Your Phone Number", "error");
  }else if (register_country_name == '') {

    swal("Error!","Select Your Country", "error");
  }else if (register_password == '') {

    swal("Error!","Enter Password", "error");

  }else if (register_password_again == '') {

    swal("Error!","Enter Password Again", "error");

  }else if (register_password_again != register_password) {

    swal("Error!","Password Not Match!!!", "error");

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
        url:"{{route('main.RegisterMe')}}",
        method:"POST",
        data:{referred_by:referred_by,register_name:register_name,register_email:register_email,register_phone_no:register_phone_no,register_country_name:register_country_name,register_password:register_password,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 'success') {

      swal("Success!","Registered in successfully, you can now add to your cart.", "success");

  $('#register_name').val('');
  $('#register_phone_no').val('');
 $('#register_email').val('');
  $('#register_password').val('');
  $('#register_country_name').val('');
  $('#register_password_again').val('');
  $('#referred_by').val('');
  $('#RegisterModal').hide();
  fetchPackages(p_name,p_cat_id);
Calculate();

    }else{

swal("Error!",data, "error");
    }

          }
        
         })


      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })



  }



});



$('body').delegate('#remove_from_cart','click', function(event){

  event.preventDefault();

  var id = $(this).data('id');
  var p_name = $('#p_name').val();
var p_cat_id = $('#p_cat_id').val();


 $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('main.removeFromcart')}}",
        method:"POST",
        data:{id:id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 'success') {
swal("Success!","Removed Successfully", "success");

fetchPackages(p_name,p_cat_id);
Calculate();
    }else{
swal("Opps!",data, "error");

    }

          }
        
         })



});











    $("#move_resume").click(function() {
    $('html,body').animate({
        scrollTop: $(".packaging").offset().top},
        'slow');

    $('#p_cat_id').val(2);
    fetchPackages("",2);
});



    $("#move_brint").click(function() {
    $('html,body').animate({
        scrollTop: $(".packaging").offset().top},
        'slow');

    $('#p_cat_id').val(1);
    fetchPackages("",1);
});





    $("#move_prep").click(function() {
    $('html,body').animate({
        scrollTop: $(".packaging").offset().top},
        'slow');

    $('#p_cat_id').val(3);
    fetchPackages("",3);
});





   $("#move_consulting").click(function() {
    $('html,body').animate({
        scrollTop: $(".packaging").offset().top},
        'slow');

    $('#p_cat_id').val(4);
    fetchPackages("",4);
});



















    });
</script>

@include('MainInc.login')
@include('MainInc.testify')
@include('MainInc.register')
@endsection