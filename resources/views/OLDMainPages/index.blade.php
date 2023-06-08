@extends('MainLayouts.app')
@section('content')

<main>
    <!-- 
    =======================
    Home Banners
    =======================
    -->
    <section id="home" class="home-banner gray-bg">
        <div class="container">
            <div class="row full-screen align-items-center justify-content-center">
                <div class="col-lg-5">
                    <div class="hb-text">
                        <h6 class="theme-color">We are here for you</h6>
                        <h1 class="dark-color font-alt">Ultimate platform to build strong profile for #Tech jobs in the
                            UK, Ireland and Germany.</h1>
                        <p>
                            At SwiftProfile, we will help you with simulated learning, mentoring and a strong profile
                            with or without previous background in Tech.
                        </p>
                        <div class="btn-bar">
                            <a class="m-btn m-btn-theme" href="#feature">Learn More</a>
                            <!-- <a class="m-btn m-btn-t-theme" href="#feature">Learn More</a> -->
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 md-p-15px-l p-50px-l">
                    <img src="static/img/feature-6.svg" title="" alt="">
                </div>
            </div>
        </div> <!-- container -->
    </section>

</main>


<input type="hidden" name="code" id="code" value="{{$code}}">
<input type="hidden" name="rate" id="rate" value="{{$rate}}">
<input type="hidden" name="symbol" id="symbol" value="{{$symbol}}">



<section class="section" id="about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="embed-responsive embed-responsive-16by9">
                    <!--        <img src="static/img/video-bg.png" title="" alt=""> -->
                    <!-- <a href="https://www.youtube.com/watch?v=RPVS8uH6UOU" class="icon popup-youtube"><i class="fas fa-play"></i></a> -->
                    <!-- <iframe class="embed-responsive-item" src="static/video/v-1.mp4" allowfullscreen></iframe> -->
                    <video width="320" height="240" class="" poster="static/img/pic-3.png" controls>
                        <source src="static/video/v-1.mp4" type="video/mp4">
                        <source src="static/video/v-1.mp4" type="video/ogg">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="side-feature md-p-45px-t lg-p-0px-l p-50px-l">
                    <h2 class="dark-color font-alt">About Us</p>
                        <p style="font-weight: 400; color: #000;">There are over 2 million Tech jobs in the UK, Ireland
                            and Germany that are yet to be filled. Getting into these jobs requires a strong skillset,
                            resume, mentoring and profile that matches the job responsibilities.</p>

                        <p style="font-weight: 400; color: #000;">At Swift Profile, we enhance individual/ people to be
                            qualified for various Tech and non-Tech jobs.</p>
                        <p style="font-weight: 400; color: #000;">Do not mistake us for Certification or Structured
                            Learning Institute, We do it differently!! Our approach is to collaborate with you and get
                            you into the Job.</p>
                        <p style="font-weight: 400; color: #000;">We focus on the experience that gets you the job, not
                            the experience that leaves you with just the theoretical knowledge.</p>

                        <div class="read-more">
                            <a href="#feature" class="m-btn m-btn-theme">Explore our Services</a>
                        </div>
                </div>
            </div>
        </div>
    </div>
</section>







<!-- 
    =======================
    Features Tabs
    =======================
    -->
