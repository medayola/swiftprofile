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
              <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar"
                  aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
                  <span></span>
              </button>
              <!-- / -->

              <!-- Top Menu -->
              <div class="collapse navbar-collapse justify-content-end" id="navbar">
                  <ul class="navbar-nav ml-auto align-items-lg-center">
                      <li class="m-dropdown m-dropdown-multilevel">
                          <a class="nav-link" href="#home" id="homePage">Home</a>
                      </li>
                      <li><a class="nav-link" href="#about" id="aboutPage">About Us</a></li>
                      <li><a class="nav-link" href="#feature" id="featurePage">Services</a></li>
                      <li><a class="nav-link" href="#packages" id="packagePage">Packages</a></li>
                      <li><a class="nav-link" href="#contact" id="contactPage">Contact</a></li>




                      @guest
                      <li><a class="nav-link-btn btn-primary"
                              style="color: #fff; border: 1px solid #3d59e8; background: #3d59e8;" href="/login">Log
                              in</a></li>
                      <li><a class="nav-link-btn btn-primary"
                              style="color: #fff; border: 1px solid #3d59e8; background: #3d59e8;" href="/register">Sign
                              up</a></li>
                      @else
                      <li><a class="nav-link" id="userDashboard" href="#">My Dashboard</a></li>
                      <li><a class="nav-link-btn btn-primary"
                              style="color: #fff; border: 1px solid #3d59e8; background: #3d59e8;"
                              href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"><i
                                  class="ti-sign-out"></i> Sign Out
                              {{csrf_field()}}
                              <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                  style="display: none;">
                                  {{csrf_field()}}
                              </form>
                          </a></li>
                      @endguest
                      <!-- <li><a class="nav-link-btn" href="{{route('user.cart')}}" style="color: #fff; background: blue;"><span id="total_in_cart">0</span> <i class="fa fa-shopping-cart"></i> <span id="total_amount_in_cart">0.00</span></a></li> -->
                  </ul>
              </div>
              <!-- / -->

          </div><!-- Container -->
      </nav> <!-- Navbar -->
  </header>
  <!-- Header End -->
  <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
  <script type="text/javascript">
$(document).ready(function() {

    $('#userDashboard').click(function() {

        window.location.href = '/user/dashboard';

    });

    $('#homePage').click(function() {

        window.location.href = '/#home';

    });

    $('#aboutPage').click(function() {

        window.location.href = '/#about';

    });

    $('#featurePage').click(function() {

        window.location.href = '/#feature';

    });

    $('#packagePage').click(function() {

        window.location.href = '/#packages';

    });

    $('#contactPage').click(function() {

        window.location.href = '/#contact';

    });

    var _tokens = $('input[name=_token]').val();


    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


    // $('#sendBtn').click(function(event){
    $('#upload_testimony').on('submit', function(event) {

        event.preventDefault();


        var name = $('#name').val();
        var email = $('#email').val();
        var phone_no = $('#phone_no').val();
        var msg = $('#msg').val();
        var s_key = '6LeqoVoeAAAAAM1ASY-3ieS7CnEP129LXL_FWfCW';




        if (name == '') {
            $('#alert_danger').show();
            $('#alert_danger').html('Please, Kindly Enter Your Name.');
            //alert('oka');
        } else if (email == '') {

            $('#alert_danger').show();
            $('#alert_danger').html('Please, Kindly Enter Your Email Address.');

        } else if (validateEmail(email) == false) {

            $('#alert_danger').show();
            $('#alert_danger').html('Please, Kindly Enter Valid Email Address.');


        } else if (phone_no == '') {

            $('#alert_danger').show();
            $('#alert_danger').html('Please, Kindly Enter Your Phone Number.');

        } else if (msg == '') {

            $('#alert_danger').show();
            $('#alert_danger').html('Please, Kindly Leave Your Comment.');
        } else {
            $('#alert_danger').hide();
            $('#alert_success').show();
            $('#alert_success').html('<i>Processing......</i>');

            $.ajax({
                url: "{{ route('main.contactuspost') }}",
                method: "POST",
                data: new FormData(this),
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {

                    console.log(data);

                    if (data == 1) {

                        $('#alert_success').show();
                        $('#alert_success').html(
                            '<i>Sent, You will get a relpy from us ASAP.</i>');
                        $('#name').val('');
                        $('#phone_no').val('');
                        $('#email').val('');
                        $('#msg').val('');


                    } else {

                        $('#alert_danger').show();
                        $('#alert_danger').html(data);

                    }


                }

            })



        }










    });










});
  </script>