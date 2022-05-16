@extends('MainLayouts.app')
@section('content')


<section class="page-title bg-cover bg-no-repeat" style="background-image: url(/static/img/home-banner.jpg);">
      <div class="container">
        <div class="pt-title">
          <h1 class="font-alt dark-color" style="color: grey;">TRTG</h1>
          <ol class="cs-breadcrumb">
              <li><a href="/">Home</a></li>
              <li class="active">Event</li>
          </ol>
        </div>
      </div>
    </section>







    <!-- 
    =======================
    Our Team
    =======================
    -->
    <section class="section gray-bg">
      <div class="container">
        <div class="row m-45px-b sm-m-25px-b justify-content-center">
          <div class="col-md-10 col-lg-8">
            <div class="section-title text-center">
              <h3 class="dark-color font-alt">Meet Our Team</h3>
              <p class="large-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
          </div> <!-- col -->
        </div>

        <div class="row">
          <div class="col-lg-3 col-md-6 col-sm-6 m-15px-tb">
            <div class="our-team box-shadow">
              <div class="img">
                <img src="/static/img/sak.png" title="" alt="" width="320px;">
               <!--  <ul class="social-icons">
                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                  <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                  <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                </ul> -->
              </div>
              <div class="team-info">
                <h5 class="dark-color">SAK ADELEYE</h5>
                <label>Program Manager, <span class="dark-color">Google</span></label>
              </div>
            </div>
          </div> <!-- col -->

          <div class="col-lg-3 col-md-6 col-sm-6 m-15px-tb">
            <div class="our-team box-shadow">
              <div class="img">
                <img src="/static/img/keji.png" title="" alt="" width="320px;">
               <!--  <ul class="social-icons">
                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                  <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                  <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                </ul> -->
              </div>
              <div class="team-info">
                <h5 class="dark-color">KEJI BARUWA</h5>
                <label>Growth & Market Lead, <span class="dark-color">Swiftprofile</span></label>
              </div>
            </div>
          </div> <!-- col -->

          <div class="col-lg-3 col-md-6 col-sm-6 m-15px-tb">
            <div class="our-team box-shadow">
              <div class="img">
                <img src="/static/img/febi.png" title="" alt="" width="320px;">
                <!-- <ul class="social-icons">
                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                  <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                  <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                </ul> -->
              </div>
              <div class="team-info">
                <h5 class="dark-color">FEB OLANIPEKUN</h5>
                <label>Assistant Manager, <span class="dark-color">Deloitte</span></label>
              </div>
            </div>
          </div> <!-- col -->

          <div class="col-lg-3 col-md-6 col-sm-6 m-15px-tb">
            <div class="our-team box-shadow">
              <div class="img">
                <img src="/static/img/trtg.png" title="" alt="" width="320px;">
               <!--  <ul class="social-icons">
                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                  <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                  <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                </ul> -->
              </div>
              <div class="team-info">
                <h5 class="dark-color">SEUN AKINYERA</h5>
                <label>CEO/Managering Director, <span class="dark-color">TRTG</span></label>
              </div>
            </div>
          </div> <!-- col -->

        </div> <!-- row -->
      </div>
    </section>





    <section class="section gray-bg">
      <div class="container">

        <div class="row">
          <div class="col-lg-2 md-p-30px-b">
         <!--    <div class="box-shadow white-bg p-30px h-100">
              <h4 class="dark-color font-alt m-20px-b">Get In Touch</h4>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
              <p><strong class="dark-color">Address</strong><br/>301 The Greenhouse London, E2 8DY UK</p>
              <p><strong class="dark-color">Email</strong><br/>support@domain.com</p>
              <p><strong class="dark-color">Phone</strong><br/>+01 440 444 4526</p>
            </div> -->
          </div>
          <div class="col-lg-8">
            <div class="contact-form white-bg p-30px box-shadow">               
              <h4 class="dark-color font-alt m-20px-b">Registration Form</h4>
               <form id="event_registration_form" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <input id="name" name="name" type="text" placeholder="Enter Your Name" class="form-xl form-control" required="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <input id="email" type="email" placeholder="Enter Your Email Address" name="email" class="form-xl form-control" required="">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                         <input id="school_name" type="text" placeholder="Enter Your School Name" name="school_name" class="form-xl form-control" required="">
                      </div>
                    </div>
                      <div class="col-md-6">
                      <div class="form-group">
                        <input id="phone_no" type="number" placeholder="Enter Your Phone number" name="phone_no" class="form-xl form-control" required="">
                      </div>
                    </div>
                      <div class="col-md-6">
                      <div class="form-group">
                         <select class="form-xl form-control" id="country_name" name="country_name">

                                         
                                                
                              </select>
                      </div>
                    </div>
                    <div class="col-md-12">
                        <div class="send">
                           <button class="m-btn m-btn-t-theme" type="submit" name="send">Submit</button>
                        </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          <div class="col-lg-2 md-p-30px-b">
           <!--  <div class="box-shadow white-bg p-30px h-100">
              <h4 class="dark-color font-alt m-20px-b">Get In Touch</h4>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
              <p><strong class="dark-color">Address</strong><br/>301 The Greenhouse London, E2 8DY UK</p>
              <p><strong class="dark-color">Email</strong><br/>support@domain.com</p>
              <p><strong class="dark-color">Phone</strong><br/>+01 440 444 4526</p>
            </div> -->
          </div>
  
        </div>
      </div>
    </section>


    <script type="text/javascript" src="{{asset('js/app.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function(){

            //alert('okay');
var _tokens = $('input[name=_token]').val();

getCountries();

        function getCountries(){


             $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('main.fetchcountries')}}",
        method:"POST",
        data:{_tokens:_tokens},
        success:function(data){

    //console.log(data);

    $('#country_name').empty();

    var e_option = '<option value="">Select Country</option>';
     $('#country_name').append(e_option);
     $.each(data, function(i, value){
        
        var country_name = '<option value="'+value.abbr+'">'+value.country_name+'</option>';
            $('#country_name').append(country_name);

 
});



                }
        
         })

        }  




            function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }



$('#event_registration_form').on('submit', function(event){

  event.preventDefault();

    var name = $('#name').val();
    var email = $('#email').val();
     var phone_no = $('#phone_no').val();
    var user_type = $('#user_type').val();
    var password = $('#password').val();

  


if (name == '') {

$('#message').css('display', 'block');
$('#message').html('Name Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (email == '') {

$('#message').css('display', 'block');
$('#message').html('Email Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (validateEmail(email) == false) {

$('#message').css('display', 'block');
$('#message').html('Invalid Email Address');
$('#message').addClass('alert-danger');

  }else if (phone_no == '') {

$('#message').css('display', 'block');
$('#message').html('Phone Number Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (school_name == '') {

$('#message').css('display', 'block');
$('#message').html('School Field Must not be empty');
$('#message').addClass('alert-danger');


  }else if (country_name == '') {

$('#message').css('display', 'block');
$('#message').html('Country Field Must not be empty');
$('#message').addClass('alert-danger');


  }else{

 
    if (confirm("Are you sure?")) {

      $('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

      $('#loader').show();
$.ajax({
    url:"{{ route('main.trtg.eventForm') }}",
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


  $('#name').val('');
  $('#email').val('');
  $('#phone_no').val('');
  $('#school_name').val('');
  $('#country_name').val('');

  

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
  





        });
    </script> 





@endsection    