<section id="feature" class="section shapes-section gray-bg">
    <div class="container">
        <div class="row m-45px-b sm-m-25px-b justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="section-title text-center">
                    <label>Our Services</label>
                    <h3 class="black-color font-alt">Amazing services that suits your career needs</h3>
                    <p class="large-text">Collaborating with you to build a digital CV, strong profile and sizeable
                        portfolio that is relevant in the UK, Ireland, and Germany.</p>
                </div>
            </div> <!-- col -->
        </div> <!-- row -->

        <div class="tab-style-2 p-35px-t">
            <ul class="nav nav-fill" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link theme-after active" id="pills-Features-tab" data-toggle="pill"
                        href="#pills-Features" role="tab" aria-controls="pills-Features" aria-selected="false">
                        <div class="icon"><i class="ti-pencil-alt"></i></div>
                        <span>CV/ Resume</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link theme-after" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab"
                        aria-controls="pills-home" aria-selected="true">
                        <div class="icon"><i class="ti-check-box"></i></div>
                        <span>Break into Tech (BrinT)</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link theme-after" id="pills-profile-tab" data-toggle="pill" href="#pills-profile"
                        role="tab" aria-controls="pills-profile" aria-selected="false">
                        <div class="icon"><i class="ti-rocket"></i></div>
                        <span>Interview Prep</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link theme-after" id="pills-ikerin-tab" data-toggle="pill" href="#pills-ikerin"
                        role="tab" aria-controls="pills-ikerin" aria-selected="false">
                        <div class="icon"><i class="ti-folder"></i></div>
                        <span>Consulting</span>
                    </a>
                </li>


            </ul>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-Features" role="tabpanel"
                    aria-labelledby="pills-Features-tab">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="side-feature md-m-45px-t p-50px-r md-p-0px-r">
                                <div class="feature-content">
                                    <h3 class="black-color font-alt">Our digital CV/ Resume that presents you just the
                                        right way
                                        <!-- <span class="number">01</span> -->
                                    </h3>
                                    <p>It is often said that your resume says a lot about you. It has the ability to
                                        project your personality and skillset ahead of being considered for an
                                        opportunity or interview. Our SP Digital Resume service will:</p>
                                    <ul class="check-list">
                                        <li><i class="fas fa-check"></i> Set you up with the right opportunities</li>
                                        <li><i class="fas fa-check"></i> Project your technical and soft skills
                                            appropriately </li>
                                        <li><i class="fas fa-check"></i>Be structured to present your personality in the
                                            right way</li>
                                    </ul>
                                    <div class="read-more">
                                        <a class="m-btn m-btn-theme" href="javascript:void(0);" id="move_resume">Find
                                            Out more</a>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- col -->

                        <div class="col-lg-6 text-center order-first order-lg-last">
                            <img src="static/img/feature-5.svg" title="" alt="">
                        </div> <!-- col -->
                    </div>
                </div><!-- tab content -->

                <div class="tab-pane fade" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                    <div class="row align-items-center">
                        <div class="col-lg-6 text-center">
                            <img src="static/img/pic-3.png" title="" alt="">
                        </div> <!-- col -->

                        <div class="col-lg-6">
                            <div class="side-feature md-m-45px-t p-50px-l md-p-0px-l">
                                <div class="feature-content">
                                    <h3 class="black-color font-alt">Break into the Tech space with or without prior
                                        knowledge in Tech.
                                        <!-- <span class="number">02</span> -->
                                    </h3>
                                    <p>Not all Tech jobs require coding!!! Our break into tech (BrinT) service is
                                        tailored to empower you with simulated experience that would help you get the
                                        right job that pays well than any other sector in UK, Ireland, Canada, US and
                                        Germany.
                                    </p>
                                    <ul class="check-list">
                                        <li><i class="fas fa-check"></i> Project Management and Business Analysis</li>
                                        <li><i class="fas fa-check"></i> IT Service Management Specialist</li>
                                        <li><i class="fas fa-check"></i> Information and Cyber Security</li>
                                        <li><i class="fas fa-check"></i> Software Testing and Quality Assurance</li>
                                        <li><i class="fas fa-check"></i> Technology Risk and IT Audit</li>
                                    </ul>
                                    <div class="read-more">
                                        <a class="m-btn m-btn-theme" href="javascript:void(0);" id="move_brint">Find Out
                                            more</a>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- col -->
                    </div>
                </div> <!-- tab content -->

                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="side-feature md-m-45px-t p-50px-r md-p-0px-r">
                                <div class="feature-content">
                                    <h3 class="black-color font-alt">Often times, the job comes to the prepared
                                        <!-- <span class="number">03</span> -->
                                    </h3>
                                    <p>Knowing what to say and how to deliver it would elevate your chances of getting
                                        hired ahead of other candidates. Our preparedness and readiness session is a
                                        one-to-one session where we prepare you ahead of your interviews with solid
                                        responses that helps you get jobs at both entry and senior level.</p>
                                    <ul class="check-list">
                                        <li><i class="fas fa-check"></i> Right responses for your profile and technical
                                            questions</li>
                                        <li><i class="fas fa-check"></i> 1:1 sessions that build your confidence</li>
                                        <li><i class="fas fa-check"></i> Relatable experience for answering behavioural
                                            Interview questions (STAR)</li>
                                    </ul>
                                    <div class="read-more">
                                        <a class="m-btn m-btn-theme" href="javascript:void(0);" id="move_prep">Find Out
                                            more</a>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- col -->

                        <div class="col-lg-6 text-center order-first order-lg-last">
                            <img src="static/img/pic-2.png" title="" alt="">
                        </div> <!-- col -->
                    </div>
                </div><!-- tab content -->




                <div class="tab-pane fade" id="pills-ikerin" role="tabpanel" aria-labelledby="pills-ikerin-tab">
                    <div class="row align-items-center">
                        <div class="col-lg-6 text-center">
                            <img src="static/img/feature-6.svg" title="" alt="">
                        </div> <!-- col -->

                        <div class="col-lg-6">
                            <div class="side-feature md-m-45px-t p-50px-l md-p-0px-l">
                                <div class="feature-content">
                                    <h3 class="black-color font-alt">We provide training and consulting services for
                                        corporate entities, and not for profit organisation.</h3>
                                    <p>Bridging skills gap through learning and development is important as new
                                        methodologies and tools evolves. For our corporate clients, we provide
                                        structured trainings sessions on different domains of information technology
                                        ranging from Cyber security to Technology Risk, IT Audit, Security Compliance
                                        and Cloud.</p>
                                    <p>Do not worry, we have a service that helps you bridge the gap.</p>
                                    <ul class="check-list">
                                        <li><i class="fas fa-check"></i> Corporate Learning and Development</li>
                                        <li><i class="fas fa-check"></i> Technology Consulting</li>
                                        <li><i class="fas fa-check"></i> Project Management as a Service (PM-aaS)</li>
                                        <li><i class="fas fa-check"></i> IT Managed Services</li>
                                    </ul>
                                    <div class="read-more">
                                        <a class="m-btn m-btn-theme" href="javascript:void(0);"
                                            id="move_consulting">Find Out more</a>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- col -->
                    </div>
                </div> <!-- tab content -->




            </div>
        </div> <!-- Tab style -->

    </div>

    <div class="shapes-box">
        <span data-parallax='{"x": 150, "y": -20, "rotateZ":500}'>
            <b class="green"></b>
        </span>
        <span data-parallax='{"x": 250, "y": 150, "rotateZ":500}'>
            <b class="yellow x4"></b>
        </span>
        <span data-parallax='{"x": -180, "y": 80, "rotateY":2000}'>
            <b class="blue x1"></b>
        </span>
        <span data-parallax='{"x": -20, "y": 180}'>
            <b class="pink x3"></b>
        </span>
        <span data-parallax='{"x": -40, "y": 70}'>
            <b class="theme x2"></b>
        </span>
        <span data-parallax='{"x": 250, "y": 180, "rotateZ":1500}'>
            <b class="green"></b>
        </span>
        <span data-parallax='{"x": 180, "y": 10, "rotateZ":2000}'>
            <b class="yellow x4"></b>
        </span>
        <span data-parallax='{"x": 60, "y": -100}'>
            <b class="pink x3"></b>
        </span>
        <span data-parallax='{"x": -30, "y": 150, "rotateZ":1500}'>
            <b class="theme x2"></b>
        </span>
    </div>
