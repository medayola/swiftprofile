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

                                <li><i class="fa fa-users"></i> <a href="#Registration">Register</a></li>

                                <li><i class="fas fa-eye"></i> 521 Views</li>

                                <li><i class="far fa-comment-dots"></i> <a href="#">3 Comments</a></li>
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





                    <!-- Start Team Area -->
                    <section class="team-area bg-fafafa ptb-110 pb-0">
                        <div class="container">
                            <div class="section-title">
                                <h2>Speakers</h2>
                            </div>

                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="single-team-box">
                                        <div class="image">
                                            <img src="/main/assets/img/team/1.jpg" alt="team">

                                            <div class="social">
                                                <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
                                                <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                                                <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                                            </div>
                                        </div>

                                        <div class="content">
                                            <h3>John Smith</h3>
                                            <span>Web Developer</span>
                                        </div>
                                    </div>
                                </div>





                            </div>
                        </div>
                    </section>
                    <!-- End Team Area -->





                    <div class="article-footer">
                        <div class="article-tags">
                            <span><i class="fas fa-bookmark"></i></span>

                            {{$event->tags}}
                        </div>

                        <div class="article-share">
                            <ul class="social">
                                <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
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

                                            <div class="col-lg-6 col-md-12">
                                                <div class="form-group">
                                                    <input type="text" name="register_school" id="register_school"
                                                        class="form-control" required
                                                        data-error="Please enter your school name" placeholder="School">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-md-12">
                                                <div class="form-group">
                                                    <div class="select-box">
                                                        <select name="register_country" id="register_country"
                                                            class="form-control" data-error="Please select a country "
                                                            required>
                                                            <option value="">Select a Country</option>
                                                            @foreach($countries as $country)
                                                            <option value="{{$country->abbr}}">
                                                                {{$country->country_name}}</option>
                                                            @endforeach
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

                <div class="comments-area">
                    <h3 class="comments-title">2 Comments:</h3>

                    <ol class="comment-list">
                        <li class="comment">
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
                        </li>

                        <li class="comment">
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
                            </article>

                            <ol class="children">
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
                            </ol>
                        </li>
                    </ol>

                    <div class="comment-respond">
                        <h3 class="comment-reply-title">Leave a Reply</h3>

                        <form class="comment-form">
                            <p class="comment-notes">
                                <span id="email-notes">Your email address will not be published.</span>
                                Required fields are marked
                                <span class="required">*</span>
                            </p>
                            <p class="comment-form-comment">
                                <label>Comment</label>
                                <textarea name="comment" id="comment" cols="45" rows="5" maxlength="65525"
                                    required="required"></textarea>
                            </p>
                            <p class="comment-form-author">
                                <label>Name <span class="required">*</span></label>
                                <input type="text" id="author" name="author" required="required">
                            </p>
                            <p class="comment-form-email">
                                <label>Email <span class="required">*</span></label>
                                <input type="email" id="email" name="email" required="required">
                            </p>
                            <p class="comment-form-url">
                                <label>Website</label>
                                <input type="url" id="url" name="url">
                            </p>
                            <p class="comment-form-cookies-consent">
                                <input type="checkbox" value="yes" name="wp-comment-cookies-consent"
                                    id="wp-comment-cookies-consent">
                                <label for="wp-comment-cookies-consent">Save my name, email, and website in this browser
                                    for the next time I comment.</label>
                            </p>
                            <p class="form-submit">
                                <input type="submit" name="submit" id="submit" class="submit" value="Post Comment">
                            </p>
                        </form>
                    </div>
                </div>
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


                    <section class="widget widget_evolta_posts_thumb">
                        <h3 class="widget-title">Recent Events</h3>

                        <article class="item">
                            <a href="#" class="thumb">
                                <span class="fullimage cover bg1" role="img"></span>
                            </a>
                            <div class="info">
                                <time datetime="2021-06-30">June 10, 2021</time>
                                <h4 class="title usmall"><a href="#">Making Peace With The Feast Or Famine Of
                                        Freelancing</a></h4>
                            </div>

                            <div class="clear"></div>
                        </article>

                        <article class="item">
                            <a href="#" class="thumb">
                                <span class="fullimage cover bg2" role="img"></span>
                            </a>
                            <div class="info">
                                <time datetime="2021-06-30">June 21, 2021</time>
                                <h4 class="title usmall"><a href="#">I Used The Web For A Day On A 50 MB Budget</a></h4>
                            </div>

                            <div class="clear"></div>
                        </article>

                        <article class="item">
                            <a href="#" class="thumb">
                                <span class="fullimage cover bg3" role="img"></span>
                            </a>
                            <div class="info">
                                <time datetime="2021-06-30">June 30, 2021</time>
                                <h4 class="title usmall"><a href="#">How To Create A Responsive Popup Gallery?</a></h4>
                            </div>

                            <div class="clear"></div>
                        </article>
                    </section>

                    <section class="widget widget_recent_comments">
                        <h3 class="widget-title">Recent Comments</h3>

                        <ul>
                            <li>
                                <span class="comment-author-link">
                                    <a href="#">A WordPress Commenter</a>
                                </span>
                                on
                                <a href="#">Hello world!</a>
                            </li>
                            <li>
                                <span class="comment-author-link">
                                    <a href="#">Evolta</a>
                                </span>
                                on
                                <a href="#">Hello world!</a>
                            </li>
                            <li>
                                <span class="comment-author-link">
                                    <a href="#">Wordpress</a>
                                </span>
                                on
                                <a href="#">Hello world!</a>
                            </li>
                            <li>
                                <span class="comment-author-link">
                                    <a href="#">A WordPress Commenter</a>
                                </span>
                                on
                                <a href="#">Hello world!</a>
                            </li>
                            <li>
                                <span class="comment-author-link">
                                    <a href="#">Evolta</a>
                                </span>
                                on
                                <a href="#">Hello world!</a>
                            </li>
                        </ul>
                    </section>



                    <section class="widget widget_categories">
                        <h3 class="widget-title">Categories</h3>

                        <ul>
                            <li><a href="#">Business</a></li>
                            <li><a href="#">Privacy</a></li>
                            <li><a href="#">Technology</a></li>
                            <li><a href="#">Tips</a></li>
                            <li><a href="#">Uncategorized</a></li>
                        </ul>
                    </section>

                    <section class="widget widget_meta">
                        <h3 class="widget-title">Meta</h3>

                        <ul>
                            <li><a href="#">Log in</a></li>
                            <li><a href="#">Entries <abbr title="Really Simple Syndication">RSS</abbr></a></li>
                            <li><a href="#">Comments <abbr title="Really Simple Syndication">RSS</abbr></a></li>
                            <li><a href="#">WordPress.org</a></li>
                        </ul>
                    </section>

                    <section class="widget widget_tag_cloud">
                        <h3 class="widget-title">Tags</h3>

                        <div class="tagcloud">
                            <a href="#">IT <span class="tag-link-count"> (3)</span></a>
                            <a href="#">Evolta <span class="tag-link-count"> (3)</span></a>
                            <a href="#">Games <span class="tag-link-count"> (2)</span></a>
                            <a href="#">Fashion <span class="tag-link-count"> (2)</span></a>
                            <a href="#">Travel <span class="tag-link-count"> (1)</span></a>
                            <a href="#">Smart <span class="tag-link-count"> (1)</span></a>
                            <a href="#">Marketing <span class="tag-link-count"> (1)</span></a>
                            <a href="#">Tips <span class="tag-link-count"> (2)</span></a>
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</section>
<!-- End Blog Details Area -->



<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
$('document').ready(function() {
    var _tokens = $('input[name=_token]').val();

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

    $('#register_btn').click(function(event) {
        event.preventDefault();

        var register_name = $('#register_name').val();
        var register_email = $('#register_email').val();
        var register_phone_number = $('#register_phone_number').val();
        var register_school = $('#register_school').val();
        var register_country = $('#register_country').val();
        var register_event_id = $('#register_event_id').val();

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
        } else if (register_school == '') {
            swal("Error!", "Enter School Name", "error");
        } else if (register_country == '') {
            swal("Error!", "Select a country", "error");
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
                        register_school: register_school,
                        register_country: register_country,
                        register_event_id: register_event_id,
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
                            $('#register_school').val('');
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


});
</script>


@endsection