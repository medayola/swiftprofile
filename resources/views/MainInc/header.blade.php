  <!-- Header -->
  <header class="header-nav">
    <nav class="navbar navbar-expand-lg">
      <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="#">
          <img src="{{asset('static/img/logo.png') }}" title="" alt="">
        </a>
        <!-- / -->

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
            <span></span>
        </button>
        <!-- / -->

        <!-- Top Menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbar">
          <ul class="navbar-nav ml-auto align-items-lg-center">
            <li class="m-dropdown m-dropdown-multilevel">
              <a class="nav-link" href="#home" id="homePage">Home</a>
      <!--         <i class="fa fa-angle-down m-dropdown-toggle"></i> -->
        <!--       <ul class="m-dropdown-menu">
                  <li><a href="index.html">Home Option 1</a></li>
                  <li><a href="index01.html">Home option 2</a></li>
                  <li><a href="index02.html">Home option 3</a></li>
                  <li><a href="index03.html">Home option 4</a></li>
                  <li><a href="index04.html">Home option 5</a></li>
                  <li><a href="index05.html">Home option 6</a></li>
                  <li><a href="index06.html">Home option 7</a></li>
              </ul> -->
            </li>
            <li><a class="nav-link" href="#about">About Us</a></li>
            <li><a class="nav-link" href="#feature">Services</a></li>
            <li><a class="nav-link" href="#packages">Packages</a></li>
            <!-- <li><a class="nav-link" href="#facts">Fact</a></li> -->
      <!--   <li><a class="nav-link" href="#blog">Blog</a></li> -->
            <li><a class="nav-link" href="#contact">Contact</a></li>


            
           <!--  <li class="m-dropdown m-dropdown-multilevel">
              <a class="nav-link" href="#">Pages</a>
              <i class="fa fa-angle-down m-dropdown-toggle"></i>
              <ul class="m-dropdown-menu">
                  <li><a href="about-us.html">About Us</a></li>
                  <li><a href="services.html">Services</a></li>
                  <li><a href="portfolio.html">Portfolio</a></li>
                  <li><a href="features.html">Features</a></li>
                  <li><a href="team.html">Our Team</a></li>
                  <li><a href="faq.html">FAQ's</a></li>
                  <li><a href="contact-us.html">Contact Us</a></li>
                  <li><a href="blog.html">Blog</a></li>
                  <li><a href="blog-details.html">Blog Details</a></li>
              </ul>
            </li> -->

            @guest
                        <li><a class="nav-link-btn" href="/login">Sign In</a></li>
            @else
           <li><a class="nav-link" id="userDashboard" href="#">My Account</a></li>
            <li><a class="nav-link-btn" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();" ><i class="ti-sign-out"></i> Sign Out
                                                {{csrf_field()}}
                                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                          {{csrf_field()}}
                                        </form>
                                            </a></li>
            @endguest
<li><a class="nav-link-btn" href="{{route('user.cart')}}" style="color: #fff; background: blue;"><span id="total_in_cart">0</span> <i class="fa fa-shopping-cart"></i> £<span id="total_amount_in_cart">0.00</span></a></li>
          </ul>
        </div>
        <!-- / -->

      </div><!-- Container -->
    </nav> <!-- Navbar -->
  </header>
  <!-- Header End -->
<script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
  <script type="text/javascript">
    
    $(document).ready(function(){

      $('#userDashboard').click(function(){

        window.location.href = '/user/dashboard';

      });


var _tokens = $('input[name=_token]').val();


function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


$('#sendBtn').click(function(event){

  event.preventDefault();


  var name = $('#name').val();
  var email = $('#email').val();
  var phone_no = $('#phone_no').val();
  var msg = $('#msg').val();



  if (name == '') {
    $('#alert_danger').show();
$('#alert_danger').html('Please, Kindly Enter Your Name.');
//alert('oka');
  }else if (email == '') {

$('#alert_danger').show();
$('#alert_danger').html('Please, Kindly Enter Your Email Address.');

  }else if (validateEmail(email) == false) {

$('#alert_danger').show();
$('#alert_danger').html('Please, Kindly Enter Valid Email Address.');


        }else if (phone_no == '') {

       $('#alert_danger').show();
$('#alert_danger').html('Please, Kindly Enter Your Phone Number.');

  }else if (msg == '') {

   $('#alert_danger').show();
$('#alert_danger').html('Please, Kindly Leave Your Comment.');
  }else{
$('#alert_danger').hide();
$('#alert_success').show();
$('#alert_success').html('<i>Processing......</i>');



    $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('main.contactuspost')}}",
        method:"POST",
        data:{name:name,phone_no:phone_no,email:email,msg:msg,_tokens:_tokens},
        success:function(data){

    //console.log(data);

  if (data == 'success') {

    $('#alert_success').show();
$('#alert_success').html('<i>Sent, You will get a relpy from us ASAP.</i>');
  $('#name').val('');
  $('#phone_no').val('');
$('#email').val('');
  $('#msg').val('');
  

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