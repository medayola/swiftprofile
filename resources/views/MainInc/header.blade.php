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
            <li><a class="nav-link" href="#feature">Features</a></li>
            <li><a class="nav-link" href="#price">Price</a></li>
            <li><a class="nav-link" href="#blog">Blog</a></li>
            <li><a class="nav-link" href="#contactus">Contact</a></li>
            <li class="m-dropdown m-dropdown-multilevel">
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
            </li>
            <li><a class="nav-link-btn" href="#">Sign In</a></li>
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

      // $('#homePage').click(function(){

      //   window.location.href = '/';

      // });


    });
  </script>