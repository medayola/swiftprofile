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
              <h1 class="dark-color font-alt">Ultimate platform to build a profile and a career for #Tech jobs in the UK, Ireland and Germany.</h1>
              <p>
                At SwiftProfile, we will help you simulated learning, mentoring and a strong profile with or without previous background in Tech.
              </p>
              <div class="btn-bar">
                <a class="m-btn m-btn-theme" href="#">Learn More</a>
                <a class="m-btn m-btn-t-theme" href="#">Free Consultation</a>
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
              <h2 class="dark-color font-alt"><u>About Us</u></p>
              <p>There are over 2million Tech jobs in the UK, Ireland and Germany that are yet to be filled. Getting into these jobs requires a strong skillset, resume, mentoring and profile that matches the job responsibilities.</p>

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
              <h3 class="black-color font-alt">We have amazing services and flexible packages that suits your need</h3>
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
                        <h2 class="black-color font-alt">Digital CV/ Resume that presents you just the right way<!-- <span class="number">01</span> --> </h2>
                        <p>It is often said that your resume says a lot about you. It has the ability to project your personality and skillset ahead of being considered for an opportunity or interview. With our SP Digital Resume service, it will:</p>
                        <ul class="check-list">
                          <li><i class="fas fa-check"></i> Sets you up with the right opportunities</li>
                          <li><i class="fas fa-check"></i> Project your technical and soft skill appropriate</li>
                          <li><i class="fas fa-check"></i>Be structured to present your personality in the right way</li>
                        </ul>
                        <div class="read-more">
                          <a class="m-btn m-btn-theme" href="#">Finde Out more</a>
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
                        <h2 class="black-color font-alt">Break into the Tech Space with or without prior knowledge in Computing or Tech.<!-- <span class="number">02</span> --> </h2>
                        <p>Not all Tech jobs requires coding!!! Our break into tech (BrinT) service is tailored to empower you with simulated experience that would help you get the right job that pays well than any other sector in UK, Ireland, Canada, US and Germany. 
</p>
                        <ul class="check-list">
                          <li><i class="fas fa-check"></i> Project Management and Business Analysis</li>
                          <li><i class="fas fa-check"></i>  IT Service Management Specialist</li>
                          <li><i class="fas fa-check"></i> Information and Cyber Security</li>
                          <li><i class="fas fa-check"></i> Technology Risk and IT Audit</li>
                        </ul>
                        <div class="read-more">
                          <a class="m-btn m-btn-theme" href="#">Finde Out more</a>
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
                        <h2 class="black-color font-alt">Often times, the Job comes to the prepared<!-- <span class="number">03</span> --> </h2>
                        <p>Knowing what to say and how to deliver it would elevate your chances of getting hired ahead of other candidates. Our preparedness and readiness session is a one-to-one session where we prepare you ahead of your interviews with solid responses that helps you get jobs at both entry and senior level.</p>
                        <ul class="check-list">
                          <li><i class="fas fa-check"></i>  Right responses for your profile and technical questions</li>
                          <li><i class="fas fa-check"></i> 1:1 sessions that build your confidence</li>
                          <li><i class="fas fa-check"></i> Relatable experience for answering behavioural Interview questions (STAR)</li>
                        </ul>
                        <div class="read-more">
                          <a class="m-btn m-btn-theme" href="#">Finde Out more</a>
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
                        <h2 class="black-color font-alt">Amazing Practical Features Included<span class="number">02</span> </h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                        tempor incididunt ut labore et dolore magna aliqua.</p>
                        <ul class="check-list">
                          <li><i class="fas fa-check"></i> A channel for every conversation</li>
                          <li><i class="fas fa-check"></i> Search turns conversations into common</li>
                          <li><i class="fas fa-check"></i> Work faster with your tools in one place</li>
                        </ul>
                        <div class="read-more">
                          <a class="m-btn m-btn-theme" href="#">Finde Out more</a>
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
















@endsection