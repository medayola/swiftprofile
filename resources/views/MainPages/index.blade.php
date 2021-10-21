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
              <h1 class="dark-color font-alt">Ultimate platform to build strong profile for #Tech jobs in the UK, Ireland and Germany.</h1>
              <p>
                At SwiftProfile, we will help you simulated learning, mentoring and a strong profile with or without previous background in Tech.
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





<section class="section" id="about">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="video-box box-shadow">
              <img src="static/img/video-bg.png" title="" alt="">
              <a href="https://www.youtube.com/watch?v=RPVS8uH6UOU" class="icon popup-youtube"><i class="fas fa-play"></i></a>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="side-feature md-p-45px-t lg-p-0px-l p-50px-l">
              <h2 class="dark-color font-alt">About Us</p>
              <p>There are over 2 million Tech jobs in the UK, Ireland and Germany that are yet to be filled. Getting into these jobs requires a strong skillset, resume, mentoring and profile that matches the job responsibilities.</p>

            <p>At Swift Profile, we will enhance you as a person to be qualified enough to apply to these role.</p>
            <p>Do not mistake us for Certification or Structured Learning Institute, We do it differently!! Our approach is to collaborate with you and get you into the Job.</p>
            <p>We focus on the experience that gets you the job, not the experience that leaves you with just the theoretical knowledge.</p>

              <div class="read-more">
                <a href="#feature" class="m-btn m-btn-theme" >Explore our Services</a>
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
              <p class="large-text">Collaborating with you to build a digital CV, strong profile and sizeable portfolio that is relevant in the UK, Ireland, and Germany.</p>
            </div>
          </div> <!-- col -->
        </div> <!-- row -->

        <div class="tab-style-2 p-35px-t">
            <ul class="nav nav-fill" id="pills-tab" role="tablist">
              <li class="nav-item">
                <a class="nav-link theme-after active" id="pills-Features-tab" data-toggle="pill" href="#pills-Features" role="tab" aria-controls="pills-Features" aria-selected="false">
                  <div class="icon"><i class="ti-pencil-alt"></i></div>
                  <span>CV/ Resume</span>
                </a>
              </li>

              <li class="nav-item">
                <a class="nav-link theme-after" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">
                  <div class="icon"><i class="ti-check-box"></i></div>
                  <span>Break into Tech (BrinT)</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link theme-after" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">
                  <div class="icon"><i class="ti-rocket"></i></div>
                  <span>Interview Prep</span>
                </a>
              </li>

                   <li class="nav-item">
                <a class="nav-link theme-after" id="pills-ikerin-tab" data-toggle="pill" href="#pills-ikerin" role="tab" aria-controls="pills-ikerin" aria-selected="false">
                  <div class="icon"><i class="ti-folder"></i></div>
                  <span>Referencing</span>
                </a>
              </li>


            </ul>

            <div class="tab-content" id="pills-tabContent">
              <div class="tab-pane fade show active" id="pills-Features" role="tabpanel" aria-labelledby="pills-Features-tab">
                <div class="row align-items-center">
                  <div class="col-lg-6">
                    <div class="side-feature md-m-45px-t p-50px-r md-p-0px-r">
                      <div class="feature-content">
                        <h3 class="black-color font-alt">Our digital CV/ Resume that presents you just the right way<!-- <span class="number">01</span> --> </h3>
                        <p>It is often said that your resume says a lot about you. It has the ability to project your personality and skillset ahead of being considered for an opportunity or interview. With our SP Digital Resume service, it will:</p>
                        <ul class="check-list">
                          <li><i class="fas fa-check"></i> Sets you up with the right opportunities</li>
                          <li><i class="fas fa-check"></i> Project your technical and soft skill appropriate</li>
                          <li><i class="fas fa-check"></i>Be structured to present your personality in the right way</li>
                        </ul>
                        <div class="read-more">
                          <a class="m-btn m-btn-theme" href="#">Find Out more</a>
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
                    <img src="static/img/feature-6.svg" title="" alt="">
                  </div> <!-- col -->

                  <div class="col-lg-6">
                    <div class="side-feature md-m-45px-t p-50px-l md-p-0px-l">
                      <div class="feature-content">
                        <h3 class="black-color font-alt">Break into the Tech space with or without prior knowledge in Tech.<!-- <span class="number">02</span> --> </h3>
                        <p>Not all Tech jobs requires coding!!! Our break into tech (BrinT) service is tailored to empower you with simulated experience that would help you get the right job that pays well than any other sector in UK, Ireland, Canada, US and Germany. 
