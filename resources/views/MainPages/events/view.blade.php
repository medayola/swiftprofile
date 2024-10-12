@extends('MainLayouts.app')
@section('content')




<!-- Start Page Title Area -->
<div class="page-title-area">
    <div class="container">
        <div class="page-title-content">
            <h2>{{$event->headings}}</h2>
            <ul>
                <li><a href="/">Home</a></li>
                <li>Event: {{$event->title}}</li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Title Area -->




<!-- Start Blog Details Area -->
<section class="blog-details-area ptb-110">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="blog-details">
                    <div class="article-image">
                        <img src="{{$event->image}}" alt="image">
                    </div>

                    <div class="article-content">
                        <div class="entry-meta">
                            <ul>
                                <li><i class="fa fa-location"></i><a
                                        href="javascript::void(0);">{{$event->location}}</a></li>

                                <li><i class="far fa-calendar-alt"></i>
                                    {{date('d M Y', strtotime($event->date))}}
                                </li>

                                <li><i class="fas fa-tags"></i> <a href="javascript::void(0);">Tech</a></li>

                                <li><i class="far fa-clock"></i> {{date('H:i A', strtotime($event->time))}}</li>

                                <li><i class="fa fa-clock"></i> <span>{{$event->duration}}</span></li>

                                @if($event->date >= date('Y-m-d')) <li><i class="fa fa-users"></i> <a
                                        href="#Registration">Register</a></li>
                                @endif
                                <li><i class="fas fa-eye"></i> {{$get_views}} Views</li>

                                @if($event->date <= date('Y-m-d')) <li><i class="far fa-comment-dots"></i> <a
                                        href="#CommentSection"><span id="total_comment_count_1"> {{$get_comments}}
                                            @if($get_comments > 1)
                                            Comments
                                            @else Comment
                                            @endif </span> </a></li>

                                    @endif
                            </ul>
                        </div>

                        <p>
                            {!! $event->desc !!}
                        </p>


                        <!-- 
                        <blockquote class="wp-block-quote">
                            <p>It is a long established fact that a reader will be distracted by the readable content of
                                a page when looking at its layout.</p>

                            <cite>Tom Cruise</cite>
                        </blockquote> -->


                    </div>




                    @if($speakers->count() != 0)
                    <!-- Start Team Area -->
                    <section class="team-area bg-fafafa ptb-110 pb-0">
                        <div class="container">
                            <div class="section-title">
                                <h2>Speakers</h2>
                            </div>

                            <div class="row">

                                @foreach($speakers as $speaker)

                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="single-team-box">
                                        <div class="image">
                                            <img src="{{$speaker->image}}" alt="Swiftprofile Speakers">

                                            <div class="social">
                                                @if($speaker->linkedin != '')
                                                <a href="{{$speaker->linkedin}}" target="_blank"><i
                                                        class="fab fa-linkedin"></i></a>
                                                @endif

                                                @if($speaker->twitter != '')
                                                <a href="{{$speaker->twitter}}" target="_blank"><i
                                                        class="fab fa-twitter"></i></a>
                                                @endif

                                                @if($speaker->instagram != '')
                                                <a href="{{$speaker->instagram}}" target="_blank"><i
                                                        class="fab fa-instagram"></i></a>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="content">
                                            <h3>{{$speaker->name}}</h3>
                                            <span>{{$speaker->position}}, {{$speaker->company}}</span>
                                        </div>
                                    </div>
                                </div>

                                @endforeach



                            </div>
                        </div>
                    </section>
                    <!-- End Team Area -->
                    @endif




                    <div class="article-footer">
                        <div class="article-tags">
                            <span><i class="fas fa-bookmark"></i></span>

                            {{$event->tags}}
                        </div>

                        <div class="article-share">
                            <ul class="social">
                                <li><a href="{{$shareLink['facebook']}}" target="_blank"><i
                                            class="fab fa-facebook-f"></i></a></li>
                                <li><a href="{{$shareLink['twitter']}}" target="_blank"><i
                                            class="fab fa-twitter"></i></a></li>
                                <li><a href="{{$shareLink['linkedin']}}" target="_blank"><i
                                            class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="{{$shareLink['whatsapp']}}" target="_blank"><i
                                            class="fab fa-whatsapp"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>


                <!-- Start Contact Area -->
                <section class="contact-area ptb-110" id="Registration">
                    <div class="container">
                        <div class="section-title">

                            <h2>Register</h2>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-lg-12 col-md-12">
                                <div class="billing-details">
                                    <form id="">
                                        <div class="alert" id="message" style="display: none;"></div>
                                        {{ csrf_field() }}
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12">
                                                <div class="form-group">
                                                    <input type="text" name="register_name" id="register_name"
                                                        class="form-control" required
                                                        data-error="Please enter your name" placeholder="Name">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>

                                            <input type="hidden" id="register_event_id" name="register_event_id"
                                                class="" value="{{$event->id}}" />

                                            <div class="col-lg-6 col-md-12">
                                                <div class="form-group">
                                                    <input type="email" name="register_email" id="register_email"
                                                        class="form-control" required
                                                        data-error="Please enter your email" placeholder="Email">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-md-12">
                                                <div class="form-group">
                                                    <input type="text" name="register_phone_number"
                                                        id="register_phone_number" required
                                                        data-error="Please enter your number" class="form-control"
                                                        placeholder="Phone">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-md-12" style="display:none;">
                                                <div class="form-group">
                                                    <input type="text" name="register_school" id="register_school"
                                                        class="form-control" required
                                                        data-error="Please enter your school name" placeholder="School">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>


                                            <div class="col-lg-12 col-md-12">
                                                <div class="form-group">
                                        

                                                       <input type="text" name="register_country" id="register_country"
                                                        class="form-control" required
                                                        data-error="Location" placeholder="Location">

                                                  
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>

                                            <div class="col-lg-12 col-md-12" id="E">
                                                <div class="form-group">
                                                    <div class="select-box">
                                                        <select name="tech_experience" id="tech_experience"
                                                            class="form-control" data-error=""
                                                            required >
                                                            <option value="">Do you have any tech experience</option>
                                                         <option value="Yes">Yes</option>
                                                         <option value="No">No</option>
                                                        </select>



                                                    </div>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>


                                            <div class="col-lg-12 col-md-12" id="F">
                                                <div class="form-group">
                                                    <div class="select-box">
                                                        <label>Would you like SwiftProfile to take you through your Break into Tech journey?</label>
                                                        <select name="take_through" id="take_through"
                                                            class="form-control" data-error=""
                                                            required >
                                                            <option value="">Select</option>
                                                         <option value="Yes">Yes</option>
                                                         <option value="No">No</option>
                                                        </select>



                                                    </div>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>



                                             <div class="col-lg-12 col-md-12" id="G">
                                                <div class="form-group">
                                                    <div class="select-box">
                                                        <label>Which of the Break into Tech training are you interested in ?</label>
                                                        <select name="brint_interest" id="brint_interest"
                                                            class="form-control" data-error=""
                                                            >
                                                            <option value="">Select</option>
                                                         <option value="IT Project Management and Business Analysis">IT Project Management and Business Analysis</option>
                                                         <option value="Data Analysis and Business Intelligence">Data Analysis and Business Intelligence</option>
                                                          <option value="IT Support and Service Management">IT Support and Service Management</option>
                                                           <option value="Information and Cybersecurity">Information and Cybersecurity</option>
                                                            <option value="IT Audit, Tech Risk and Cyber GRC">IT Audit, Tech Risk and Cyber GRC</option>
                                                             <option value="I have not decided yet, I would like a free consultation with SwiftProfile">I have not decided yet, I would like a free consultation with SwiftProfile </option>
                                                        </select>



                                                    </div>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>



                                            <div class="col-lg-12 col-md-12" id="H">
                                                <div class="form-group">
                                                    <div class="select-box">
                                                        <label>Which of the SwiftProfile training are you interested in</label>
                                                        <select name="training_interest" id="training_interest"
                                                            class="form-control" data-error=""
                                                            >
                                                            <option value="">Select</option>
                                                         <option value="IT Project Management and Business Analysis">IT Project Management and Business Analysis</option>
                                                         <option value="Data Analysis and Business Intelligence">Data Analysis and Business Intelligence</option>
                                                          <option value="IT Support and Service Management">IT Support and Service Management</option>
                                                           <option value="Information and Cybersecurity">Information and Cybersecurity</option>
                                                            <option value="IT Audit, Tech Risk and Cyber GRC">IT Audit, Tech Risk and Cyber GRC</option>
                                                             <option value="I have not decided yet, I would like a free consultation with SwiftProfile">I have not decided yet, I would like a free consultation with SwiftProfile </option>
                                                        </select>



                                                    </div>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>


                                             <div class="col-lg-12 col-md-12" id="I">
                                                <div class="form-group">
                                                    <div class="select-box">
                                                        <label>Have you attended any of our previous webinars</label>
                                                        <select name="attended_previous_webinar" id="attended_previous_webinar"
                                                            class="form-control" data-error=""
                                                            required >
                                                            <option value="">Select</option>
                                                         <option value="Yes">Yes</option>
                                                         <option value="No">No</option>
                                                        </select>



                                                    </div>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>


                                             <div class="col-lg-12 col-md-12" id="J">
                                                <div class="form-group">
                                                    <div class="select-box">
                                                        <label>Would you like to receive a recording of the webinar</label>
                                                        <select name="receive_webinar_recording_link" id="receive_webinar_recording_link"
                                                            class="form-control" data-error=""
                                                            required >
                                                            <option value="">Select</option>
                                                         <option value="Yes">Yes</option>
                                                         <option value="No">No</option>
                                                        </select>



                                                    </div>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>



                                            <div class="col-lg-12 col-md-12" id="K">
                                                <div class="form-group">
                                                    <div class="select-box">
                                                        <label>How did you hear about this webinar</label>
                                                        <select name="hear_about_us" id="hear_about_us"
                                                            class="form-control" data-error=""
                                                            required >
                                                            <option value="">Select</option>
                                                         <option value="Social media">Social media</option>
                                                         <option value="SwiftProfile website">SwiftProfile website</option>
                                                           <option value="Referral">Referral</option>
                                                         <option value="Others">Others</option>
                                                        </select>



                                                    </div>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>



                                            <div class="col-md-6">
                                                <div class="g-recaptcha"
                                                    data-sitekey="6LeqoVoeAAAAABjeBBhiuUwF6J7TgnxXOGV9XkHJ"></div>
                                            </div>

                                            <div class="col-lg-12 col-md-12">
                                                <button type="submit" class="btn btn-primary"
                                                    id="register_btn">Apply</button>
                                                <div id="msgSubmit" class="h3 text-center hidden"></div>
                                                <div class="clearfix"></div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                    </div>
                </section>
                <!-- End Contact Area -->

                @if($event->date <= date('Y-m-d')) <div class="comments-area" id="CommentSection">
                    <h3 class="comments-title"><span id="total_comment_count_2"></span></h3>

                    <ol class="comment-list" id="listComments">
                        <!-- <li class="comment">
                            <article class="comment-body">
                                <footer class="comment-meta">
                                    <div class="comment-author vcard">
                                        <img src="/main/assets/img/author1.jpg" class="avatar" alt="image">
                                        <b class="fn">James Anderson</b>
                                        <span class="says">says:</span>
                                    </div>

                                    <div class="comment-metadata">
                                        <a href="#">
                                            <time>April 24, 2021 at 10:59 am</time>
                                        </a>
                                    </div>
                                </footer>

                                <div class="comment-content">
                                    <p>Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s,
                                        when an unknown printer took a galley of type and scrambled it to make a type
                                        specimen book.</p>
                                </div>

                                <div class="reply">
                                    <a href="#" class="comment-reply-link">Reply</a>
                                </div>
                            </article>

                            <ol class="children">
                                <li class="comment">
                                    <article class="comment-body">
                                        <footer class="comment-meta">
                                            <div class="comment-author vcard">
                                                <img src="/main/assets/img/author2.jpg" class="avatar" alt="image">
                                                <b class="fn">Steven Smith</b>
                                                <span class="says">says:</span>
                                            </div>

                                            <div class="comment-metadata">
                                                <a href="#">
                                                    <time>April 24, 2021 at 10:59 am</time>
                                                </a>
                                            </div>
                                        </footer>

                                        <div class="comment-content">
                                            <p>Lorem Ipsum has been the industry’s standard dummy text ever since the
                                                1500s, when an unknown printer took a galley of type and scrambled it to
                                                make a type specimen book.</p>
                                        </div>

                                        <div class="reply">
                                            <a href="#" class="comment-reply-link">Reply</a>
                                        </div>
                                    </article>
                                </li>

                                <ol class="children">
                                    <li class="comment">
                                        <article class="comment-body">
                                            <footer class="comment-meta">
                                                <div class="comment-author vcard">
                                                    <img src="/main/assets/img/author3.jpg" class="avatar" alt="image">
                                                    <b class="fn">Sarah Taylor</b>
                                                    <span class="says">says:</span>
                                                </div>

                                                <div class="comment-metadata">
                                                    <a href="#">
                                                        <time>April 24, 2021 at 10:59 am</time>
                                                    </a>
                                                </div>
                                            </footer>

                                            <div class="comment-content">
                                                <p>Lorem Ipsum has been the industry’s standard dummy text ever since
                                                    the 1500s, when an unknown printer took a galley of type and
                                                    scrambled it to make a type specimen book.</p>
                                            </div>

                                            <div class="reply">
                                                <a href="#" class="comment-reply-link">Reply</a>
                                            </div>
                                        </article>
                                    </li>
                                </ol>
                            </ol>
                        </li> -->

                        <!-- <li class="comment">
                            <article class="comment-body">
                                <footer class="comment-meta">
                                    <div class="comment-author vcard">
                                        <img src="/main/assets/img/author2.jpg" class="avatar" alt="image">
                                        <b class="fn">John Doe</b>
                                        <span class="says">says:</span>
                                    </div>

                                    <div class="comment-metadata">
                                        <a href="#">
                                            <time>April 24, 2021 at 10:59 am</time>
                                        </a>
                                    </div>
                                </footer>

                                <div class="comment-content">
                                    <p>Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s,
                                        when an unknown printer took a galley of type and scrambled it to make a type
                                        specimen book.</p>
                                </div>

                                <div class="reply">
                                    <a href="#" class="comment-reply-link">Reply</a>
                                </div>
                            </article> -->

                        <!-- <ol class="children">
                                <li class="comment">
                                    <article class="comment-body">
                                        <footer class="comment-meta">
                                            <div class="comment-author vcard">
                                                <img src="/main/assets/img/author4.jpg" class="avatar" alt="image">
                                                <b class="fn">James Anderson</b>
                                                <span class="says">says:</span>
                                            </div>

                                            <div class="comment-metadata">
                                                <a href="#">
                                                    <time>April 24, 2021 at 10:59 am</time>
                                                </a>
                                            </div>
                                        </footer>

                                        <div class="comment-content">
                                            <p>Lorem Ipsum has been the industry’s standard dummy text ever since the
                                                1500s, when an unknown printer took a galley of type and scrambled it to
                                                make a type specimen book.</p>
                                        </div>

                                        <div class="reply">
                                            <a href="#" class="comment-reply-link">Reply</a>
                                        </div>
                                    </article>
                                </li>
                            </ol> -->
                        <!-- </li> -->
                    </ol>

                    <div class="comment-respond">
                        <h3 class="comment-reply-title">Leave a Comment</h3>

                        <form class="comment-form">
                            <p class="comment-notes">
                                <span id="email-notes">Your email address will not be published.</span>
                                Required fields are marked
                                <span class="required">*</span>
                            </p>
                            <p class="comment-form-comment">
                                <label>Comment</label>
                                <textarea name="comment_comment" id="comment_comment" cols="45" rows="5"
                                    maxlength="65525" required="required"></textarea>
                            </p>
                            <p class="comment-form-author">
                                <label>Name <span class="required">*</span></label>
                                <input type="text" id="comment_name" name="comment_name" required="required">
                            </p>
                            <p class="comment-form-email">
                                <label>Email <span class="required">*</span></label>
                                <input type="email" id="comment_email" name="comment_email" required="required">
                            </p>
                            <input type="hidden" id="comment_event_id" name="comment_event_id" value="{{$event->id}}" />
                            <!-- <p class="comment-form-url">
                                <label>Website</label>
                                <input type="url" id="url" name="url">
                            </p> -->
                            <!-- <p class="comment-form-cookies-consent">
                                <input type="checkbox" value="yes" name="wp-comment-cookies-consent"
                                    id="wp-comment-cookies-consent">
                                <label for="wp-comment-cookies-consent">Save my name, email, and website in this browser
                                    for the next time I comment.</label>
                            </p> -->
                            <p class="form-submit">
                                <input type="submit" name="submit" id="commentBtn" class="submit" value="Post Comment">
                            </p>
                        </form>
                    </div>
            </div>
            @endif
        </div>


        <div class="col-lg-4 col-md-12">
            <aside class="widget-area" id="secondary">


                <!-- <section class="widget widget_search">
                        <form class="search-form">
                            <label>
                                <span class="screen-reader-text">Search for:</span>
                                <input type="search" class="search-field" placeholder="Search...">
                            </label>
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </section> -->

                @if($recent_events->count() != 0)
                <section class="widget widget_evolta_posts_thumb">
                    <h3 class="widget-title">Recent Events</h3>

                    @foreach($recent_events as $recent)
                    <article class="item">
                        <a href="/event/{{$recent->title}}" class="thumb">
                            <!-- <span class="fullimage cover bg1" role="img"></span> -->
                            <img src="{{$recent->image}}" class="fullimage cover" alt="" />
                        </a>
                        <div class="info">
                            <time datetime="2021-06-30">
                                {{date('M d, Y', strtotime($recent->date))}}</time>
                            <h4 class="title usmall"><a href="/event/{{$recent->title}}">{{$recent->title}}:
                                    {{$recent->headings}}</a></h4>
                        </div>

                        <div class="clear"></div>
                    </article>
                    @endforeach

                </section>
                @endif

                @if($recent_comments->count() != 0)
                <section class="widget widget_recent_comments">
                    <h3 class="widget-title">Recent Comments</h3>

                    <ul>
                        @foreach($recent_comments as $comment)
                        <li>
                            <span class="comment-author-link">
                                <a href="#">{{$comment->comment}}</a>
                            </span>
                            on

                        </li>

                        @endforeach
                    </ul>
                </section>

                @endif

                <section class="widget widget_categories">
                    <h3 class="widget-title">Services</h3>

                    <ul>
                        <li><a href="/Career Consulting">Career Consulting</a></li>
                        <li><a href="/Interview Preparation">Interview Preparation</a></li>
                        <li><a href="/Break into Tech">Break into Tech (BRINT)</a></li>
                    </ul>
                </section>

                <!-- <section class="widget widget_meta">
                        <h3 class="widget-title">Meta</h3>

                        <ul>
                            <li><a href="#">Log in</a></li>
                            <li><a href="#">Entries <abbr title="Really Simple Syndication">RSS</abbr></a></li>
                            <li><a href="#">Comments <abbr title="Really Simple Syndication">RSS</abbr></a></li>
                            <li><a href="#">WordPress.org</a></li>
                        </ul>
                    </section> -->

                <section class="widget widget_tag_cloud">
                    <h3 class="widget-title">Brint - Packages</h3>

                    <div class="tagcloud">
                        @foreach($packages as $package)
                        <a href="/package/{{$package->p_name}}">{{$package->p_name}} </a>
                        @endforeach
                    </div>
                </section>
            </aside>
        </div>
    </div>
    </div>