</section>





<section id="packages" class="section gray-bg packaging" style="background: #fff;">
    <div class="container">
        <div class="row m-45px-b sm-m-25px-b justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="section-title text-center">
                    <h3 class="dark-color font-alt">Packages</h3>
                    <p class="large-text">Our flexible packages designed just for you.</p>
                </div>
            </div> <!-- col -->
        </div>

        <form class="form-in-line">
            <div class="alert" id="message" style="display: none;"></div>
            {{ csrf_field() }}



            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Filter with package
                            name</label>
                        <input type="text" name="p_name" id="p_name" class="form-control"
                            placeholder="Enter Package Name">
                        <small style="color: #fff; font-weight: 500;"></small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Filter with category</label>
                        <select name="p_cat_id" id="p_cat_id" class="form-control">
                            <option value="">All Packages</option>
                            @foreach($category as $cat)
                            <option value="{{$cat->category_id}}">{{$cat->category_name}}</option>
                            @endforeach
                        </select>
                        <small style="color: #fff; font-weight: 500;"></small>
                    </div>
                </div>
            </div>




            <!--        <div>
    <div class="loader"></div>
      <button class="btn btn-success" type="submit" value="Add Slide">
              <i class="fa fa-plus-circle fa-lg"></i> Create
              </button>
              