</p>
                        <ul class="check-list">
                          <li><i class="fas fa-check"></i> Project Management and Business Analysis</li>
                          <li><i class="fas fa-check"></i> IT Service Management Specialist</li>
                          <li><i class="fas fa-check"></i> Information and Cyber Security</li>
                          <li><i class="fas fa-check"></i> Software Testing and Quality Assurance</li>
                          <li><i class="fas fa-check"></i> Technology Risk and IT Audit</li>
                        </ul>
                        <div class="read-more">
                          <a class="m-btn m-btn-theme" href="#">Find Out more</a>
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
                        <h3 class="black-color font-alt">Often times, the job comes to the prepared<!-- <span class="number">03</span> --> </h3>
                        <p>Knowing what to say and how to deliver it would elevate your chances of getting hired ahead of other candidates. Our preparedness and readiness session is a one-to-one session where we prepare you ahead of your interviews with solid responses that helps you get jobs at both entry and senior level.</p>
                        <ul class="check-list">
                          <li><i class="fas fa-check"></i>  Right responses for your profile and technical questions</li>
                          <li><i class="fas fa-check"></i> 1:1 sessions that build your confidence</li>
                          <li><i class="fas fa-check"></i> Relatable experience for answering behavioural Interview questions (STAR)</li>
                        </ul>
                        <div class="read-more">
                          <a class="m-btn m-btn-theme" href="#">Find Out more</a>
                        </div>
                      </div>
                    </div>
                  </div> <!-- col -->

                  <div class="col-lg-6 text-center order-first order-lg-last">
                    <img src="static/img/feature-5.svg" title="" alt="">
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
                        <h3 class="black-color font-alt">We will attest to your knowledge and prior experience.<!-- <span class="number">02</span> --> </h3>
                        <p>For our clients without prior experience in Tech, it may be challenging to prove that you have worked in a particular role of choice before, limiting your chances of getting hired.</p>
                        <p>Do not worry, we have a service that helps you bridge that gap.</p>
                        <ul class="check-list">
                          <li><i class="fas fa-check"></i> Experience attestation </li>
                          <li><i class="fas fa-check"></i> Role related prior experience and knowledge</li>
                      <!--     <li><i class="fas fa-check"></i> Work faster with your tools in one place</li> -->
                        </ul>
                        <div class="read-more">
                          <a class="m-btn m-btn-theme" href="#">Find Out more</a>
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











<section class="section gray-bg-after" id="facts">
      <div class="container">
        <div class="row m-45px-b sm-m-25px-b justify-content-center">
          <div class="col-md-10 col-lg-8">
            <div class="section-title text-center">
              <h3 class="dark-color font-alt">No stories, just facts</h3>
              <p class="large-text">We have worked with people across disciplines, providing services that helps change their stories and careers</p>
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
                <div class="count theme-color" data-to="210" data-speed="210">210+</div>
                <h6>Projects Completed</h6>
              </div>
            </div> <!-- count col -->
          </div> <!-- col -->

          <div class="col-6 col-md-6 col-lg-3 m-15px-tb">
            <div class="counter-col">
              <div class="counter-data">
                <div class="count theme-color" data-to="25" data-speed="25">25+</div>
                <h6>Experts</h6>
              </div>
            </div> <!-- count col -->
          </div> <!-- col -->

          <div class="col-6 col-md-6 col-lg-3 m-15px-tb">
            <div class="counter-col">
              <div class="counter-data">
                <div class="count theme-color" data-to="120" data-speed="120">270+</div>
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
                <p class="large-text">We value feedback from our esteemed clients regarding the services we provided to them and our we delivered on our engagements.</p>
              </div>
            </div> <!-- col -->
        </div>

        <div class="row">
          <div class="col-md-3 m-15px-tb">
            <div class="testimonial-01">
                <div class="user-info d-flex align-items-left">
                  <!-- <div class="avtar"><img src="static/img/round1.jpg" title="" alt=""></div> -->
                  <div class="name">
                    <span class="dark-color">Abi. A,</span>
                    <label>Project & Change Manager, <i class="theme-color">UK</i> </label>
                  </div>
                </div>
                <div class="testimonial-content">
                    <p>I switched from being a pharmacist to Tech with the help of SwiftProfile full career package. It was a major switch and I am truly happy for the services and mentoring that I received from the SP team.</p>
                </div>
              </div>
          </div>
          <div class="col-md-3 m-15px-tb">
            <div class="testimonial-01">
                <div class="user-info d-flex align-items-center">
                 <!--  <div class="avtar"><img src="static/img/round1.jpg" title="" alt=""></div> -->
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
                 <!--  <div class="avtar"><img src="static/img/round1.jpg" title="" alt=""></div> -->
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
           <!--        <div class="avtar"><img src="static/img/round1.jpg" title="" alt=""></div> -->
                  <div class="name">
                    <span class="dark-color">Josh. C,</span>
                    <label>Security Analyst & Penetration Tester, <i class="theme-color">Dublin</i> </label>
                  </div>
                </div>
                <div class="testimonial-content">
                    <p>Swift profile is No.1 when it comes to mentoring. From college, I had my eyes on becoming a carer or plumbing engineer. Today, I have two security certification in addition to being gainfully employed at a leading Security consulting firm in Dublin.</p>
                </div>
            </div>
          </div>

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
              <p><strong class="dark-color">Address</strong><br/>UK, Ireland, Germany, Canada, and US</p>
              <p><strong class="dark-color">Email</strong><br/>hello@swiftprofile.com</p>
              <p><strong class="dark-color">Phone</strong><br/>+44 73 7723 2501 , +353 85 145 8174</p>
            </div>
          </div>
          <div class="col-lg-8">
            <div class="contact-form white-bg p-30px box-shadow">               
              <h4 class="dark-color font-alt m-20px-b">Say Something</h4>
              <div class="alert alert-success" id="alert_success" style="display: none;"></div>
              <div class="alert alert-danger" id="alert_danger" style="display: none;"></div>
                <form>
                  {{ csrf_field() }}

                    <div class="form-group">
                        <input id="name" name="name" type="text" placeholder="Name" class="form-xl form-control" required="">
                      </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <input id="email" type="email" placeholder="Email" name="email" class="form-xl form-control" required="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <input id="phone_no" type="text" placeholder="Phone Number" name="phone_no" class="form-xl form-control" required="">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <textarea id="msg" placeholder="Your Comment" name="msg" class="form-xl form-control" required=""></textarea>
                      </div>
                    </div>
                    <div class="col-md-12">
                        <div class="send">
                           <button class="m-btn m-btn-t-theme" type="submit" name="send" id="sendBtn">Get in touch</button>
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

















@endsection