</section>
<!-- End Blog Details Area -->

<input type="hidden" id="get_event_id" name="get_event_id" value="{{$event->id}}" />


<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
$('document').ready(function() {
    var _tokens = $('input[name=_token]').val();
    getComments();

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

    $('#register_btn').click(function(event) {
        event.preventDefault();

        // else if (take_through == '') {
        //     swal("Error!", "Would you like SwiftProfile to take you through your Break into Tech journey field is required", "error");
        // }

        // else if (attended_previous_webinar == '') {
        //     swal("Error!", "Have you attended any of our previous webinars field is required", "error");
        // }

        // else if (tech_experience == '') {
        //     swal("Error!", "Do you have any tech experience is required", "error");
        // }

        var register_name = $('#register_name').val();
        var register_email = $('#register_email').val();
        var register_phone_number = $('#register_phone_number').val();
        //var register_school = $('#register_school').val();
        var register_country = $('#register_country').val();
        var register_event_id = $('#register_event_id').val();

        var attended_previous_webinar = $('#attended_previous_webinar').val();
        var receive_webinar_recording_link = $('#receive_webinar_recording_link').val();
        var hear_about_us = $('#hear_about_us').val();

        var tech_experience = $('#tech_experience').val();
        var take_through = $('#take_through').val();
        var brint_interest = $('#brint_interest').val();
        var training_interest = $('#training_interest').val();

        var captcha = $('.g-recaptcha-response').val();


        var s_key = '6LeqoVoeAAAAAM1ASY-3ieS7CnEP129LXL_FWfCW';

        if (register_name == '') {
            swal("Error!", "Your full name is required,", "error");
        } else if (register_email == '') {
            swal("Error!", "Enter Email Address", "error");
        } else if (validateEmail(register_email) == false) {
            swal("Error!", "Enter Valid Email Address", "error");
        } else if (register_phone_number == '') {
            swal("Error!", "Enter Phone Number", "error");
        }  else if (register_country == '') {
            swal("Error!", "Select a country", "error");
        }    else if (receive_webinar_recording_link == '') {
            swal("Error!", "Would you like to receive a recording of the webinar field is required", "error");
        } else if (hear_about_us == '') {
            swal("Error!", "How did you hear about this webinar field is required ", "error");
        } else if (captcha == '') {
            swal("Error!", "reCaptcha is required", "error");
        } else {

            if (confirm("Are you sure ?")) {

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('main.event.registration')}}",
                    method: "POST",
                    data: {
                        register_name: register_name,
                        register_email: register_email,
                        register_phone_number: register_phone_number,
                        register_country: register_country,tech_experience:tech_experience,
                        take_through:take_through,brint_interest:brint_interest,
                        training_interest:training_interest,attended_previous_webinar:attended_previous_webinar,receive_webinar_recording_link:receive_webinar_recording_link,
                        register_event_id: register_event_id,hear_about_us:hear_about_us,
                        captcha: captcha,
                        _tokens: _tokens
                    },
                    success: function(data) {

                        //console.log(data);

                        if (data == 1) {

                            swal("Success!",
                                "Registered successfully!",
                                "success");
                            $('#register_name').val('');
                            $('#register_email').val('');
                            $('#register_phone_number').val('');
                           // $('#register_school').val('');
                            $('#register_country').val('');


                            $('.g-recaptcha-response').val('');


                        } else {

                            swal("Error!", data, "error");
                        }

                    }

                })


                //
            }

        }





    });






    $('#commentBtn').click(function(event) {

        event.preventDefault();

        var comment_email = $('#comment_email').val();
        var comment_name = $('#comment_name').val();
        var comment_comment = $('#comment_comment').val();
        var comment_event_id = $('#comment_event_id').val();


        if (comment_comment == '') {
            swal("Error!", "Comment field is required", "error");
        } else if (comment_name == '') {
            swal("Error!", "Name is required", "error");
        } else if (comment_email == '') {
            swal("Error!", "Email address is required,", "error");
        } else if (validateEmail(comment_email) == false) {
            swal("Error!", "Enter Valid Email Address", "error");
        } else {
            if (confirm("Are you sure ?")) {

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('main.event.makeComment')}}",
                    method: "POST",
                    data: {
                        comment_comment: comment_comment,
                        comment_email: comment_email,
                        comment_name: comment_name,
                        comment_event_id: comment_event_id,
                        _tokens: _tokens
                    },
                    success: function(data) {

                        //console.log(data);

                        if (data == 1) {

                            swal("Success!",
                                "Comment Delivered Successfully!",
                                "success");
                            $('#comment_comment').val('');
                            $('#comment_email').val('');
                            $('#comment_name').val('');

                            getComments();
                        } else {

                            swal("Error!", data, "error");
                        }

                    }

                });

            }
        }


    });





    function getComments() {
        var get_event_id = $('#get_event_id').val();

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.event.getComments')}}",
            method: "POST",
            data: {
                get_event_id: get_event_id,
                _tokens: _tokens
            },
            success: function(data) {

                // console.log(data);
                var count = data.length;
                // $('#total_comment_count_1').html(count);
                if (count > 1) {
                    $('#total_comment_count_2').html(count + ' Comments:');
                    $('#total_comment_count_1').html(count + ' Comments');
                } else {
                    $('#total_comment_count_2').html(count + ' Comment:');
                    $('#total_comment_count_1').html(count + ' Comment');
                }
                $('#listComments').empty();

                if (data == '') {
                    //$('#listComments').html('<center>N</center>');
                } else {
                    $('#listComments').empty();
                    $.each(data, function(i, value) {


                        // var d = new Date(value.created_at); //timestamp
                        // var da = d.getDate(); //day
                        // var mon = d.getMonth(); //month
                        // var yr = d.getFullYear(); //year
                        // let hour = d.getUTCHours();
                        // let minutes = d.getUTCMinutes();
                        // let seconds = d.getUTCSeconds();
                        // var thisDay = da + " " + mon + "," + yr + " AT " + hour + ":" +
                        //     minutes;
                        // //document.body.innerHTML = thisDay;

                        let d = new Date(value.created_at);
                        var thisDay = d.toLocaleString('en-us', {
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric',
                            hour: 'numeric',
                            minute: 'numeric',
                            // second: 'numeric'
                            //timeZoneName: 'short'
                        });


                        var listComments =
                            '<li class="comment"><article class="comment-body"><footer class="comment-meta"><div class="comment-author vcard"><img src="/images/avatar/noimage.jpg" class="avatar" alt="image"><b class="fn">' +
                            value.name +
                            '</b><span class="says">says:</span></div><div class="comment-metadata"><a href="#"><time> ' +
                            thisDay +
                            '</time></a></div></footer><div class="comment-content"><p>' +
                            value.comment +
                            '</p></div></article></li>';

                        $('#listComments').append(listComments);

                    });
                }


            }

        });

    }






    $("#tech_experience").keyup(function() {
        var tech_experience = $(this).val();

        if(tech_experience == ''){

            swal("Error!", 'Do you have any tech experience field is required', "error");
        }else{




            if(tech_experience == 'Yes'){

                $('#F').hide();
                $('#G').hide();
                $('#H').show();
            }else{
                $('#G').hide();
                $('#H').hide();
                $('#F').show();
            }



        }

    });





$("#tech_experience").on("change keyup", function(event) {

    //var tech_experience = $('#tech_experience').val();
    var tech_experience = $(this).val();

        if(tech_experience == ''){

            swal("Error!", 'Do you have any tech experience field is required', "error");
        }else{




            if(tech_experience == 'Yes'){

                $('#F').hide();
                $('#G').hide();
                $('#H').show();
            }else{
                $('#G').hide();
                $('#H').hide();
                $('#F').show();
            }



        }

    });


$("#take_through").keyup(function() {
        var take_through = $(this).val();

        if(take_through == ''){

            swal("Error!", 'Do you have any tech experience field is required', "error");
        }else{




            if(take_through == 'Yes'){

                $('#G').show();
                $('#H').show();
            }else{
                $('#G').hide();
                $('#H').hide();
           
            }



        }

    });



$("#take_through").on("change keyup", function(event) {

    //var take_through = $('#take_through').val();
    var take_through = $(this).val();
        if(take_through == ''){

            swal("Error!", 'Do you have any tech experience field is required', "error");
        }else{




            if(take_through == 'Yes'){

                $('#G').show();
                $('#H').show();
            }else{
                $('#G').hide();
                $('#H').hide();
           
            }



        }

    });













});
</script>


@endsection