</div>  -->

            <!-- </div>
 
 </div> -->

            <!-- 
<a href="javascript:void(0);" class="btn btn-primary button"><span id="total_in_cart">0</span> <i class="fa fa-shopping-cart"></i> $<span id="total_amount_in_cart">0.00</span></a> -->








        </form>


        <div class="row" id="packages_body">






        </div> <!-- row -->
    </div>
    <br />

    <center> <a href="/packages" class="m-btn m-btn-theme">View More</a> </center>
</section>







<section class="section gray-bg-after" id="facts">
    <div class="container">
        <div class="row m-45px-b sm-m-25px-b justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="section-title text-center">
                    <h3 class="dark-color font-alt">No stories, just facts</h3>
                    <p class="large-text">We have worked with people across disciplines, providing services that helps
                        change their stories and careers</p>
                </div>
            </div> <!-- col -->
        </div>

        <div class="row counter overflow-hidden no-gutters">
            <div class="col-6 col-md-6 col-lg-3 m-15px-tb">
                <div class="counter-col">
                    <div class="counter-data">
                        <div class="count theme-color" data-to="150" data-speed="150">150+</div>
                        <h6>Excited Clients</h6>
                    </div>
                </div> <!-- count col -->
            </div> <!-- col -->

            <div class="col-6 col-md-6 col-lg-3 m-15px-tb">
                <div class="counter-col">
                    <div class="counter-data">
                        <div class="count theme-color" data-to="250" data-speed="250">250+</div>
                        <h6>Projects Completed</h6>
                    </div>
                </div> <!-- count col -->
            </div> <!-- col -->

            <div class="col-6 col-md-6 col-lg-3 m-15px-tb">
                <div class="counter-col">
                    <div class="counter-data">
                        <div class="count theme-color" data-to="15" data-speed="15">15+</div>
                        <h6>Experts</h6>
                    </div>
                </div> <!-- count col -->
            </div> <!-- col -->

            <div class="col-6 col-md-6 col-lg-3 m-15px-tb">
                <div class="counter-col">
                    <div class="counter-data">
                        <div class="count theme-color" data-to="100" data-speed="100">100+</div>
                        <h6>Career Switch</h6>
                    </div>
                </div> <!-- count col -->
            </div> <!-- col -->

        </div> <!-- row -->

    </div>
</section>














<section class="section bg-no-repeat bg-center" style="background-image: url(static/img/testmonial-back.png);">
    <div class="container">
        <div class="row m-45px-b sm-m-25px-b justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="section-title text-center">
                    <h3 class="dark-color font-alt">What people say about us</h3>
                    <p class="large-text">We value feedback from our esteemed clients regarding the services we provided
                        to them and our we delivered on our engagements.</p>
                </div>
            </div> <!-- col -->
        </div>

        <div class="row">
            @foreach($testimonys as $tes)

            <div class="col-md-4 m-15px-tb">
                <div class="testimonial-01">
                    <div class="user-info d-flex align-items-left">

                        <div class="name">
                            <span class="dark-color">{{$tes->name}}</span>
                            <label>{{$tes->role}}, <i class="theme-color">{{$tes->country}}</i> </label>
                        </div>
                    </div>
                    <div class="testimonial-content">
                        <p>{!! substr($tes->comment, 0, 60) !!}"..... <a href="javascript:void(0);" id="testimony"
                                data-title="{{$tes->name}}" data-text="{!! $tes->comment !!}"
                                style="color: lightgreen;">read more</a></p>
                    </div>
                </div>
            </div>

            @endforeach

            <!--           <div class="col-md-3 m-15px-tb">
            <div class="testimonial-01">
                <div class="user-info d-flex align-items-center">

                  <div class="name">
                    <span class="dark-color">Tolu O.</span>
                    <label>IT Service Management Specialist,<i class="theme-color">UK</i> </label>
                  </div>
                </div>
                <div class="testimonial-content">
                    <p>I had the mindset of working in the care sector as a caregiver with my dependent visa. Coming in contact with Sak from Swift Profile changed my orientation and perspective in the UK. I now have a profile that all recruiters want with an offer from £300 p/d.</p>
                </div>
            </div>
          </div>

                <div class="col-md-3 m-15px-tb">
            <div class="testimonial-01">
                <div class="user-info d-flex align-items-center">
              
                  <div class="name">
                    <span class="dark-color">Mescell. T,</span>
                    <label>Senior Corporate Accountant <i class="theme-color">UK</i> </label>
                  </div>
                </div>
                <div class="testimonial-content">
                    <p>Mine was not a tech related event, but I was happy with the CV and Interview prep service from Swift Profile. The SP team structured my CV and assisted with responses to my profile interview question. They are tested and trusted.</p>
                </div>
            </div>
          </div>

          <div class="col-md-3 m-15px-tb">
            <div class="testimonial-01">
                <div class="user-info d-flex align-items-center">
    
                  <div class="name">
                    <span class="dark-color">Josh. C,</span>
                    <label>Security Analyst & Penetration Tester, <i class="theme-color">Dublin</i> </label>
                  </div>
                </div>
                <div class="testimonial-content">
                    <p>Swift profile is No.1 when it comes to mentoring. From college, I had my eyes on becoming a carer or plumbing engineer. Today, I have two security certification in addition to being gainfully employed at a leading Security consulting firm in Dublin.</p>
                </div>
            </div>
          </div> -->

        </div>
    </div>
</section>









<section class="section gray-bg" id="contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 md-p-30px-b">
                <div class="box-shadow white-bg p-30px h-100">
                    <h4 class="dark-color font-alt m-20px-b">Consultation is #FREE</h4>
                    <p>Get a professional help today</p>
                    <p><strong class="dark-color">Address</strong><br />UK, Ireland, Germany, Canada, and US</p>
                    <p><strong class="dark-color">Email</strong><br />support@swiftprofile.com</p>
                    <p><strong class="dark-color">Phone</strong><br />+44 73 7723 2501 , +353 851 457 958</p>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="contact-form white-bg p-30px box-shadow">
                    <h4 class="dark-color font-alt m-20px-b">Say Something</h4>
                    <div class="alert alert-success" id="alert_success" style="display: none;"></div>
                    <div class="alert alert-danger" id="alert_danger" style="display: none;"></div>
                    <form id="upload_testimony" method="POST" enctype="multipart/form-data">
                        {{ csrf_field() }}

                        <div class="form-group">
                            <input id="name" name="name" type="text" placeholder="Name" class="form-xl form-control"
                                required="">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input id="email" type="email" placeholder="Email" name="email"
                                        class="form-xl form-control" required="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input id="phone_no" type="text" placeholder="Phone Number" name="phone_no"
                                        class="form-xl form-control" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <textarea id="msg" placeholder="Your Comment" name="msg"
                                        class="form-xl form-control" required=""></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="g-recaptcha" data-sitekey="6LeqoVoeAAAAABjeBBhiuUwF6J7TgnxXOGV9XkHJ"></div>
                            </div>
                            <div class="col-md-12">
                                <div class="send">
                                    <button class="m-btn m-btn-t-theme" type="submit" name="send" id="sendBtn">Get in
                                        touch</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!--          <div class="col-12 m-30px-t">
            <div class="contact-map box-shadow p-20px white-bg">
                <div class="embed-responsive embed-responsive-21by9">
                    <iframe class="embed-responsive-item" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3151.840107317064!2d144.955925!3d-37.817214!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xb6899234e561db11!2sEnvato!5e0!3m2!1sen!2sin!4v1520156366883" allowfullscreen=""></iframe>
                </div>
              </div>
          </div> -->
        </div>
    </div>
</section>
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script type="text/javascript">
$(document).ready(function() {

    locationChanger();

    function addCommas(nStr) {

        nStr += '';
        x = nStr.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + ',' + '$2');
        }
        return x1 + x2;
    }


    $('body').delegate('#testimony', 'click', function() {

        var title = $(this).data('title');
        var text = $(this).data('text');

        $('#title_name').html(title);
        $('#text_name').html(text);

        $('#IndexModal').show();


    });

    $('#close_up_index').click(function() {

        $('#IndexModal').hide();

    });

    $('#close_up_login').click(function() {

        $('#LoginModal').hide();

    });

    $('#close_up_register').click(function() {

        $('#RegisterModal').hide();

    });

    var _tokens = $('input[name=_token]').val();



    Calculate();

    function Calculate() {


        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.Calculate')}}",
            method: "POST",
            data: {
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#total_amount_in_cart').empty();
                $('#total_in_cart').empty();

                $('#total_amount_in_cart').html(data.symbol + '' + data.total_amount);
                $('#total_in_cart').html(data.total_num);

            }

        })

    }

    var code = $('#code').val();
    var rate = $('#rate').val();
    var symbol = $('#symbol').val();


    fetchPackages();

    function fetchPackages(p_name = "", p_cat_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.fetchPackages')}}",
            method: "POST",
            data: {
                p_name: p_name,
                p_cat_id: p_cat_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#packages_body').empty();

                if (data == '') {

                    var packages_body = '<center><h5>NO RECORD FOUND</h5></center>';
                    $('#packages_body').html(packages_body);

                } else {


                    $.each(data, function(i, value) {


                        if (value.usercart == '') {

                            var cart =
                                '<a href="javascript:void(0);" class="btn btn-success" id="add_to_cart" data-id="' +
                                value.package_id +
                                '">Add <i class="fa fa-shopping-cart"></i></a> ';
                            var cart_status = 0;
                        } else {

                            var cart =
                                '<a href="javascript:void(0);" class="btn btn-danger" id="remove_from_cart" data-id="' +
                                value.package_id +
                                '">Remove <i class="fa fa-shopping-cart"></i></a> ';
                            var cart_status = 1;
                        }

                        var price_1 = rate * value.p_price;
                        var price = Math.ceil(price_1);

                        if (value.p_old_price == '') {
                            older = '';
                        } else {
                            var old_price_1 = rate * value.p_old_price;
                            var old_price = Math.ceil(old_price_1);
                            older = '<span>/<s>' + symbol + '' + addCommas(old_price) +
                                '</s></span>';

                        }

                        if (value.p_cat_id == 1) {
                            var view = '<a href="/package/' + value.p_name +
                                '" class="btn btn-primary">View</a>';
                        } else {
                            var view =
                                '<a href="javascript:void(0);" class="btn btn-primary" id="view_package" data-text="' +
                                value.p_desc + '" data-title="' + value.p_name +
                                '">View</a>';
                        }


                        var packages_body =
                            '<div class="col-lg-3 col-md-6 m-15px-tb"><div class="price-table"><div class="icon" style="background: #fff;"><img src="' +
                            value.p_icon +
                            '" title="" alt=""></div><div class="pt-head"><h6 class="dark-color">' +
                            value.p_name + '</h6><div class="pt-price theme-color">' +
                            symbol + '' + addCommas(price) + '' + older +
                            '</div></div><div class="pt-body"><ul><li> ' + value
                            .category_name + ' </li></ul></div><div class="pt-btn">' +
                            cart + '' + view + '</div></div></div>';

                        $('#packages_body').append(packages_body);

                    });
                }



            }

        })


    }




    $('body').delegate('#view_package', 'click', function() {

        var title = $(this).data('title');
        var text = $(this).data('text');

        $('#title_name').html(title);
        $('#text_name').html(text);

        $('#IndexModal').show();


    });




    $("#p_cat_id").keyup(function() {
        var p_cat_id = $(this).val();
        var p_name = $('#p_name').val();

        fetchPackages(p_name, p_cat_id);

    });



    $("#p_cat_id").bind("change keyup", function(event) {
        var p_cat_id = $(this).val();

        var p_name = $('#p_name').val();

        fetchPackages(p_name, p_cat_id);

    });




    $("#p_name").keyup(function() {
        var p_name = $(this).val();

        var p_cat_id = $('#p_cat_id').val();

        fetchPackages(p_name, p_cat_id);

    });



    $("#p_name").bind("change keyup", function(event) {
        var p_name = $(this).val();

        var p_cat_id = $('#p_cat_id').val();

        fetchPackages(p_name, p_cat_id);

    });










    ///////////////////////////////////////////Cart Area///////////////////////////////////////////////////////////////


    $('body').delegate('#add_to_cart', 'click', function() {

        var p_name = $('#p_name').val();
        var p_cat_id = $('#p_cat_id').val();

        var id = $(this).data('id');

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.addTocart')}}",
            method: "POST",
            data: {
                id: id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                if (data == 1) {
                    swal("Success!", "Added Successfully", "success");

                    fetchPackages(p_name, p_cat_id);
                    locationChanger();
                    Calculate();
                } else if (data == 2) {

                    locationChanger();
                    $('#LoginModal').show();

                } else {

                    swal("Error!", data, "error");
                }

            }

        })


    });
















    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }




    $('#login_cart').click(function(event) {

        event.preventDefault();

        var p_name = $('#p_name').val();
        var p_cat_id = $('#p_cat_id').val();

        var login_email = $('#login_email').val();
        var login_password = $('#login_password').val();

        if (login_email == '') {

            swal("Error!", "Enter Email Address", "error");
        } else if (validateEmail(login_email) == false) {

            swal("Error!", "Enter Valid Email Address", "error");
        } else if (login_password == '') {

            swal("Error!", "Enter Your Password", "error");

        } else {


            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('main.logMeIn')}}",
                method: "POST",
                data: {
                    login_email: login_email,
                    login_password: login_password,
                    _tokens: _tokens
                },
                success: function(data) {

                    //console.log(data);

                    if (data == 1) {

                        swal("Success!",
                            "Logged in successfully, you can now add to your cart.",
                            "success");
                        $('#login_email').val('');
                        $('#login_password').val('');
                        $('#LoginModal').hide();
                        locationChanger();
                        fetchPackages(p_name, p_cat_id);
                        Calculate();

                    } else {

                        swal("Error!", data, "error");
                    }

                }

            })


        }



    });






    $('#open_register_cart').click(function() {

        $('#LoginModal').hide();
        $('#RegisterModal').show();

    });


    $('#open_login_cart').click(function() {

        $('#LoginModal').show();
        $('#RegisterModal').hide();

    });






    $('#register_cart').click(function(event) {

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
        // var s_key = '6Le0p1oeAAAAALS7C2GS9LVIMjK09Rr-GBDKI00W';
        // var res = $('#g-recaptcha-response').val();

        if (register_name == '') {
            swal("Error!", "Enter Your Full Name", "error");
        } else if (register_email == '') {

            swal("Error!", "Enter Email Address", "error");
        } else if (validateEmail(register_email) == false) {

            swal("Error!", "Enter Valid Email Address", "error");
        } else if (register_phone_no == '') {

            swal("Error!", "Enter Your Phone Number", "error");
        } else if (register_country_name == '') {

            swal("Error!", "Select Your Country", "error");
        } else if (register_password == '') {

            swal("Error!", "Enter Password", "error");

        } else if (register_password_again == '') {

            swal("Error!", "Enter Password Again", "error");

        } else if (register_password_again != register_password) {

            swal("Error!", "Password Not Match!!!", "error");

        } else {



            swal({
                title: "Are you sure?",
                text: "",
                icon: "warning",
                buttons: [
                    'No, cancel it!',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function(isConfirm) {
                if (isConfirm) {


                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{route('main.RegisterMe')}}",
                        method: "POST",
                        data: {
                            referred_by: referred_by,
                            register_name: register_name,
                            register_email: register_email,
                            register_phone_no: register_phone_no,
                            register_country_name: register_country_name,
                            register_password: register_password,
                            register_password_again: register_password_again,
                            _tokens: _tokens
                        },
                        success: function(data) {

                            console.log(data);

                            if (data == 1) {

                                swal("Success!",
                                    "Registered in successfully, you can now add to your cart.",
                                    "success");

                                $('#register_name').val('');
                                $('#register_phone_no').val('');
                                $('#register_email').val('');
                                $('#register_password').val('');
                                $('#register_country_name').val('');
                                $('#register_password_again').val('');
                                $('#referred_by').val('');
                                $('#RegisterModal').hide();
                                fetchPackages(p_name, p_cat_id);
                                locationChanger();
                                Calculate();

                            } else {

                                swal("Error!", data, "error");
                            }

                        }

                    })



                } else {
                    swal("Cancelled", "No data was sent to database", "info");
                }
            })



        }



    });



    $('body').delegate('#remove_from_cart', 'click', function(event) {

        event.preventDefault();

        var id = $(this).data('id');
        var p_name = $('#p_name').val();
        var p_cat_id = $('#p_cat_id').val();


        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.removeFromcart')}}",
            method: "POST",
            data: {
                id: id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                if (data == 1) {
                    swal("Success!", "Removed Successfully", "success");

                    fetchPackages(p_name, p_cat_id);
                    Calculate();
                } else {
                    swal("Opps!", data, "error");

                }

            }

        })



    });











    $("#move_resume").click(function() {
        $('html,body').animate({
                scrollTop: $(".packaging").offset().top
            },
            'slow');

        $('#p_cat_id').val(2);
        fetchPackages("", 2);
    });



    $("#move_brint").click(function() {
        $('html,body').animate({
                scrollTop: $(".packaging").offset().top
            },
            'slow');

        $('#p_cat_id').val(1);
        fetchPackages("", 1);
    });





    $("#move_prep").click(function() {
        $('html,body').animate({
                scrollTop: $(".packaging").offset().top
            },
            'slow');

        $('#p_cat_id').val(3);
        fetchPackages("", 3);
    });





    $("#move_consulting").click(function() {
        $('html,body').animate({
                scrollTop: $(".packaging").offset().top
            },
            'slow');

        $('#p_cat_id').val(4);
        fetchPackages("", 4);
    });






    function locationChanger() {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.locationChanger')}}",
            method: "POST",
            data: {
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

            }

        })

    }














});
</script>














@include('MainInc.login')
@include('MainInc.testify')
@include('MainInc.register')
@endsection